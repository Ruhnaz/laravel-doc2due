<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    public function test_contact_page_is_public(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Contact us')
            ->assertSee('Send message');
    }

    public function test_a_valid_message_is_emailed_to_support(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Asha Rao',
            'email' => 'asha@example.com',
            'company' => 'Rao Estates',
            'inquiry' => 'Billing and payments',
            'message' => 'Please confirm my payment.',
        ])->assertRedirect(route('contact'))
            ->assertSessionHas('contact_sent');

        Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail): bool {
            return $mail->hasTo(config('legal.email'))
                && $mail->senderEmail === 'asha@example.com'
                && $mail->inquiry === 'Billing and payments';
        });
    }

    public function test_the_form_requires_a_name_email_inquiry_and_message(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'inquiry', 'message']);

        Mail::assertNothingSent();
    }
}
