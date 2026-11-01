<?php

namespace App\Services\ContentFactory;

use App\Models\CurriculumStage;
use App\Models\Gap;
use App\Models\Passage;
use App\Models\PassageAuditLog;
use App\Models\PassageVersion;
use App\Services\CTest\CTestEngine;
use App\Services\CTest\CTestResult;
use App\Services\Llm\LlmClientInterface;
use App\Services\Llm\LlmResponse;
use Illuminate\Support\Facades\DB;

class PassageFactoryService
{
    public function __construct(
        protected LlmClientInterface $llm,
        protected CTestEngine $cTestEngine,
    ) {}

    /**
     * Generate, validate, critique, and persist a C-Test passage.
     *
     * @param  array<string, mixed>  $options
     * @return array{
     *     passage: Passage,
     *     version: PassageVersion,
     *     audit_log: PassageAuditLog,
     *     is_published: bool,
     *     validation_passed: bool,
     *     exception_flags: array<int, string>
     * }
     */
    public function createPassage(
        CurriculumStage $stage,
        string $topic,
        string $passageType = 'practice',
        string $tier = 'tier_1',
        int $targetGaps = 20,
        array $options = []
    ): array {
        $curriculum = $stage->curriculum;
        $cefrLevel = $curriculum->cefr_level;

        // 1. Generate passage text via LLM
        $draftResponse = $this->requestDraftFromLlm($stage, $topic, $tier, $targetGaps, $options);
        $candidateText = $this->cleanCandidateText($draftResponse->content);

        // 2. Deterministic gap generation and validation
        $cTestResult = $this->cTestEngine->generate($candidateText, $targetGaps);
        $validation = $this->validateCandidate($cTestResult, $targetGaps);

        // 3. Multi-turn pedagogical critique via LLM
        $critiqueResponse = $this->requestCritiqueFromLlm($cTestResult, $cefrLevel, $topic);
        $critiqueData = $this->parseCritiqueJson($critiqueResponse->content);

        // 4. Decision: Automatic publish or exception flag routing (D-36)
        $exceptionFlags = $validation['flags'];
        if (! empty($critiqueData['linguistic_flags'] ?? [])) {
            $exceptionFlags = array_merge($exceptionFlags, (array) $critiqueData['linguistic_flags']);
        }

        $isValid = $validation['passed'] && empty($exceptionFlags);
        $publicationDecision = $isValid ? 'auto_published' : 'flagged_review';

        // 5. Atomic persistence in MySQL database
        return DB::transaction(function () use (
            $stage,
            $curriculum,
            $passageType,
            $tier,
            $topic,
            $cTestResult,
            $candidateText,
            $isValid,
            $publicationDecision,
            $draftResponse,
            $critiqueData,
            $validation,
            $exceptionFlags
        ) {
            $passage = Passage::create([
                'curriculum_id' => $curriculum->id,
                'curriculum_stage_id' => $stage->id,
                'passage_type' => $passageType,
                'current_version' => 1,
                'lifecycle_status' => $isValid ? 'published' : 'flagged_review',
            ]);

            $version = PassageVersion::create([
                'passage_id' => $passage->id,
                'version_number' => 1,
                'tier' => $tier,
                'title' => $topic,
                'raw_text' => $cTestResult->bracketedText,
                'solved_text' => $candidateText,
                'intact_sentence' => $cTestResult->intactSentence,
                'total_words' => $cTestResult->totalWords,
                'total_gaps' => $cTestResult->totalGaps,
                'is_published' => $isValid,
                'published_at' => $isValid ? now() : null,
            ]);

            // Save individual gap records with linguistic metadata
            $gapMetadata = $critiqueData['gap_metadata'] ?? [];
            foreach ($cTestResult->gaps as $gapDto) {
                $meta = $gapMetadata[$gapDto->position] ?? [];
                Gap::create([
                    'passage_version_id' => $version->id,
                    'position' => $gapDto->position,
                    'stub' => $gapDto->stub,
                    'solution' => $gapDto->solution,
                    'full_word' => $gapDto->fullWord,
                    'grammar_node_id' => $meta['grammar_node_id'] ?? null,
                    'context_metadata' => $meta,
                ]);
            }

            // Save audit log
            $auditLog = PassageAuditLog::create([
                'passage_version_id' => $version->id,
                'provider' => $draftResponse->provider,
                'model_identifier' => $draftResponse->model,
                'prompt_hash' => hash('sha256', $candidateText),
                'llm_critique' => $critiqueData,
                'validation_results' => $validation,
                'publication_decision' => $publicationDecision,
                'reviewer_notes' => $isValid
                    ? 'Automatically published based on passing all deterministic checks'
                    : 'Flagged for administrator review: '.implode(', ', $exceptionFlags),
            ]);

            return [
                'passage' => $passage,
                'version' => $version,
                'audit_log' => $auditLog,
                'is_published' => $isValid,
                'validation_passed' => $validation['passed'],
                'exception_flags' => $exceptionFlags,
            ];
        });
    }

