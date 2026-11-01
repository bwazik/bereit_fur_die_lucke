<?php

use App\Services\Llm\Exceptions\LlmRateLimitException;
use App\Services\Llm\GroqClient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

uses(TestCase::class);

test('GroqClient generates text using primary model', function () {
    Http::fake([
        'https://api.groq.com/openai/v1/chat/completions' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => 'Guten Tag aus Berlin!',
                    ],
                ],
            ],
            'usage' => [
                'total_tokens' => 25,
            ],
        ], 200),
    ]);

    $client = new GroqClient(
        apiKey: 'fake-groq-key',
        primaryModel: 'openai/gpt-oss-120b',
        secondaryModel: 'qwen/qwen3.8-27b'
    );

    $response = $client->generateText('Sag Hallo');

    expect($response->content)->toBe('Guten Tag aus Berlin!')
        ->and($response->provider)->toBe('groq')
        ->and($response->model)->toBe('openai/gpt-oss-120b');
});

test('GroqClient automatically switches from primary to secondary model when primary hits 429 rate limit', function () {
    Log::shouldReceive('warning')->once();

    Http::fake([
        'https://api.groq.com/openai/v1/chat/completions' => Http::sequence()
            ->push(['error' => ['message' => 'Rate limit exceeded on 120b']], 429, ['retry-after' => '5'])
            ->push([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Resilient response from Qwen 27B',
                        ],
                    ],
                ],
                'usage' => ['total_tokens' => 30],
            ], 200),
    ]);

    $client = new GroqClient(
        apiKey: 'fake-groq-key',
        primaryModel: 'openai/gpt-oss-120b',
        secondaryModel: 'qwen/qwen3.8-27b'
    );

    $response = $client->generateText('Generate German text');

    expect($response->content)->toBe('Resilient response from Qwen 27B')
        ->and($response->model)->toBe('qwen/qwen3.8-27b');
});

test('GroqClient throws rate limit exception if secondary model also hits 429', function () {
    Log::shouldReceive('warning')->once();

    Http::fake([
        'https://api.groq.com/openai/v1/chat/completions' => Http::sequence()
            ->push(['error' => ['message' => 'Rate limit on 120b']], 429)
            ->push(['error' => ['message' => 'Rate limit on Qwen']], 429),
    ]);

    $client = new GroqClient(
        apiKey: 'fake-groq-key',
        primaryModel: 'openai/gpt-oss-120b',
        secondaryModel: 'qwen/qwen3.8-27b'
    );

    $client->generateText('Fail test');
})->throws(LlmRateLimitException::class);
