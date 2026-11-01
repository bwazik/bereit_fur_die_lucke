<?php

use App\Services\Llm\Exceptions\LlmRateLimitException;
use App\Services\Llm\Exceptions\LlmServiceException;
use App\Services\Llm\OpenCodeClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

uses(TestCase::class);

test('OpenCodeClient generates text using mistral-large-4 as default primary model', function () {
    Http::fake([
        'https://opencode.ai/inference/openai/v1/chat/completions' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => 'Guten Tag aus München!',
                    ],
                ],
            ],
            'usage' => [
                'total_tokens' => 30,
            ],
        ], 200),
    ]);

    $client = new OpenCodeClient(
        apiKey: 'fake-opencode-key',
        primaryModel: 'mistral-large-4',
        reviewModel: 'claude-haiku-5-5'
    );

    $response = $client->generateText('Sag Hallo auf Deutsch');

    expect($response->content)->toBe('Guten Tag aus München!')
        ->and($response->provider)->toBe('opencode')
        ->and($response->model)->toBe('mistral-large-4');
});

test('OpenCodeClient uses claude-haiku-5-5 when is_review option is passed', function () {
    Http::fake([
        'https://opencode.ai/inference/openai/v1/chat/completions' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => 'Grammatiküberprüfung bestanden.',
                    ],
                ],
            ],
            'usage' => [
                'total_tokens' => 45,
            ],
        ], 200),
    ]);

    $client = new OpenCodeClient(
        apiKey: 'fake-opencode-key',
        primaryModel: 'mistral-large-4',
        reviewModel: 'claude-haiku-5-5'
    );

    $response = $client->generateText('Prüfe diesen Text', ['is_review' => true]);

    expect($response->content)->toBe('Grammatiküberprüfung bestanden.')
        ->and($response->model)->toBe('claude-haiku-5-5');
});

test('OpenCodeClient throws LlmRateLimitException on HTTP 429 rate limit', function () {
    Http::fake([
        'https://opencode.ai/inference/openai/v1/chat/completions' => Http::response([
            'error' => [
                'type' => 'FreeUsageLimitError',
                'message' => 'Free usage limit reached. Subscribe to OpenCode Go.',
            ],
        ], 429),
    ]);

    $client = new OpenCodeClient(
        apiKey: 'fake-opencode-key',
        primaryModel: 'mistral-large-4'
    );

    $client->generateText('Test 429');
})->throws(LlmRateLimitException::class);

test('OpenCodeClient throws LlmRateLimitException on HTTP 402 payment required or credit exhausted', function () {
    Http::fake([
        'https://opencode.ai/inference/openai/v1/chat/completions' => Http::response([
            'error' => [
                'message' => 'Credit balance exhausted.',
            ],
        ], 402),
    ]);

    $client = new OpenCodeClient(
        apiKey: 'fake-opencode-key',
        primaryModel: 'mistral-large-4'
    );

    $client->generateText('Test 402');
})->throws(LlmRateLimitException::class);

test('OpenCodeClient throws LlmServiceException on HTTP 500 server error', function () {
    Http::fake([
        'https://opencode.ai/inference/openai/v1/chat/completions' => Http::response([
            'error' => [
                'message' => 'Internal server error',
            ],
        ], 500),
    ]);

    $client = new OpenCodeClient(
        apiKey: 'fake-opencode-key',
        primaryModel: 'mistral-large-4'
    );

    $client->generateText('Test 500');
})->throws(LlmServiceException::class);

test('OpenCodeClient extracts text from multimodal or reasoning content blocks', function () {
    Http::fake([
        'https://opencode.ai/inference/openai/v1/chat/completions' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => [
                            [
                                'type' => 'thinking',
                                'thinking' => [
                                    ['type' => 'text', 'text' => 'Reasoning about German sentence...'],
                                ],
                            ],
                            [
                                'type' => 'text',
                                'text' => 'Im Frühling blühen die Blumen im Park.',
                            ],
                        ],
                    ],
                ],
            ],
            'usage' => [
                'total_tokens' => 75,
            ],
        ], 200),
    ]);

    $client = new OpenCodeClient(
        apiKey: 'fake-opencode-key',
        primaryModel: 'mistral-large-4'
    );

    $response = $client->generateText('Frühlingssatz');

    expect($response->content)->toBe('Im Frühling blühen die Blumen im Park.');
});
