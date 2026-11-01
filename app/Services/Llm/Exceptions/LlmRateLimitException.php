<?php

namespace App\Services\Llm\Exceptions;

use Exception;

class LlmRateLimitException extends Exception
{
    public function __construct(
        string $message = 'LLM provider rate limit or quota exceeded.',
        public ?string $provider = null,
        int $code = 429,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}
