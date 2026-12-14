<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterSubscribed;
use App\Mail\NewsletterSubscriptionConfirmation;
use App\Models\Newsletter;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

class NewsletterController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $input = $request->only(['name', 'email', 'phone']);

        if (is_string($input['email'] ?? null)) {
            $input['email'] = Str::lower(trim($input['email']));
        }

        $validator = Validator::make(
            $input,
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:150'],
                'phone' => ['nullable', 'string', 'max:20'],
            ],
            [
                'name.required' => __('Name is required.'),
                'name.string' => __('Name must be a string.'),
                'email.email' => __('Please enter a valid email address.'),
                'email.required' => __('Email is required.'),
                'email.max' => __('Email may not be greater than 150 characters.'),
                'name.max' => __('Name may not be greater than 255 characters.'),
                'phone.string' => __('Phone must be a string.'),
                'phone.max' => __('Phone may not be greater than 20 characters.'),
            ],
        );
        if ($validator->fails()) {
            return response()->json(
                [
                    'success' => false,
                    'errors' => $validator->errors(),
                ],
                422,
            );
        }

        $validated = $validator->validated();
        $newsletter = Newsletter::query()->where('email', $validated['email'])->first();
        $isReactivation = $newsletter !== null && $newsletter->unsubscribed_at !== null;

        if (
            $newsletter !== null
            && $newsletter->unsubscribed_at === null
            && $newsletter->confirmation_queued_at !== null
        ) {
            return $this->successResponse(__('This email is already subscribed.'));
        }

        $token = Str::random(64);
        $tokenHash = hash('sha256', $token);

        if ($newsletter === null) {
            $newsletter = new Newsletter($validated);
            $newsletter->forceFill([
                'subscribed_at' => now(),
                'unsubscribe_token_hash' => $tokenHash,
            ]);
        } elseif ($isReactivation) {
            $newsletter->fill([
                'name' => $validated['name'],
                'phone' => $validated['phone'] ?? null,
            ]);
            $newsletter->forceFill([
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
                'unsubscribe_token_hash' => $tokenHash,
                'confirmation_queued_at' => null,
            ]);
        } else {
            $newsletter->forceFill([
                'unsubscribe_token_hash' => $tokenHash,
            ]);
        }

        try {
            $newsletter->save();
        } catch (QueryException $exception) {
            $existingNewsletter = Newsletter::query()->where('email', $validated['email'])->first();

            if ($existingNewsletter !== null && $existingNewsletter->unsubscribed_at === null) {
                return $this->successResponse(__('This email is already subscribed.'));
            }

            throw $exception;
        }

        $confirmationQueued = $this->queueConfirmation($newsletter, $token, $tokenHash);
        $this->queueAdminNotification($newsletter);

        return $this->successResponse(
            $confirmationQueued
                ? __('Thank you for subscribing. A confirmation email will be sent shortly.')
                : __('Your subscription was saved, but we could not queue the confirmation email. Please try again later.'),
        );
    }

    public function unsubscribe(string $token): Response
    {
        $newsletter = null;

        if (strlen($token) === 64 && preg_match('/\A[a-zA-Z0-9]{64}\z/', $token) === 1) {
            $newsletter = Newsletter::query()
                ->where('unsubscribe_token_hash', hash('sha256', $token))
                ->first();
        }

        $isValidLink = $newsletter !== null;

        if ($newsletter !== null && $newsletter->unsubscribed_at === null) {
            $newsletter->forceFill(['unsubscribed_at' => now()])->save();
        }

        $settings = app('settings');
        $locale = app()->getLocale();
        $appTitle = data_get($settings, 'site_title_'.$locale)
            ?: config('project.app.title', config('app.name'));
        $logoPath = data_get($settings, 'site_logo');
        $logoUrl = $logoPath && Storage::disk('public')->exists($logoPath)
            ? URL::to(Storage::disk('public')->url($logoPath))
            : asset(config('project.app.logo'));
        $copyright = data_get($settings, 'site_footer_copy_right_'.$locale)
            ?: '© '.now()->year.' '.$appTitle;

        return response()->view('frontend.newsletter-unsubscribe', [
            'isValidLink' => $isValidLink,
            'appTitle' => $appTitle,
            'logoUrl' => $logoUrl,
            'copyright' => $copyright,
        ], $isValidLink ? 200 : 404);
    }

    private function queueConfirmation(Newsletter $newsletter, string $token, string $tokenHash): bool
    {
        $newsletter->forceFill(['confirmation_queued_at' => now()])->save();

        try {
            Mail::to($newsletter->email)->queue(new NewsletterSubscriptionConfirmation(
                (int) $newsletter->getKey(),
                $newsletter->name,
                URL::route('newsletter.unsubscribe', ['token' => $token]),
                $tokenHash,
            ));

            return true;
        } catch (Throwable $exception) {
            $newsletter->forceFill(['confirmation_queued_at' => null])->save();

            Log::error('Newsletter confirmation email could not be queued.', [
                'newsletter_id' => $newsletter->getKey(),
                'exception' => $exception,
            ]);

            return false;
        }
    }

    private function queueAdminNotification(Newsletter $newsletter): void
    {
        $recipient = data_get(app('settings'), 'site_newsletters_mail');

        if (! filled($recipient)) {
            Log::warning('Newsletter admin notification was skipped because no recipient is configured.', [
                'newsletter_id' => $newsletter->getKey(),
            ]);

            return;
        }

        try {
            Mail::to($recipient)->queue(new NewsletterSubscribed(
                $newsletter->name,
                $newsletter->email,
                $newsletter->phone,
            ));
        } catch (Throwable $exception) {
            Log::error('Newsletter admin notification could not be queued.', [
                'newsletter_id' => $newsletter->getKey(),
                'exception' => $exception,
            ]);
        }
    }

    private function successResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }
}
