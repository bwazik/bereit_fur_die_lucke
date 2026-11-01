<?php

namespace App\Services\CTest;

class CTestResult
{
    /**
     * @param  array<int, GapDto>  $gaps
     */
    public function __construct(
        public string $solvedText,
        public string $intactSentence,
        public string $bracketedText,
        public array $gaps,
        public int $totalWords,
        public int $totalGaps,
    ) {}

    /**
     * Return formatted gapped text with underscores for display
     */
    public function formatDisplay(bool $showUnderscoresWithCount = true): string
    {
        $display = $this->intactSentence;

        // Replace bracketed tokens with blanks
        return preg_replace_callback('/\[([^\]]+)\]/', function ($matches) use ($showUnderscoresWithCount) {
            $sol = $matches[1];
            if ($showUnderscoresWithCount) {
                return str_repeat('_', mb_strlen($sol, 'UTF-8'));
            }

            return '___';
        }, $this->bracketedText) ?? $this->bracketedText;
    }
}
