<?php

namespace App\Services\Llm;

class LlmResponse
{
    /**
     * @param  array<string, mixed>|null  $rawPayload
     */
    public function __construct(
        public string $content,
        public string $provider,
        public string $model,
        public ?int $tokensUsed = null,
        public ?array $rawPayload = null,
    ) {}
}
