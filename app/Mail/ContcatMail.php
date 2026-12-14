<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContcatMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
        public string $contactSubject,
        public string $contactMessage
    ) {}

    public function build()
    {
        return $this->subject(__('New Contact Message'))->view('frontend.emails.contact');
    }
}
