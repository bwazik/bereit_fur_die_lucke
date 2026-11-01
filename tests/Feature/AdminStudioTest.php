<?php

use App\Livewire\Admin\Studio;
use App\Models\Curriculum;
use App\Models\CurriculumStage;
use App\Models\Passage;
use App\Models\PassageVersion;
use App\Models\User;
use App\Services\Llm\LlmClientInterface;
use App\Services\Llm\LlmResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('unauthenticated users are redirected from admin studio to login', function () {
    $this->get(route('admin.studio'))
        ->assertRedirect(route('login'));
});

test('authenticated user can view admin studio and see curricula', function () {
    $user = User::factory()->create();

    $curriculum = Curriculum::create([
        'title' => 'Plattform Souverän — A1',
        'slug' => 'sovereign-a1',
        'type' => 'platform_sovereign',
        'cefr_level' => 'A1',
    ]);

    CurriculumStage::create([
        'curriculum_id' => $curriculum->id,
        'stage_number' => 1,
        'title' => 'Stufe 1',
        'status' => 'active',
    ]);

    $this->actingAs($user)
        ->get(route('admin.studio'))
        ->assertOk()
        ->assertSee('Admin Studio — C-Test Content Factory')
        ->assertSee('Plattform Souverän — A1');
});

test('AdminStudio can generate and publish passage with mocked LLM', function () {
    $user = User::factory()->create();

    $curriculum = Curriculum::create([
        'title' => 'Netzwerk Neu — A1',
        'slug' => 'netzwerk-neu-a1',
        'type' => 'textbook',
        'cefr_level' => 'A1',
    ]);

    $stage = CurriculumStage::create([
        'curriculum_id' => $curriculum->id,
        'stage_number' => 1,
        'title' => 'Kapitel 1: Guten Tag!',
        'status' => 'active',
    ]);

    // Mock LLM Client
    $mockLlm = Mockery::mock(LlmClientInterface::class);

    $passageText = 'Heute ist ein schöner Tag in Berlin. Wir gehen gerne spazieren und trinken Kaffee im Park.';
    $mockLlm->shouldReceive('generateText')
        ->once()
        ->andReturn(new LlmResponse(
            content: $passageText,
            provider: 'gemini',
            model: 'gemini-2.5-flash'
        ));

    $critiqueJson = json_encode([
        'score' => 90,
        'linguistic_flags' => [],
        'gap_metadata' => [
            1 => ['pos' => 'verb'],
            2 => ['pos' => 'verb'],
            3 => ['pos' => 'verb'],
        ],
    ]);

    $mockLlm->shouldReceive('generateText')
        ->once()
        ->andReturn(new LlmResponse(
            content: $critiqueJson,
            provider: 'gemini',
            model: 'gemini-2.5-flash'
        ));

    $this->app->instance(LlmClientInterface::class, $mockLlm);

    Livewire::actingAs($user)
        ->test(Studio::class)
        ->set('selectedCurriculumId', $curriculum->id)
        ->set('selectedStageId', $stage->id)
        ->set('topic', 'Ein schöner Tag in Berlin')
        ->set('passageType', 'practice')
        ->set('tier', 'tier_1')
        ->set('targetGaps', 3)
        ->call('generatePassage')
        ->assertHasNoErrors()
        ->assertSet('lastResult.is_published', true);

    expect(Passage::count())->toBe(1)
        ->and(Passage::first()->lifecycle_status)->toBe('published');
});

test('AdminStudio can approve and reject flagged passages', function () {
    $user = User::factory()->create();

    $curriculum = Curriculum::create([
        'title' => 'Menschen — A1',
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

    $passage = Passage::create([
        'curriculum_id' => $curriculum->id,
        'curriculum_stage_id' => $stage->id,
        'passage_type' => 'practice',
        'current_version' => 1,
        'lifecycle_status' => 'flagged_review',
    ]);

    PassageVersion::create([
        'passage_id' => $passage->id,
        'version_number' => 1,
        'tier' => 'tier_1',
        'title' => 'Flagged Passage',
        'raw_text' => 'Raw text with gaps',
        'solved_text' => 'Solved text',
        'intact_sentence' => 'Intact sentence.',
        'total_words' => 20,
        'total_gaps' => 5,
        'is_published' => false,
    ]);

    // Test Approval
    Livewire::actingAs($user)
        ->test(Studio::class)
        ->call('approvePassage', $passage->id);

    expect($passage->fresh()->lifecycle_status)->toBe('published')
        ->and($passage->fresh()->versions->first()->is_published)->toBeTrue();

    // Test Rejection
    Livewire::actingAs($user)
        ->test(Studio::class)
        ->call('rejectPassage', $passage->id);

    expect($passage->fresh()->lifecycle_status)->toBe('rejected')
        ->and($passage->fresh()->versions->first()->is_published)->toBeFalse();
});
