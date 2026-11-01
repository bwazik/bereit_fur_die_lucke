<?php

namespace App\Services\Llm;

use App\Services\Llm\Exceptions\LlmRateLimitException;
use App\Services\Llm\Exceptions\LlmServiceException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GroqClient implements LlmClientInterface
{
    public function __construct(
        protected ?string $apiKey = null,
        protected string $primaryModel = 'openai/gpt-oss-120b',
        protected string $secondaryModel = 'qwen/qwen3.8-27b',
        protected string $baseUrl = 'https://api.groq.com/openai/v1',
        protected int $timeout = 30,
    ) {
        $this->apiKey = $apiKey ?? config('llm.providers.groq.api_key');
        $this->primaryModel = config('llm.providers.groq.primary_model', $this->primaryModel);
        $this->secondaryModel = config('llm.providers.groq.secondary_model', $this->secondaryModel);
        $this->baseUrl = config('llm.providers.groq.base_url', $this->baseUrl);
        $this->timeout = (int) config('llm.providers.groq.timeout', $this->timeout);
    }

    public function generateText(string $prompt, array $options = []): LlmResponse
    {
        if (! $this->isConfigured()) {
            throw new LlmServiceException('Groq API key is not configured.', 'groq');
        }

        $activeModel = $options['model'] ?? $this->primaryModel;

        try {
            return $this->sendChatRequest($prompt, $activeModel, $options);
        } catch (LlmRateLimitException $e) {
            // If primary model hit rate limit and a different secondary model is configured, switch automatically!
            if ($activeModel === $this->primaryModel && $this->secondaryModel !== $this->primaryModel) {
                Log::warning("Groq primary model [{$this->primaryModel}] reached rate limit ({$e->getMessage()}). Switching to secondary model [{$this->secondaryModel}].");

                return $this->sendChatRequest($prompt, $this->secondaryModel, $options);
            }

            throw $e;
        }
    }

    /**
     * @param  array<string, mixed>  $options
     */
    protected function sendChatRequest(string $prompt, string $model, array $options = []): LlmResponse
    {
        $endpoint = rtrim($this->baseUrl, '/').'/chat/completions';
        $temperature = $options['temperature'] ?? 0.3;

        $payload = [
            'model' => $model,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            'temperature' => $temperature,
        ];

        try {
            $response = Http::timeout($this->timeout)
                ->withToken($this->apiKey)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($endpoint, $payload);
        } catch (Throwable $e) {
            throw new LlmServiceException(
                "Groq API connection failed: {$e->getMessage()}",
                'groq',
                500,
                $e
            );
        }

        if ($response->status() === 429) {
            $retryAfter = $response->header('retry-after');
            $msg = 'Groq rate limit exceeded (HTTP 429) on model '.$model;
            if ($retryAfter) {
                $msg .= ". Retry after {$retryAfter} seconds";
            }

            throw new LlmRateLimitException($msg, 'groq', 429);
        }

        if ($response->failed()) {
            $body = $response->json();
            $errorMessage = $body['error']['message'] ?? $response->body();

            if (str_contains(strtolower($errorMessage), 'rate limit') || str_contains(strtolower($errorMessage), 'tpm') || str_contains(strtolower($errorMessage), 'rpd')) {
                throw new LlmRateLimitException(
                    "Groq limit exceeded on [{$model}]: {$errorMessage}",
                    'groq',
                    429
                );
            }

            throw new LlmServiceException(
                "Groq API returned error HTTP {$response->status()} on [{$model}]: {$errorMessage}",
                'groq',
                $response->status()
            );
        }

        $data = $response->json();
        $text = $data['choices'][0]['message']['content'] ?? '';
        $tokensUsed = $data['usage']['total_tokens'] ?? null;

        return new LlmResponse(
            content: trim($text),
            provider: 'groq',
            model: $model,
            tokensUsed: $tokensUsed,
            rawPayload: $data,
        );
    }

    public function getProviderName(): string
    {
        return 'groq';
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }

    public function getPrimaryModel(): string
    {
        return $this->primaryModel;
    }

    public function getSecondaryModel(): string
    {
        return $this->secondaryModel;
    }
}
