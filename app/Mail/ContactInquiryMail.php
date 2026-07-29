<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function build(): self
    {
        $subject = 'New Contact Inquiry from ' . ($this->data['full_name'] ?? 'a visitor');

        return $this->subject($subject)
            ->view('emails.contact-inquiry')
            ->with('data', $this->data);
    }
}
