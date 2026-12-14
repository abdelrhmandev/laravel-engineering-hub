<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterSubscribed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $email,
        public ?string $phone,
    ) {}

    public function build()
    {
        return $this
            ->subject(__('New Newsletter Subscription'))
            ->view('frontend.emails.newsletter-subscribed');
    }
}
