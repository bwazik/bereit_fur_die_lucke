<?php

namespace App\Services\Llm;

use App\Services\Llm\Exceptions\LlmRateLimitException;
use App\Services\Llm\Exceptions\LlmServiceException;
use Illuminate\Support\Facades\Log;
use Throwable;

class ResilientLlmManager implements LlmClientInterface
{
    /** @var array<LlmClientInterface> */
    protected array $fallbackClients;

    /**
     * @param  LlmClientInterface|array<LlmClientInterface>  $fallbackClient
     */
    public function __construct(
        protected LlmClientInterface $primaryClient,
        LlmClientInterface|array $fallbackClient,
        protected bool $autoFallback = true,
    ) {
        $this->fallbackClients = is_array($fallbackClient) ? array_values($fallbackClient) : [$fallbackClient];
    }

    public function generateText(string $prompt, array $options = []): LlmResponse
    {
        $primaryName = $this->primaryClient->getProviderName();

        try {
            return $this->primaryClient->generateText($prompt, $options);
        } catch (LlmRateLimitException|LlmServiceException $e) {
            if (! $this->autoFallback || empty($this->fallbackClients)) {
                throw $e;
            }

            $errors = ["Primary [{$primaryName}]: {$e->getMessage()}"];
            $lastException = $e;

            foreach ($this->fallbackClients as $fallbackClient) {
                $fallbackName = $fallbackClient->getProviderName();

                Log::warning("Primary LLM provider [{$primaryName}] failed ({$e->getMessage()}). Automatically falling back to [{$fallbackName}].", [
                    'primary' => $primaryName,
                    'fallback' => $fallbackName,
                    'error_code' => $e->getCode(),
                ]);

                try {
                    return $fallbackClient->generateText($prompt, $options);
                } catch (Throwable $fallbackError) {
                    $errors[] = "Fallback [{$fallbackName}]: {$fallbackError->getMessage()}";
                    $lastException = $fallbackError;

                    Log::error("Fallback LLM provider [{$fallbackName}] also failed ({$fallbackError->getMessage()}).", [
                        'primary_error' => $e->getMessage(),
                        'fallback_error' => $fallbackError->getMessage(),
                    ]);
                }
            }

            throw new LlmServiceException(
                'All LLM providers exhausted. '.implode('; ', $errors),
                'multi_provider',
                503,
                $lastException
            );
        }
    }

    public function getProviderName(): string
    {
        return $this->primaryClient->getProviderName();
    }

    public function isConfigured(): bool
    {
        if ($this->primaryClient->isConfigured()) {
            return true;
        }

        foreach ($this->fallbackClients as $client) {
            if ($client->isConfigured()) {
                return true;
            }
        }

        return false;
    }

    public function getPrimaryClient(): LlmClientInterface
    {
        return $this->primaryClient;
    }

    public function getFallbackClient(): LlmClientInterface
    {
        return $this->fallbackClients[0] ?? $this->primaryClient;
    }

    /**
     * @return array<LlmClientInterface>
     */
    public function getFallbackClients(): array
    {
        return $this->fallbackClients;
    }

    protected function resolveClient(string $provider): LlmClientInterface
    {
        return match (strtolower($provider)) {
            'opencode' => app(OpenCodeClient::class),
            'groq' => app(GroqClient::class),
            default => app(GeminiClient::class),
        };
    }
}
