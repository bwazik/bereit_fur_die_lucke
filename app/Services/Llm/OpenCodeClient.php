<?php

namespace App\Services\Llm;

use App\Services\Llm\Exceptions\LlmRateLimitException;
use App\Services\Llm\Exceptions\LlmServiceException;
use Illuminate\Support\Facades\Http;
use Throwable;

class OpenCodeClient implements LlmClientInterface
{
    public function __construct(
        protected ?string $apiKey = null,
        protected string $primaryModel = 'mistral-large-4',
        protected string $reviewModel = 'claude-haiku-5-5',
        protected string $baseUrl = 'https://opencode.ai/inference/openai/v1',
        protected int $timeout = 30,
    ) {
        $this->apiKey = $apiKey ?? config('llm.providers.opencode.api_key');
        $this->primaryModel = config('llm.providers.opencode.model', $this->primaryModel);
        $this->reviewModel = config('llm.providers.opencode.review_model', $this->reviewModel);
        $this->baseUrl = config('llm.providers.opencode.base_url', $this->baseUrl);
        $this->timeout = (int) config('llm.providers.opencode.timeout', $this->timeout);
    }

    public function generateText(string $prompt, array $options = []): LlmResponse
    {
        if (! $this->isConfigured()) {
            throw new LlmServiceException('OpenCode API key is not configured.', 'opencode');
        }

        $activeModel = $options['model'] ?? ($options['is_review'] ?? false ? $this->reviewModel : $this->primaryModel);

        return $this->sendChatRequest($prompt, $activeModel, $options);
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

        if (isset($options['max_tokens'])) {
            $payload['max_tokens'] = (int) $options['max_tokens'];
        }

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
                "OpenCode API connection failed: {$e->getMessage()}",
                'opencode',
                500,
                $e
            );
        }

        // 429: Rate limit or FreeUsageLimit reached
        if ($response->status() === 429) {
            $body = $response->json();
            $errorMessage = $body['error']['message'] ?? $response->body();
            $retryAfter = $response->header('retry-after');
            $msg = "OpenCode limit exceeded (HTTP 429) on [{$model}]: {$errorMessage}";
            if ($retryAfter) {
                $msg .= ". Retry after {$retryAfter}s";
            }

            throw new LlmRateLimitException($msg, 'opencode', 429);
        }

        // 402: Payment required / Credit exhausted
        if ($response->status() === 402) {
            $body = $response->json();
            $errorMessage = $body['error']['message'] ?? 'Insufficient credit or balance exhausted.';

            throw new LlmRateLimitException(
                "OpenCode credit exhausted (HTTP 402) on [{$model}]: {$errorMessage}",
                'opencode',
                402
            );
        }

        if ($response->failed()) {
            $body = $response->json();
            $errorMessage = $body['error']['message'] ?? $response->body();

            // Catch credit, usage, or rate limit in message text
            if (
                str_contains(strtolower($errorMessage), 'rate limit')
                || str_contains(strtolower($errorMessage), 'free usage limit')
                || str_contains(strtolower($errorMessage), 'insufficient balance')
                || str_contains(strtolower($errorMessage), 'quota')
            ) {
                throw new LlmRateLimitException(
                    "OpenCode limit/balance exceeded on [{$model}]: {$errorMessage}",
                    'opencode',
                    $response->status()
                );
            }

            throw new LlmServiceException(
                "OpenCode API error HTTP {$response->status()} on [{$model}]: {$errorMessage}",
                'opencode',
                $response->status()
            );
        }

        $data = $response->json();
        $rawContent = $data['choices'][0]['message']['content'] ?? '';
        $text = $this->extractContent($rawContent);
        $tokensUsed = $data['usage']['total_tokens'] ?? null;

        return new LlmResponse(
            content: trim($text),
            provider: 'opencode',
            model: $model,
            tokensUsed: $tokensUsed,
            rawPayload: $data,
        );
    }

    /**
     * Extract string text from various response structures (plain string or content blocks with reasoning).
     */
    protected function extractContent(mixed $rawContent): string
    {
        if (is_string($rawContent)) {
            return $rawContent;
        }

        if (is_array($rawContent)) {
            $textParts = [];
            foreach ($rawContent as $part) {
                if (is_string($part)) {
                    $textParts[] = $part;
                } elseif (is_array($part)) {
                    if (($part['type'] ?? '') === 'text' && isset($part['text'])) {
                        $textParts[] = $part['text'];
                    } elseif (isset($part['content']) && is_string($part['content'])) {
                        $textParts[] = $part['content'];
                    }
                }
            }

            if (! empty($textParts)) {
                return implode("\n", $textParts);
            }
        }

        return '';
    }

    public function getProviderName(): string
    {
        return 'opencode';
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }

    public function getPrimaryModel(): string
    {
        return $this->primaryModel;
    }

    public function getReviewModel(): string
    {
        return $this->reviewModel;
    }
}
