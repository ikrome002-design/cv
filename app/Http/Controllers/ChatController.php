<?php

namespace App\Http\Controllers;

use App\Exceptions\OpenRouterException;
use App\Http\Requests\ChatRequest;
use App\Services\OpenRouterClient;
use App\Support\PaulPersonaPrompt;
use Illuminate\Http\JsonResponse;
use Throwable;

class ChatController extends Controller
{
    /**
     * Friendly fallback shown when OpenRouter is reachable but refuses the
     * request for a billing/auth reason — most commonly 402 "Insufficient
     * credits". The visitor sees a calm "use the contact form" message rather
     * than the raw upstream error.
     */
    private const UNAVAILABLE_MESSAGE = 'The chat assistant is temporarily unavailable. Please use the contact form below to reach Paul directly.';

    public function store(ChatRequest $request, OpenRouterClient $client): JsonResponse
    {
        if (! $client->isConfigured()) {
            return response()->json([
                'error' => self::UNAVAILABLE_MESSAGE,
            ], 503);
        }

        $history = collect($request->input('history', []))
            ->map(fn ($m) => [
                'role' => $m['role'],
                'content' => (string) $m['content'],
            ])
            ->values()
            ->all();

        $messages = array_merge(
            [['role' => 'system', 'content' => PaulPersonaPrompt::build()]],
            $history,
            [['role' => 'user', 'content' => (string) $request->input('message')]],
        );

        try {
            $reply = $client->chat($messages);
        } catch (OpenRouterException $e) {
            // 401 bad/expired key, 402 insufficient credits, 403 forbidden —
            // all are operator-side issues the visitor cannot resolve. Show
            // the same calm fallback for each.
            if (in_array($e->statusCode, [401, 402, 403], true)) {
                return response()->json(['error' => self::UNAVAILABLE_MESSAGE], 503);
            }

            return response()->json(['error' => $e->getMessage()], 502);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'error' => 'Something went wrong while contacting the assistant.',
            ], 500);
        }

        return response()->json([
            'reply' => $reply,
        ]);
    }
}
