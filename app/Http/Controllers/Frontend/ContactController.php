<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContcatMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request)
    {

        $validator = Validator::make(
            $request->all(),
            [
                'name' => ['required', 'string', 'max:125'],
                'email' => ['required', 'email', 'unique:contacts,email'],
                'phone' => ['nullable', 'string', 'max:125'],
                'subject' => ['nullable', 'string', 'max:125'],
                'message' => ['nullable', 'string', 'max:255'],
            ],
            [
                'email.unique' => __('This email is already contacted.'),
                'email.email' => __('Please enter a valid email address.'),
                'email.required' => __('Email is required.'),
                'name.required' => __('Name is required.'),
                'name.string' => __('Name must be a string.'),
                'name.max' => __('Name may not be greater than 125 characters.'),
                'phone.string' => __('Phone must be a string.'),
                'phone.max' => __('Phone may not be greater than 125 characters.'),
                'subject.string' => __('Subject must be a string.'),
                'subject.max' => __('Subject may not be greater than 125 characters.'),
                'message.string' => __('Message must be a string.'),
                'message.max' => __('Message may not be greater than 255 characters.'),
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
        Contact::create([
            'email' => $request->email,
            'name' => $request->name,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
        Mail::to(app('settings')['site_contact_us_mail'])->queue(new ContcatMail($request->name, $request->email, $request->phone, $request->subject, $request->message));

        return response()->json([
            'success' => true,
            'message' => __('Thank you for contacting us'),
        ]);
    }
}
