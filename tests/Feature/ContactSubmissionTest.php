<?php

namespace Tests\Feature;

use Database\Seeders\ProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProfileSeeder::class);
    }

    public function test_a_valid_contact_message_is_persisted(): void
    {
        $payload = [
            'name' => 'Sarah Hiring Manager',
            'email' => 'sarah@enterprise.example',
            'subject' => 'Architect role at Enterprise Co',
            'message' => 'We have an architect role that may fit. Could we set up a call this week?',
        ];

        $response = $this->from('/')->post('/contact', $payload);

        $response->assertRedirect('/');
        $response->assertSessionHas('contact_status', 'sent');

        $this->assertDatabaseHas('contact_messages', [
            'name' => $payload['name'],
            'email' => $payload['email'],
            'subject' => $payload['subject'],
            'message' => $payload['message'],
        ]);

        $stored = \App\Models\ContactMessage::query()->latest()->first();
        $this->assertNotNull($stored?->ip_address);
    }

    public function test_validation_rejects_missing_fields(): void
    {
        $response = $this->from('/')->post('/contact', []);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_validation_rejects_invalid_email(): void
    {
        $response = $this->from('/')->post('/contact', [
            'name' => 'Alex',
            'email' => 'not-an-email',
            'message' => 'A perfectly valid message body that easily clears the minimum length.',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_validation_rejects_too_short_message(): void
    {
        $response = $this->from('/')->post('/contact', [
            'name' => 'Alex',
            'email' => 'alex@example.com',
            'message' => 'short',
        ]);

        $response->assertSessionHasErrors(['message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }
}
