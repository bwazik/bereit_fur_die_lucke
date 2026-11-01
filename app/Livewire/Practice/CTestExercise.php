<?php

namespace App\Livewire\Practice;

use App\Models\Gap;
use App\Models\GapResponse;
use App\Models\LearnerAttempt;
use App\Models\LearnerGrammarProfile;
use App\Models\Passage;
use App\Models\PassageVersion;
use App\Services\CTest\DeterministicScoringEngine;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('C-Test Übung')]
class CTestExercise extends Component
{
    public Passage $passage;

    public PassageVersion $version;

    /**
     * @var array<string, string> gap_id => user_input
     */
    public array $inputs = [];

    public int $startTime = 0;

    public bool $isSubmitted = false;

    public ?array $evaluation = null;

    public ?LearnerAttempt $attempt = null;

    public function mount(Passage $passage): void
    {
        $this->passage = $passage->load(['curriculum', 'stage', 'versions.gaps']);
        $latest = $this->passage->versions->where('is_published', true)->first()
            ?? $this->passage->versions->first();

        if (! $latest) {
            abort(404, 'Passage version not found.');
        }

        $this->version = $latest;
        $this->startTime = time();

        foreach ($this->version->gaps as $gap) {
            $this->inputs[$gap->id] = '';
        }
    }

    public function submit(DeterministicScoringEngine $scoring): void
    {
        if ($this->isSubmitted) {
            return;
        }

        $expectedGaps = $this->version->gaps->map(fn (Gap $g) => [
            'gap_id' => $g->id,
            'solution' => $g->solution,
            'grammar_node_id' => $g->grammar_node_id,
        ])->all();

        $this->evaluation = $scoring->evaluateAttempt($expectedGaps, $this->inputs);
        $timeSpent = max(1, time() - $this->startTime);
        $this->isSubmitted = true;

        $user = Auth::user();
        if ($user) {
            // 1. Create LearnerAttempt
            $this->attempt = LearnerAttempt::create([
                'user_id' => $user->id,
                'passage_version_id' => $this->version->id,
                'mode' => $this->passage->passage_type,
                'score' => $this->evaluation['correct_count'],
                'max_score' => $this->evaluation['total_gaps'],
                'percentage' => $this->evaluation['percentage'],
                'time_spent_seconds' => $timeSpent,
                'is_passed' => $this->evaluation['is_passed'],
                'completed_at' => now(),
            ]);

            // 2. Create GapResponses & Update LearnerGrammarProfile
            foreach ($this->version->gaps as $gap) {
                $userInput = $this->inputs[$gap->id] ?? '';
                $isCorrect = trim($userInput) === trim($gap->solution);

                GapResponse::create([
                    'learner_attempt_id' => $this->attempt->id,
                    'gap_id' => $gap->id,
                    'user_input' => $userInput,
                    'is_correct' => $isCorrect,
                    'observed_error_type' => $isCorrect ? null : 'incorrect_production',
                ]);

                // Update Grammar Profile if gap is tagged with a grammar node
                if ($gap->grammar_node_id) {
                    $profile = LearnerGrammarProfile::firstOrCreate(
                        ['user_id' => $user->id, 'grammar_node_id' => $gap->grammar_node_id],
                        ['total_attempts' => 0, 'total_errors' => 0, 'confidence_score' => 0.50]
                    );

                    $profile->total_attempts += 1;
                    if (! $isCorrect) {
                        $profile->total_errors += 1;
                    }

                    $errorRate = ($profile->total_errors / $profile->total_attempts) * 100;
                    $profile->error_rate = round($errorRate, 2);
                    $profile->status = $errorRate <= 20.0 ? 'mastered' : 'needs_practice';
                    $profile->last_tested_at = now();
                    $profile->save();
                }
            }

            if ($this->evaluation['is_passed']) {
                Flux::toast(variant: 'success', text: __('Glückwunsch! Du hast die 80%-Meisterschwelle erreicht!'));
            } else {
                Flux::toast(variant: 'warning', text: __('Ergebnis gespeichert: ').$this->evaluation['percentage'].'% (Schwelle: 80%)');
            }
        }
    }

    public function resetExercise(): void
    {
        $this->isSubmitted = false;
        $this->evaluation = null;
        $this->attempt = null;
        $this->startTime = time();

        foreach ($this->version->gaps as $gap) {
            $this->inputs[$gap->id] = '';
        }
    }

    public function render()
    {
        return view('livewire.practice.c-test-exercise')
            ->layout('layouts.app', ['title' => $this->version->title]);
    }
}
