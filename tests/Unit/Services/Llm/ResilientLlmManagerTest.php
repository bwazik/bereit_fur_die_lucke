<?php

use App\Services\Llm\Exceptions\LlmRateLimitException;
use App\Services\Llm\Exceptions\LlmServiceException;
use App\Services\Llm\LlmClientInterface;
use App\Services\Llm\LlmResponse;
use App\Services\Llm\ResilientLlmManager;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

uses(TestCase::class);

test('ResilientLlmManager uses primary provider when successful', function () {
    $primary = Mockery::mock(LlmClientInterface::class);
    $primary->shouldReceive('getProviderName')->andReturn('gemini');
    $primary->shouldReceive('generateText')
        ->once()
        ->with('Hello German', [])
        ->andReturn(new LlmResponse(
            content: 'Guten Tag',
            provider: 'gemini',
            model: 'gemini-2.5-flash',
            tokensUsed: 15
        ));

    $fallback = Mockery::mock(LlmClientInterface::class);
    $fallback->shouldReceive('getProviderName')->andReturn('groq');
    $fallback->shouldNotReceive('generateText');

    $manager = new ResilientLlmManager(
        primaryClient: $primary,
        fallbackClient: $fallback,
        autoFallback: true
    );

    $response = $manager->generateText('Hello German');

    expect($response->content)->toBe('Guten Tag')
        ->and($response->provider)->toBe('gemini')
        ->and($response->model)->toBe('gemini-2.5-flash');
});

test('ResilientLlmManager automatically falls back to Groq on 429 rate limit error', function () {
    Log::shouldReceive('warning')->once();

    $primary = Mockery::mock(LlmClientInterface::class);
    $primary->shouldReceive('getProviderName')->andReturn('gemini');
    $primary->shouldReceive('generateText')
        ->once()
        ->with('Generate passage', [])
        ->andThrow(new LlmRateLimitException('Resource exhausted', 'gemini', 429));

    $fallback = Mockery::mock(LlmClientInterface::class);
    $fallback->shouldReceive('getProviderName')->andReturn('groq');
    $fallback->shouldReceive('generateText')
        ->once()
        ->with('Generate passage', [])
        ->andReturn(new LlmResponse(
            content: 'Fallback passage from Groq',
            provider: 'groq',
            model: 'openai/gpt-oss-120b',
            tokensUsed: 40
        ));

    $manager = new ResilientLlmManager(
        primaryClient: $primary,
        fallbackClient: $fallback,
        autoFallback: true
    );

    $response = $manager->generateText('Generate passage');

    expect($response->content)->toBe('Fallback passage from Groq')
        ->and($response->provider)->toBe('groq')
        ->and($response->model)->toBe('openai/gpt-oss-120b');
});

test('ResilientLlmManager automatically falls back to Groq on 500 service error', function () {
    Log::shouldReceive('warning')->once();

    $primary = Mockery::mock(LlmClientInterface::class);
    $primary->shouldReceive('getProviderName')->andReturn('gemini');
    $primary->shouldReceive('generateText')
        ->once()
        ->andThrow(new LlmServiceException('Internal server error', 'gemini', 500));

    $fallback = Mockery::mock(LlmClientInterface::class);
    $fallback->shouldReceive('getProviderName')->andReturn('groq');
    $fallback->shouldReceive('generateText')
        ->once()
        ->andReturn(new LlmResponse(
            content: 'Resilient Groq output',
            provider: 'groq',
            model: 'openai/gpt-oss-120b'
        ));

    $manager = new ResilientLlmManager(
        primaryClient: $primary,
        fallbackClient: $fallback,
        autoFallback: true
    );

    $response = $manager->generateText('Test 500 fallback');

    expect($response->content)->toBe('Resilient Groq output')
        ->and($response->provider)->toBe('groq');
});

test('ResilientLlmManager rethrows exception when autoFallback is disabled', function () {
    $primary = Mockery::mock(LlmClientInterface::class);
    $primary->shouldReceive('getProviderName')->andReturn('gemini');
    $primary->shouldReceive('generateText')
        ->once()
        ->andThrow(new LlmRateLimitException('Rate limit hit', 'gemini', 429));

    $fallback = Mockery::mock(LlmClientInterface::class);
    $fallback->shouldReceive('getProviderName')->andReturn('groq');
    $fallback->shouldNotReceive('generateText');

    $manager = new ResilientLlmManager(
        primaryClient: $primary,
        fallbackClient: $fallback,
        autoFallback: false
    );

    $manager->generateText('No fallback prompt');
})->throws(LlmRateLimitException::class);

test('ResilientLlmManager throws combined exception when both providers fail', function () {
    Log::shouldReceive('warning')->once();
    Log::shouldReceive('error')->once();

    $primary = Mockery::mock(LlmClientInterface::class);
    $primary->shouldReceive('getProviderName')->andReturn('gemini');
    $primary->shouldReceive('generateText')
        ->once()
        ->andThrow(new LlmRateLimitException('Gemini 429', 'gemini', 429));

    $fallback = Mockery::mock(LlmClientInterface::class);
    $fallback->shouldReceive('getProviderName')->andReturn('groq');
    $fallback->shouldReceive('generateText')
        ->once()
        ->andThrow(new LlmServiceException('Groq 503', 'groq', 503));

    $manager = new ResilientLlmManager(
        primaryClient: $primary,
        fallbackClient: $fallback,
        autoFallback: true
    );

    $manager->generateText('Both fail prompt');
})->throws(LlmServiceException::class, 'All LLM providers exhausted');

test('ResilientLlmManager supports 3-tier fallback chain (OpenCode -> Gemini -> Groq)', function () {
    Log::shouldReceive('warning')->twice();
    Log::shouldReceive('error')->once();

    $opencode = Mockery::mock(LlmClientInterface::class);
    $opencode->shouldReceive('getProviderName')->andReturn('opencode');
    $opencode->shouldReceive('generateText')
        ->once()
        ->andThrow(new LlmRateLimitException('OpenCode credit exhausted', 'opencode', 402));

    $gemini = Mockery::mock(LlmClientInterface::class);
    $gemini->shouldReceive('getProviderName')->andReturn('gemini');
    $gemini->shouldReceive('generateText')
        ->once()
        ->andThrow(new LlmRateLimitException('Gemini 429', 'gemini', 429));

    $groq = Mockery::mock(LlmClientInterface::class);
    $groq->shouldReceive('getProviderName')->andReturn('groq');
    $groq->shouldReceive('generateText')
        ->once()
        ->andReturn(new LlmResponse(
            content: 'Success from Groq tertiary fallback',
            provider: 'groq',
            model: 'openai/gpt-oss-120b'
        ));

    $manager = new ResilientLlmManager(
        primaryClient: $opencode,
        fallbackClient: [$gemini, $groq],
        autoFallback: true
    );

    $response = $manager->generateText('Generate with 3 tiers');

    expect($response->content)->toBe('Success from Groq tertiary fallback')
        ->and($response->provider)->toBe('groq');
});
