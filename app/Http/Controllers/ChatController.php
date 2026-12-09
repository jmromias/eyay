<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:8000'],
        ]);

        try {
            $response = Http::connectTimeout(5)
                ->timeout(180)
                ->post(
                    rtrim(config('services.ollama.base_url'), '/') . '/api/chat',
                    [
                        'model' => config('services.ollama.model'),
                        'stream' => true,
                        // 'stream' => false,
                        'keep_alive' => '10s',
                        'options' => [
                            'num_thread' => 4,
                            'num_ctx' => 2048,
                        ],  
                        'messages' => [
                            [
                                'role' => 'user',
                                'content' => $data['message'],
                            ],
                        ],
                    ]
                );
        } catch (ConnectionException $exception) {
            report($exception);

            return response()->json([
                'message' => 'Ollama is unreachable or the request timed out.',
            ], 503);
        }

        if ($response->failed()) {
            return response()->json([
                'message' => 'Ollama could not generate a reply. Check that the model is installed.',
            ], 502);
        }

        $reply = $response->json('message.content');

        if (!is_string($reply) || trim($reply) === '') {
            return response()->json([
                'message' => 'Ollama returned an empty reply.',
            ], 502);
        }

        return response()->json(['reply' => $reply]);
    }
}