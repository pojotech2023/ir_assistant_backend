<?php

namespace App\Services;

use App\Models\AiConversation;
use App\Models\AiSetting;
use Illuminate\Support\Facades\Http;

class AiAssistantService
{
    public function reply(AiConversation $conversation): string
    {
        $apiKey = config('services.anthropic.api_key');

        if (! $apiKey) {
            return "The AI Assistant isn't configured yet — an ANTHROPIC_API_KEY needs to be added to the server's .env file before I can answer questions.";
        }

        $settings = AiSetting::current();

        $messages = $conversation->messages()
            ->orderBy('id')
            ->get()
            ->map(fn ($message) => [
                'role' => $message->role,
                'content' => $message->content,
            ])
            ->all();

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => $settings->model,
            'max_tokens' => 1024,
            'temperature' => (float) $settings->temperature,
            'system' => $settings->system_prompt,
            'messages' => $messages,
        ]);

        if ($response->failed()) {
            return 'Sorry, the AI Assistant could not process that request right now. Please try again shortly.';
        }

        $text = collect($response->json('content'))
            ->where('type', 'text')
            ->pluck('text')
            ->implode("\n");

        return $text !== '' ? $text : 'Sorry, I was not able to generate a response.';
    }
}
