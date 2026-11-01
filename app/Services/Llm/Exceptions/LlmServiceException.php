<?php

namespace App\Services\Llm\Exceptions;

use Exception;

class LlmServiceException extends Exception
{
    public function __construct(
        string $message = 'LLM provider service error occurred.',
        public ?string $provider = null,
        int $code = 500,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}
