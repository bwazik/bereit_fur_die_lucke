<?php

namespace App\Services\Llm;

use App\Services\Llm\Exceptions\LlmRateLimitException;
use App\Services\Llm\Exceptions\LlmServiceException;
use Illuminate\Support\Facades\Http;
use Throwable;

class GeminiClient implements LlmClientInterface
{
    public function __construct(
        protected ?string $apiKey = null,
        protected string $model = 'gemini-flash-latest',
        protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta',
        protected int $timeout = 30,
    ) {
        $this->apiKey = $apiKey ?? config('llm.providers.gemini.api_key');
        $this->model = config('llm.providers.gemini.model', $this->model);
        $this->baseUrl = config('llm.providers.gemini.base_url', $this->baseUrl);
        $this->timeout = (int) config('llm.providers.gemini.timeout', $this->timeout);
    }

    public function generateText(string $prompt, array $options = []): LlmResponse
    {
        if (! $this->isConfigured()) {
            throw new LlmServiceException('Gemini API key is not configured.', 'gemini');
        }

        $endpoint = rtrim($this->baseUrl, '/')."/models/{$this->model}:generateContent";
        $temperature = $options['temperature'] ?? 0.3;

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => $temperature,
            ],
        ];

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'X-goog-api-key' => $this->apiKey,
                ])
                ->post("{$endpoint}?key={$this->apiKey}", $payload);
        } catch (Throwable $e) {
            throw new LlmServiceException(
                "Gemini connection failed: {$e->getMessage()}",
                'gemini',
                500,
                $e
            );
        }

        if ($response->status() === 429) {
            throw new LlmRateLimitException(
                'Gemini rate limit or quota exceeded (HTTP 429).',
                'gemini',
                429
            );
        }

        if ($response->failed()) {
            $body = $response->json();
            $errorMessage = $body['error']['message'] ?? $response->body();

            if (str_contains(strtolower($errorMessage), 'quota') || str_contains(strtolower($errorMessage), 'resource_exhausted')) {
                throw new LlmRateLimitException(
                    "Gemini quota exhausted: {$errorMessage}",
                    'gemini',
                    429
                );
            }

            throw new LlmServiceException(
                "Gemini API returned error HTTP {$response->status()}: {$errorMessage}",
                'gemini',
                $response->status()
            );
        }

        $data = $response->json();
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        $tokensUsed = $data['usageMetadata']['totalTokenCount'] ?? null;

        return new LlmResponse(
            content: trim($text),
            provider: 'gemini',
            model: $this->model,
            tokensUsed: $tokensUsed,
            rawPayload: $data,
        );
    }

    public function getProviderName(): string
    {
        return 'gemini';
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }
}
