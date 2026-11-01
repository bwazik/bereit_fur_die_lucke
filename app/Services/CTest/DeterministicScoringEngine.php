<?php

namespace App\Services\CTest;

class DeterministicScoringEngine
{
    public const MASTERY_THRESHOLD_PERCENT = 80.00;

    /**
     * Score a single gap response binarily and case-exactly.
     *
     * @return array{is_correct: bool, observed_error_type: string|null}
     */
    public function scoreGap(string $expectedSolution, ?string $userInput): array
    {
        $input = trim((string) $userInput);
        $expected = trim($expectedSolution);

        // Binary case-exact check (§6.1 step 7)
        if ($input === $expected) {
            return [
                'is_correct' => true,
                'observed_error_type' => null,
            ];
        }

        // Diagnostic error type classification
        $errorType = $this->classifyError($expected, $input);

        return [
            'is_correct' => false,
            'observed_error_type' => $errorType,
        ];
    }

    /**
     * Evaluate a complete attempt given expected gaps and user inputs.
     *
     * @param  array<int, array{gap_id: string, solution: string}>  $expectedGaps
     * @param  array<string, string>  $userInputs  Map of gap_id => user_input
     * @return array{
     *     total_gaps: int,
     *     correct_count: int,
     *     percentage: float,
     *     is_passed: bool,
     *     gap_results: array<int, array{gap_id: string, user_input: string, is_correct: bool, observed_error_type: string|null}>
     * }
     */
    public function evaluateAttempt(array $expectedGaps, array $userInputs): array
    {
        $totalGaps = count($expectedGaps);
        $correctCount = 0;
        $gapResults = [];

        foreach ($expectedGaps as $gap) {
            $gapId = $gap['gap_id'];
            $expected = $gap['solution'];
            $userInput = $userInputs[$gapId] ?? '';

            $eval = $this->scoreGap($expected, $userInput);

            if ($eval['is_correct']) {
                $correctCount++;
            }

            $gapResults[] = [
                'gap_id' => $gapId,
                'user_input' => $userInput,
                'is_correct' => $eval['is_correct'],
                'observed_error_type' => $eval['observed_error_type'],
            ];
        }

        $percentage = $totalGaps > 0 ? round(($correctCount / $totalGaps) * 100, 2) : 0.00;
        $isPassed = $percentage >= self::MASTERY_THRESHOLD_PERCENT;

        return [
            'total_gaps' => $totalGaps,
            'correct_count' => $correctCount,
            'percentage' => $percentage,
            'is_passed' => $isPassed,
            'gap_results' => $gapResults,
        ];
    }

    /**
     * Classify why a response is incorrect for diagnostic tracking.
     */
    protected function classifyError(string $expected, string $input): string
    {
        if ($input === '') {
            return 'blank';
        }

        // Case mismatch only
        if (mb_strtolower($input, 'UTF-8') === mb_strtolower($expected, 'UTF-8')) {
            return 'wrong_capitalization';
        }

        // Umlaut transliteration check (e.g. "ae" instead of "ä")
        $normalizedExpected = str_replace(['ä', 'ö', 'ü', 'ß', 'Ä', 'Ö', 'Ü'], ['ae', 'oe', 'ue', 'ss', 'Ae', 'Oe', 'Ue'], $expected);
        if (mb_strtolower($input, 'UTF-8') === mb_strtolower($normalizedExpected, 'UTF-8')) {
            return 'umlaut_transliteration';
        }

        return 'incorrect_production';
    }
}
