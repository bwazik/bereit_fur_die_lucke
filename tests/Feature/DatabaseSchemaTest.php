<?php

use App\Models\Curriculum;
use App\Models\CurriculumStage;
use App\Models\CurriculumVocabulary;
use App\Models\Gap;
use App\Models\GapResponse;
use App\Models\GrammarNode;
use App\Models\LearnerAttempt;
use App\Models\LearnerGrammarProfile;
use App\Models\Passage;
use App\Models\PassageAuditLog;
use App\Models\PassageVersion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('database schema supports complete curriculum and C-Test relational workflow', function () {
    // 1. Create Curriculum
    $curriculum = Curriculum::create([
        'title' => 'Netzwerk Neu A1',
        'slug' => 'netzwerk-neu-a1',
        'type' => 'textbook',
        'cefr_level' => 'A1',
        'description' => 'Official textbook progression for Netzwerk Neu A1',
    ]);

    expect($curriculum->id)->toBeString()->toHaveLength(36);

    // 2. Create Curriculum Stage
    $stage = CurriculumStage::create([
        'curriculum_id' => $curriculum->id,
        'stage_number' => 1,
        'title' => 'Kapitel 1: Guten Tag!',
        'status' => 'active',
    ]);

    expect($stage->curriculum->id)->toBe($curriculum->id)
        ->and($curriculum->stages)->toHaveCount(1);

    // 3. Create GrammarNode
    $grammarNode = GrammarNode::create([
        'id' => 'ART-DAT-DEF-MASC',
        'category' => 'Article',
        'feature' => 'Dative Case',
        'subrule' => 'Definite Masculine (dem)',
        'cefr_level' => 'A1',
        'description' => 'Use dem for masculine nouns in dative case.',
    ]);

    // Attach GrammarNode to Stage
    $stage->grammarNodes()->attach($grammarNode->id);
    expect($stage->grammarNodes)->toHaveCount(1)
        ->and($stage->grammarNodes->first()->id)->toBe('ART-DAT-DEF-MASC');

    // 4. Create Vocabulary
    $vocab = CurriculumVocabulary::create([
        'curriculum_id' => $curriculum->id,
        'curriculum_stage_id' => $stage->id,
        'lemma' => 'Lehrer',
        'article' => 'der',
        'plural' => 'die Lehrer',
        'cefr_level' => 'A1',
        'provenance' => 'Netzwerk Neu A1 Glossar',
    ]);

    expect($vocab->curriculum->id)->toBe($curriculum->id)
        ->and($stage->vocabularies)->toHaveCount(1);

    // 5. Create Passage and PassageVersion
    $passage = Passage::create([
        'curriculum_id' => $curriculum->id,
        'curriculum_stage_id' => $stage->id,
        'passage_type' => 'practice',
        'current_version' => 1,
        'lifecycle_status' => 'published',
    ]);

    $version = PassageVersion::create([
        'passage_id' => $passage->id,
        'version_number' => 1,
        'tier' => 'tier_1',
        'title' => 'Mein erster Schultag',
        'raw_text' => 'Heute ist mein erster Schultag. Ich gehe in die Sch[ule].',
        'solved_text' => 'Heute ist mein erster Schultag. Ich gehe in die Schule.',
        'intact_sentence' => 'Heute ist mein erster Schultag.',
        'total_words' => 10,
        'total_gaps' => 1,
        'is_published' => true,
        'published_at' => now(),
    ]);

    expect($version->passage->id)->toBe($passage->id)
        ->and($passage->versions)->toHaveCount(1);

    // 6. Create Gap
    $gap = Gap::create([
        'passage_version_id' => $version->id,
        'position' => 1,
        'stub' => 'Sch',
        'solution' => 'ule',
        'full_word' => 'Schule',
        'grammar_node_id' => $grammarNode->id,
        'context_metadata' => [
            'pos' => 'noun',
            'gender' => 'feminine',
            'case' => 'accusative',
        ],
    ]);

    expect($gap->passageVersion->id)->toBe($version->id)
        ->and($gap->grammarNode->id)->toBe('ART-DAT-DEF-MASC')
        ->and($gap->context_metadata)->toBeArray()
        ->and($gap->context_metadata['pos'])->toBe('noun');

    // 7. Create PassageAuditLog
    $auditLog = PassageAuditLog::create([
        'passage_version_id' => $version->id,
        'provider' => 'gemini',
        'model_identifier' => 'gemini-2.5-flash',
        'prompt_hash' => hash('sha256', 'sample prompt'),
        'llm_critique' => ['score' => 95, 'feedback' => 'Natural flow, clear CEFR A1 compliance'],
        'validation_results' => ['passed' => true, 'gap_count' => 1],
        'publication_decision' => 'auto_published',
        'reviewer_notes' => 'Passed automated pipeline',
    ]);

    expect($auditLog->passageVersion->id)->toBe($version->id)
        ->and($auditLog->llm_critique['score'])->toBe(95);

    // 8. Create User and LearnerAttempt
    $user = User::factory()->create();

    $attempt = LearnerAttempt::create([
        'user_id' => $user->id,
        'passage_version_id' => $version->id,
        'mode' => 'practice',
        'score' => 1,
        'max_score' => 1,
        'percentage' => 100.00,
        'time_spent_seconds' => 45,
        'is_passed' => true,
        'completed_at' => now(),
    ]);

    expect($user->learnerAttempts)->toHaveCount(1)
        ->and($attempt->passageVersion->id)->toBe($version->id);

    // 9. Create GapResponse
    $response = GapResponse::create([
        'learner_attempt_id' => $attempt->id,
        'gap_id' => $gap->id,
        'user_input' => 'ule',
        'is_correct' => true,
        'observed_error_type' => null,
    ]);

    expect($attempt->gapResponses)->toHaveCount(1)
        ->and($response->gap->id)->toBe($gap->id)
        ->and($response->is_correct)->toBeTrue();

    // 10. Create LearnerGrammarProfile
    $profile = LearnerGrammarProfile::create([
        'user_id' => $user->id,
        'grammar_node_id' => $grammarNode->id,
        'total_attempts' => 1,
        'total_errors' => 0,
        'error_rate' => 0.00,
        'confidence_score' => 0.70,
        'status' => 'mastered',
        'last_tested_at' => now(),
    ]);

    expect($user->learnerGrammarProfiles)->toHaveCount(1)
        ->and($profile->grammarNode->id)->toBe('ART-DAT-DEF-MASC')
        ->and($profile->status)->toBe('mastered');
});
