<?php

namespace Tests\Feature;

use App\Mail\NewContactMessageMail;
use App\Mail\NewCustomRequestMail;
use App\Models\ContactMessage;
use App\Models\CustomRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_is_saved_and_sent_to_the_studio(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Sophie',
            'email' => 'sophie@example.com',
            'message' => 'Bonjour, êtes-vous disponible en juin ?',
        ])->assertRedirect(route('contact'))->assertSessionHas('status');

        $this->assertDatabaseHas(ContactMessage::class, ['email' => 'sophie@example.com', 'status' => 'unread']);
        Mail::assertSent(NewContactMessageMail::class, fn (NewContactMessageMail $mail): bool => $mail->hasTo('angeglorycouture@gmail.com'));
    }

    public function test_spam_bots_filling_the_hidden_field_are_rejected(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'Spam',
            'website' => 'http://spam.example',
        ])->assertSessionHasErrors('website');

        $this->assertDatabaseCount(ContactMessage::class, 0);
    }

    public function test_custom_request_is_saved_with_private_inspiration_photos(): void
    {
        Mail::fake();
        Storage::fake('local');

        $this->post(route('custom-requests.store'), [
            'name' => 'Awa',
            'email' => 'awa@example.com',
            'occasion' => 'Mariage',
            'event_date' => now()->addMonths(6)->toDateString(),
            'description' => 'Une robe en dentelle avec une longue traîne.',
            'inspirations' => [UploadedFile::fake()->image('inspiration.jpg')],
        ])->assertRedirect();

        $request = CustomRequest::query()->sole();
        $this->assertCount(1, $request->attachments);
        Storage::disk('local')->assertExists($request->attachments->first()->path);
        Mail::assertSent(NewCustomRequestMail::class);
    }

    public function test_custom_request_rejects_non_image_files(): void
    {
        $this->post(route('custom-requests.store'), [
            'name' => 'Awa',
            'email' => 'awa@example.com',
            'description' => 'Une idée',
            'inspirations' => [UploadedFile::fake()->create('script.php', 10, 'text/x-php')],
        ])->assertSessionHasErrors('inspirations.0');
    }
}
