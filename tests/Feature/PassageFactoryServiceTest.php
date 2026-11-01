<?php

use App\Models\Curriculum;
use App\Models\CurriculumStage;
use App\Services\ContentFactory\PassageFactoryService;
use App\Services\CTest\CTestEngine;
use App\Services\Llm\LlmClientInterface;
use App\Services\Llm\LlmResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('PassageFactoryService automatically publishes valid passages without exception flags', function () {
    $curriculum = Curriculum::create([
        'title' => 'Plattform Souverän A1',
        'slug' => 'sovereign-a1',
        'type' => 'platform_sovereign',
        'cefr_level' => 'A1',
    ]);

    $stage = CurriculumStage::create([
        'curriculum_id' => $curriculum->id,
        'stage_number' => 1,
        'title' => 'Begrüßung und Alltag',
        'status' => 'active',
    ]);

    // Mock LLM Client
    $mockLlm = Mockery::mock(LlmClientInterface::class);

    // Call 1: Drafting passage
    $sampleGermanPassage = 'Heute ist ein schöner Tag in Berlin. Wir gehen gerne spazieren und trinken Kaffee in einem kleinen Café.';
    $mockLlm->shouldReceive('generateText')
        ->once()
        ->andReturn(new LlmResponse(
            content: $sampleGermanPassage,
            provider: 'gemini',
            model: 'gemini-2.5-flash',
            tokensUsed: 60
        ));

    // Call 2: Critique
    $mockCritiqueJson = json_encode([
        'score' => 95,
        'linguistic_flags' => [],
        'gap_metadata' => [
            1 => ['pos' => 'verb', 'grammar_feature' => 'plural_present'],
            2 => ['pos' => 'verb', 'grammar_feature' => 'infinitive'],
            3 => ['pos' => 'verb', 'grammar_feature' => 'plural_present'],
        ],
    ]);

    $mockLlm->shouldReceive('generateText')
        ->once()
        ->andReturn(new LlmResponse(
            content: $mockCritiqueJson,
            provider: 'gemini',
            model: 'gemini-2.5-flash',
            tokensUsed: 80
        ));

    $factory = new PassageFactoryService($mockLlm, new CTestEngine);

    $result = $factory->createPassage(
        stage: $stage,
        topic: 'Ein Tag in Berlin',
        passageType: 'practice',
        tier: 'tier_1',
        targetGaps: 3 // Target 3 gaps matching the passage
    );

    expect($result['is_published'])->toBeTrue()
        ->and($result['validation_passed'])->toBeTrue()
        ->and($result['exception_flags'])->toBeEmpty()
        ->and($result['passage']->lifecycle_status)->toBe('published')
        ->and($result['version']->is_published)->toBeTrue()
        ->and($result['version']->gaps)->toHaveCount(3)
        ->and($result['audit_log']->publication_decision)->toBe('auto_published');
});

test('PassageFactoryService flags passage for review when exceptions are detected', function () {
    $curriculum = Curriculum::create([
        'title' => 'Menschen A1',
        'slug' => 'menschen-a1',
        'type' => 'textbook',
        'cefr_level' => 'A1',
    ]);

    $stage = CurriculumStage::create([
        'curriculum_id' => $curriculum->id,
        'stage_number' => 1,
        'title' => 'Lektion 1',
        'status' => 'active',
    ]);

    $mockLlm = Mockery::mock(LlmClientInterface::class);

    // Draft with too few words for 10 gaps
    $shortPassage = 'Hallo Welt. Wir lernen Deutsch.';
    $mockLlm->shouldReceive('generateText')
        ->once()
        ->andReturn(new LlmResponse(
            content: $shortPassage,
            provider: 'groq',
            model: 'openai/gpt-oss-120b'
        ));

    // Critique with linguistic flag
    $mockCritique = json_encode([
        'score' => 60,
        'linguistic_flags' => ['too_short_for_target_gaps'],
    ]);

    $mockLlm->shouldReceive('generateText')
        ->once()
        ->andReturn(new LlmResponse(
            content: $mockCritique,
            provider: 'groq',
            model: 'openai/gpt-oss-120b'
        ));

    $factory = new PassageFactoryService($mockLlm, new CTestEngine);

    $result = $factory->createPassage(
        stage: $stage,
        topic: 'Lektion 1 Start',
        passageType: 'practice',
        tier: 'tier_1',
        targetGaps: 10
    );

    expect($result['is_published'])->toBeFalse()
        ->and($result['passage']->lifecycle_status)->toBe('flagged_review')
        ->and($result['version']->is_published)->toBeFalse()
        ->and($result['audit_log']->publication_decision)->toBe('flagged_review')
        ->and($result['exception_flags'])->not->toBeEmpty();
});
