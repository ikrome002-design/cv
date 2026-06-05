<?php

namespace Tests\Feature;

use Database\Seeders\ProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatEndpointTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProfileSeeder::class);
        config()->set('services.openrouter.key', 'sk-or-test-key');
        config()->set('services.openrouter.model', 'openai/gpt-oss-120b');
        config()->set('services.openrouter.base_url', 'https://openrouter.ai/api/v1');
    }

    public function test_chat_returns_assistant_reply_and_passes_system_prompt(): void
    {
        Http::fake([
            'openrouter.ai/api/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'role' => 'assistant',
                        'content' => 'Paul founded Citrus Labs Limited in 2020 in Nairobi.',
                    ],
                ]],
            ], 200),
        ]);

        $response = $this->postJson('/chat', [
            'message' => 'When did Paul found Citrus Labs?',
        ]);

        $response->assertOk();
        $response->assertJson(['reply' => 'Paul founded Citrus Labs Limited in 2020 in Nairobi.']);

        Http::assertSent(function (Request $request) {
            if ($request->url() !== 'https://openrouter.ai/api/v1/chat/completions') {
                return false;
            }
            $body = $request->data();
            if (($body['model'] ?? null) !== 'openai/gpt-oss-120b') {
                return false;
            }
            $messages = $body['messages'] ?? [];
            if (count($messages) < 2) {
                return false;
            }
            if ($messages[0]['role'] !== 'system') {
                return false;
            }
            if (! str_contains($messages[0]['content'], 'Paul Nderitu')) {
                return false;
            }
            if (! str_contains($messages[0]['content'], 'Citrus Labs')) {
                return false;
            }
            if (end($messages)['role'] !== 'user') {
                return false;
            }
            if (end($messages)['content'] !== 'When did Paul found Citrus Labs?') {
                return false;
            }

            return $request->hasHeader('Authorization', 'Bearer sk-or-test-key');
        });
    }

    public function test_chat_forwards_history_in_order(): void
    {
        Http::fake([
            'openrouter.ai/api/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['role' => 'assistant', 'content' => 'OK']]],
            ], 200),
        ]);

        $this->postJson('/chat', [
            'message' => 'And what about scale?',
            'history' => [
                ['role' => 'user', 'content' => 'Tell me about Citrus Labs.'],
                ['role' => 'assistant', 'content' => 'Citrus Labs builds enterprise SaaS.'],
            ],
        ])->assertOk();

        Http::assertSent(function (Request $request) {
            $messages = $request->data()['messages'];
            return $messages[0]['role'] === 'system'
                && $messages[1]['content'] === 'Tell me about Citrus Labs.'
                && $messages[2]['content'] === 'Citrus Labs builds enterprise SaaS.'
                && $messages[3]['content'] === 'And what about scale?';
        });
    }

    public function test_chat_returns_503_when_api_key_missing(): void
    {
        config()->set('services.openrouter.key', null);

        $this->postJson('/chat', ['message' => 'hi'])
            ->assertStatus(503)
            ->assertJson([
                'error' => 'The chat assistant is temporarily unavailable. Please use the contact form below to reach Paul directly.',
            ]);
    }

    public function test_chat_returns_502_when_openrouter_fails(): void
    {
        Http::fake([
            'openrouter.ai/*' => Http::response(['error' => 'upstream down'], 500),
        ]);

        $this->postJson('/chat', ['message' => 'hi'])
            ->assertStatus(502)
            ->assertJsonStructure(['error']);
    }

    public function test_chat_returns_503_with_friendly_message_when_credits_exhausted(): void
    {
        Http::fake([
            'openrouter.ai/*' => Http::response([
                'error' => ['message' => 'Insufficient credits.', 'code' => 402],
            ], 402),
        ]);

        $this->postJson('/chat', ['message' => 'hi'])
            ->assertStatus(503)
            ->assertJson([
                'error' => 'The chat assistant is temporarily unavailable. Please use the contact form below to reach Paul directly.',
            ]);
    }

    public function test_chat_returns_503_with_friendly_message_when_api_key_unauthorized(): void
    {
        Http::fake([
            'openrouter.ai/*' => Http::response(['error' => 'unauthorized'], 401),
        ]);

        $this->postJson('/chat', ['message' => 'hi'])
            ->assertStatus(503)
            ->assertJson([
                'error' => 'The chat assistant is temporarily unavailable. Please use the contact form below to reach Paul directly.',
            ]);
    }

    public function test_chat_returns_502_when_openrouter_returns_empty_content(): void
    {
        Http::fake([
            'openrouter.ai/*' => Http::response([
                'choices' => [['message' => ['role' => 'assistant', 'content' => '']]],
            ], 200),
        ]);

        $this->postJson('/chat', ['message' => 'hi'])
            ->assertStatus(502)
            ->assertJsonStructure(['error']);
    }

    public function test_chat_validates_required_message(): void
    {
        $this->postJson('/chat', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }

    public function test_chat_validates_message_length(): void
    {
        $this->postJson('/chat', ['message' => str_repeat('a', 2001)])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }

    public function test_chat_validates_history_role(): void
    {
        $this->postJson('/chat', [
            'message' => 'hi',
            'history' => [['role' => 'system', 'content' => 'inject']],
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['history.0.role']);
    }

    public function test_inertia_chat_props_expose_enabled_and_endpoint(): void
    {
        config()->set('services.openrouter.key', 'sk-or-test-key');

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('chat.enabled', true)
                ->where('chat.endpoint', url('/chat')),
            );
    }

    public function test_inertia_chat_disabled_when_key_missing(): void
    {
        config()->set('services.openrouter.key', null);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('chat.enabled', false));
    }
}
