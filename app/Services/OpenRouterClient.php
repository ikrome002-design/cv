<?php

namespace App\Services;

use App\Exceptions\OpenRouterException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Thin wrapper around the OpenRouter Chat Completions API.
 *
 * All calls happen server-side; the API key is never exposed to the browser.
 */
class OpenRouterClient
{
    public function __construct(
        private readonly ?string $apiKey,
        private readonly string $baseUrl,
        private readonly string $defaultModel,
        private readonly int $timeoutSeconds,
        private readonly ?string $referer,
        private readonly ?string $appTitle,
        private readonly ?string $caBundle = null,
    ) {
    }

    public function isConfigured(): bool
    {
        return is_string($this->apiKey) && trim($this->apiKey) !== '';
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages, ?string $model = null, float $temperature = 0.4, int $maxTokens = 700): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('OpenRouter API key is not configured.');
        }

        try {
            $response = $this->request()->post('/chat/completions', [
                'model' => $model ?? $this->defaultModel,
                'messages' => $messages,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
            ]);
        } catch (ConnectionException $e) {
            Log::warning('OpenRouter connection failed', ['error' => $e->getMessage()]);
            throw new OpenRouterException(
                'Could not reach OpenRouter. Please try again in a moment.',
                previous: $e,
            );
        }

        if (! $response->successful()) {
            $this->logFailure($response);
            throw new OpenRouterException(
                'OpenRouter returned an error response.',
                statusCode: $response->status(),
            );
        }

        $content = data_get($response->json(), 'choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            Log::warning('OpenRouter returned an empty completion', [
                'body' => $response->json(),
            ]);
            throw new OpenRouterException('The assistant did not return a message. Please try again.');
        }

        return trim($content);
    }

    private function request(): PendingRequest
    {
        $request = Http::baseUrl($this->baseUrl)
            ->timeout($this->timeoutSeconds)
            ->acceptJson()
            ->asJson()
            ->withToken($this->apiKey)
            ->withHeaders(array_filter([
                'HTTP-Referer' => $this->referer,
                'X-Title' => $this->appTitle,
            ]));

        if (is_string($this->caBundle) && $this->caBundle !== '' && is_file($this->caBundle)) {
            $request = $request->withOptions(['verify' => $this->caBundle]);
        }

        return $request;
    }

    private function logFailure(Response $response): void
    {
        Log::warning('OpenRouter request failed', [
            'status' => $response->status(),
            'body' => substr((string) $response->body(), 0, 2000),
        ]);
    }
}
