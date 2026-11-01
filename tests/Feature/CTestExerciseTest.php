<?php

use App\Livewire\Practice\CTestExercise;
use App\Models\Curriculum;
use App\Models\CurriculumStage;
use App\Models\Gap;
use App\Models\GrammarNode;
use App\Models\LearnerAttempt;
use App\Models\LearnerGrammarProfile;
use App\Models\Passage;
use App\Models\PassageVersion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('unauthenticated users cannot access practice exercise', function () {
    $curriculum = Curriculum::create([
        'title' => 'Souverän A1',
        'slug' => 'sovereign-a1',
        'type' => 'platform_sovereign',
        'cefr_level' => 'A1',
    ]);

    $stage = CurriculumStage::create([
        'curriculum_id' => $curriculum->id,
        'stage_number' => 1,
        'title' => 'Stufe 1',
    ]);

    $passage = Passage::create([
        'curriculum_id' => $curriculum->id,
        'curriculum_stage_id' => $stage->id,
        'passage_type' => 'practice',
        'lifecycle_status' => 'published',
    ]);

    $this->get(route('practice.show', $passage->id))
        ->assertRedirect(route('login'));
});

test('authenticated user can solve C-Test exercise and achieve 80% mastery', function () {
    $user = User::factory()->create();

    $grammarNode = GrammarNode::create([
        'id' => 'ART-NOM-DEF',
        'category' => 'Article',
        'feature' => 'Nominative',
        'subrule' => 'Definite',
        'cefr_level' => 'A1',
    ]);

    $curriculum = Curriculum::create([
        'title' => 'Souverän A1',
        'slug' => 'sovereign-a1',
        'type' => 'platform_sovereign',
        'cefr_level' => 'A1',
    ]);

    $stage = CurriculumStage::create([
        'curriculum_id' => $curriculum->id,
        'stage_number' => 1,
        'title' => 'Stufe 1',
    ]);

    $passage = Passage::create([
        'curriculum_id' => $curriculum->id,
        'curriculum_stage_id' => $stage->id,
        'passage_type' => 'practice',
        'lifecycle_status' => 'published',
    ]);

    $version = PassageVersion::create([
        'passage_id' => $passage->id,
        'version_number' => 1,
        'tier' => 'tier_1',
        'title' => 'Café Einstein',
        'raw_text' => 'Guten Tag. Wir ha[ben] Kaf[fee].',
        'solved_text' => 'Guten Tag. Wir haben Kaffee.',
        'intact_sentence' => 'Guten Tag.',
        'total_words' => 5,
        'total_gaps' => 2,
        'is_published' => true,
    ]);

    $gap1 = Gap::create([
        'passage_version_id' => $version->id,
        'position' => 1,
        'stub' => 'ha',
        'solution' => 'ben',
        'full_word' => 'haben',
        'grammar_node_id' => $grammarNode->id,
    ]);

    $gap2 = Gap::create([
        'passage_version_id' => $version->id,
        'position' => 2,
        'stub' => 'Kaf',
        'solution' => 'fee',
        'full_word' => 'Kaffee',
        'grammar_node_id' => $grammarNode->id,
    ]);

    // Test solving 2/2 correct (100% -> Mastery passed)
    Livewire::actingAs($user)
        ->test(CTestExercise::class, ['passage' => $passage])
        ->assertSee('Guten Tag.')
        ->assertSee('ha')
        ->assertSee('Kaf')
        ->set("inputs.{$gap1->id}", 'ben')
        ->set("inputs.{$gap2->id}", 'fee')
        ->call('submit')
        ->assertSet('evaluation.is_passed', true)
        ->assertSet('evaluation.percentage', 100.00);

    // Verify database attempt
    expect(LearnerAttempt::count())->toBe(1)
        ->and(LearnerAttempt::first()->is_passed)->toBeTrue()
        ->and(LearnerAttempt::first()->score)->toBe(2);

    // Verify grammar profile updated to mastered
    $profile = LearnerGrammarProfile::where('user_id', $user->id)->first();
    expect($profile)->not->toBeNull()
        ->and($profile->status)->toBe('mastered')
        ->and($profile->total_attempts)->toBe(2)
        ->and($profile->total_errors)->toBe(0);
});
