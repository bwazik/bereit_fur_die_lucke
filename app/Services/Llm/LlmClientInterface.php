<?php

namespace App\Services\Llm;

use App\Services\Llm\Exceptions\LlmRateLimitException;
use App\Services\Llm\Exceptions\LlmServiceException;

interface LlmClientInterface
{
    /**
     * Generate text from the LLM provider.
     *
     * @param  array<string, mixed>  $options
     *
     * @throws LlmRateLimitException
     * @throws LlmServiceException
     */
    public function generateText(string $prompt, array $options = []): LlmResponse;

    /**
     * Get the unique name of this provider (e.g. 'gemini', 'groq').
     */
    public function getProviderName(): string;

    /**
     * Check if this provider has an active API key configured.
     */
    public function isConfigured(): bool;
}
