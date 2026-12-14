<?php

namespace App\Mail;

use App\Models\Newsletter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class NewsletterSubscriptionConfirmation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public int $subscriberId,
        public string $subscriberName,
        public string $unsubscribeUrl,
        public string $unsubscribeTokenHash,
    ) {
        $this->afterCommit();
        $this->locale(app()->getLocale());
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Subscription Confirmed'),
        );
    }

    public function content(): Content
    {
        $settings = app('settings');
        $locale = app()->getLocale();
        $appTitle = data_get($settings, 'site_title_'.$locale)
            ?: config('project.app.title', config('app.name'));

        $logoUrl = asset(config('project.app.logo_email'));

        $copyright = data_get($settings, 'site_footer_copy_right_'.$locale)
            ?: '© '.now()->year.' '.$appTitle;

        return new Content(
            view: 'frontend.emails.newsletter-confirmation',
            text: 'frontend.emails.newsletter-confirmation-text',
            with: [
                'subscriberName' => $this->subscriberName,
                'appTitle' => $appTitle,
                'logoUrl' => $logoUrl,
                'unsubscribeUrl' => $this->unsubscribeUrl,
                'copyright' => $copyright,
            ],
        );
    }

    public function failed(Throwable $exception): void
    {
        Newsletter::query()
            ->whereKey($this->subscriberId)
            ->where('unsubscribe_token_hash', $this->unsubscribeTokenHash)
            ->whereNull('unsubscribed_at')
            ->update(['confirmation_queued_at' => null]);

        Log::error('Newsletter confirmation email delivery failed.', [
            'newsletter_id' => $this->subscriberId,
            'exception' => $exception,
        ]);
    }
}
