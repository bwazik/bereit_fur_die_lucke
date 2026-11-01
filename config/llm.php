<?php

return [

    /*
    |--------------------------------------------------------------------------
    | LLM Provider Configuration
    |--------------------------------------------------------------------------
    |
    | Multi-provider configuration with automatic failover between primary
    | (Google Gemini) and fallback (GroqCloud) upon rate-limit (429) or
    | service unavailability (5xx) responses (D-35).
    |
    */

    'primary' => env('LLM_PRIMARY_PROVIDER', 'gemini'),

    'fallback' => env('LLM_FALLBACK_PROVIDER', 'groq'),

    'auto_fallback' => env('LLM_AUTO_FALLBACK', true),

    'providers' => [

        'gemini' => [
            'api_key' => env('GEMINI_API_KEY'),
            'model' => env('GEMINI_MODEL', 'gemini-2.5-flash'),
            'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
            'timeout' => (int) env('GEMINI_TIMEOUT', 30),
        ],

        'groq' => [
            'api_key' => env('GROQ_API_KEY'),
            'primary_model' => env('GROQ_PRIMARY_MODEL', 'openai/gpt-oss-120b'),
            'secondary_model' => env('GROQ_SECONDARY_MODEL', 'qwen/qwen3.8-27b'),
            'base_url' => env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'),
            'timeout' => (int) env('GROQ_TIMEOUT', 30),
        ],

        'opencode' => [
            'api_key' => env('OPENCODE_API_KEY'),
            'model' => env('OPENCODE_MODEL', 'mistral-large-4'),
            'review_model' => env('OPENCODE_REVIEW_MODEL', 'claude-haiku-5-5'),
            'base_url' => env('OPENCODE_BASE_URL', 'https://opencode.ai/inference/openai/v1'),
            'timeout' => (int) env('OPENCODE_TIMEOUT', 30),
        ],

    ],

];