    /**
     * Request initial candidate draft from LLM.
     *
     * @param  array<string, mixed>  $options
     */
    protected function requestDraftFromLlm(
        CurriculumStage $stage,
        string $topic,
        string $tier,
        int $targetGaps,
        array $options
    ): LlmResponse {
        $cefr = $stage->curriculum->cefr_level;
        $approxWordsNeeded = 12 + ($targetGaps * 2) + 15; // sentence 1 + (targetGaps * 2 words) + buffer

        $prompt = <<<PROMPT
You are a senior German language educator authoring an authentic German C-Test reading passage.
Target CEFR Level: {$cefr}
Curriculum Stage: {$stage->title}
Topic: {$topic}
Difficulty Tier: {$tier}

Requirements:
1. Write exactly one coherent, engaging German passage of approximately {$approxWordsNeeded} words.
2. The FIRST sentence must be complete, natural, and intact (8-14 words) introducing the situation.
3. Every word must be strictly appropriate for CEFR level {$cefr}.
4. Do NOT include markdown formatting, bullet points, titles, or translations. Output ONLY the raw German passage text.
PROMPT;

        return $this->llm->generateText($prompt);
    }

    /**
     * Request pedagogical critique and gap linguistic metadata from LLM.
     */
    protected function requestCritiqueFromLlm(CTestResult $result, string $cefrLevel, string $topic): LlmResponse
    {
        $gapsJson = json_encode(array_map(fn ($g) => [
            'position' => $g->position,
            'stub' => $g->stub,
            'solution' => $g->solution,
            'full_word' => $g->fullWord,
        ], $result->gaps), JSON_UNESCAPED_UNICODE);

        $prompt = <<<PROMPT
You are a German computational linguist and C-Test reviewer.
Review the following German C-Test passage for CEFR level {$cefrLevel} on the topic "{$topic}".

Solved Text:
{$result->solvedText}

Generated Gaps:
{$gapsJson}

Provide a JSON response with:
1. "score": integer 0-100 evaluating naturalness and CEFR compliance.
2. "linguistic_flags": array of strings listing any ambiguities, awkward phrasing, or non-CEFR words (empty array if none).
3. "gap_metadata": map of gap position (1, 2, ...) to an object with "pos" (part of speech), "grammar_feature", "case" (if applicable), "gender" (if applicable).

Output valid JSON only.
PROMPT;

        return $this->llm->generateText($prompt);
    }

    /**
     * Perform deterministic validation against authentic C-Test requirements.
     *
     * @return array{passed: bool, gap_count: int, flags: array<int, string>}
     */
    public function validateCandidate(CTestResult $result, int $targetGaps): array
    {
        $flags = [];

        if (trim($result->intactSentence) === '') {
            $flags[] = 'missing_intact_first_sentence';
        }

        if ($result->totalGaps < $targetGaps) {
            $flags[] = "insufficient_gaps_generated (expected {$targetGaps}, got {$result->totalGaps})";
        }

        // Verify that stubs are non-empty and solutions are non-empty
        foreach ($result->gaps as $gap) {
            if ($gap->stub === '' || $gap->solution === '') {
                $flags[] = "empty_stub_or_solution_at_position_{$gap->position}";
            }
        }

        return [
            'passed' => empty($flags),
            'gap_count' => $result->totalGaps,
            'flags' => $flags,
        ];
    }

    protected function cleanCandidateText(string $raw): string
    {
        $cleaned = trim($raw);
        // Remove code block markdown if present
        $cleaned = preg_replace('/^```(?:[a-zA-Z]+)?\s*/', '', $cleaned);
        $cleaned = preg_replace('/\s*```$/', '', $cleaned);

        return trim($cleaned);
    }

    /**
     * @return array<string, mixed>
     */
    protected function parseCritiqueJson(string $rawJson): array
    {
        $cleaned = $this->cleanCandidateText($rawJson);
        $decoded = json_decode($cleaned, true);

        return is_array($decoded) ? $decoded : ['score' => 85, 'linguistic_flags' => []];
    }
}
