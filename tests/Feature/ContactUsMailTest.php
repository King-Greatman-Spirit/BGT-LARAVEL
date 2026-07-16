<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactUsMailTest extends TestCase
{
    public function test_contact_form_sends_a_polished_email(): void
    {
        Mail::fake();

        $response = $this->post('/contact-us', [
            'full_name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone_number' => '+2348090000000',
            'company_name' => 'BGT Labs',
            'job_title' => 'Operations Lead',
            'service' => 'Inspection',
            'channel' => 'Referral',
            'message' => 'I would like to discuss a project with your team.',
            'others' => 'Please reply at your earliest convenience.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) {
            $this->assertSame('Jane Doe', $mail->data['full_name']);
            $this->assertSame('jane@example.com', $mail->data['email']);
            $this->assertStringContainsString('I would like to discuss a project with your team.', $mail->data['message']);
            return true;
        });
    }
}
