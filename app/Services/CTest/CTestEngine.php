<?php

namespace App\Services\CTest;

class CTestEngine
{
    /**
     * Common German abbreviations that must be protected from deletion.
     *
     * @var array<int, string>
     */
    protected array $protectedAbbreviations = [
        'z.B.',
        'd.h.',
        'bzw.',
        'ca.',
        'u.a.',
        'etc.',
        'usw.',
        'Dr.',
        'Prof.',
        'Nr.',
        'bspw.',
    ];

    /**
     * Generate a C-Test exercise from solved German text following authentic §6.1 deletion rules.
     *
     * @param  string  $solvedText  The original, fully-solved text.
     * @param  int  $targetGaps  The target number of gaps to generate (default 20).
     * @param  array<string, mixed>  $options  Optional settings (protected_words, compound_map, etc.)
     */
    public function generate(string $solvedText, int $targetGaps = 20, array $options = []): CTestResult
    {
        $solvedText = trim($solvedText);

        if ($solvedText === '') {
            return new CTestResult('', '', '', [], 0, 0);
        }

        // 1. Split text into first intact sentence and the remainder (§6.1 step 1)
        [$intactSentence, $remainderText] = $this->extractFirstSentence($solvedText);

        if ($remainderText === '') {
            return new CTestResult($solvedText, $intactSentence, $intactSentence, [], $this->countWords($solvedText), 0);
        }

        // 2. Tokenize the remainder into words and non-word separators (whitespace, punctuation)
        $tokens = $this->tokenize($remainderText);

        $protectedWords = array_map(
            fn (string $w) => mb_strtolower($w, 'UTF-8'),
            $options['protected_words'] ?? []
        );

        $compoundMap = $options['compound_map'] ?? []; // ['Haustür' => ['Haus', 'tür']]

        $gaps = [];
        $bracketedTokens = [];
        $wordCounter = 0;
        $totalWordsInRemainder = 0;

        foreach ($tokens as $token) {
            if (! $token['is_word']) {
                $bracketedTokens[] = $token['text'];

                continue;
            }

            $wordCounter++;
            $totalWordsInRemainder++;
            $rawWord = $token['text'];

            // Protected element checks (§6.1 step 3)
            $isProtected = $this->isProtectedElement($rawWord, $protectedWords);

            // Alternating deletion: every even-numbered word (word 2, 4, 6...) (§6.1 step 2)
            $isCandidatePosition = ($wordCounter % 2 === 0);

            if ($isCandidatePosition && ! $isProtected && count($gaps) < $targetGaps) {
                // Check if compound word rule applies (§6.1 step 5)
                $gapDto = $this->createGap($rawWord, count($gaps) + 1, $compoundMap);

                if ($gapDto !== null && $gapDto->solution !== '') {
                    $gaps[] = $gapDto;
                    $bracketedTokens[] = $gapDto->stub.'['.$gapDto->solution.']';

                    continue;
                }
            }

            $bracketedTokens[] = $rawWord;
        }

        $intactWordCount = $this->countWords($intactSentence);
        $totalWords = $intactWordCount + $totalWordsInRemainder;
        $bracketedText = $intactSentence.' '.implode('', $bracketedTokens);

        return new CTestResult(
            solvedText: $solvedText,
            intactSentence: $intactSentence,
            bracketedText: $bracketedText,
            gaps: $gaps,
            totalWords: $totalWords,
            totalGaps: count($gaps),
        );
    }

    /**
     * Truncate a word following §6.1 deletion rules:
     * - Word of length L: remove floor(L / 2) letters from the end.
     * - For compounds: truncate only the final constituent.
     *
     * @param  array<string, array<int, string>>  $compoundMap
     */
    public function createGap(string $word, int $position, array $compoundMap = []): ?GapDto
    {
        $cleanWord = $word;
        $len = mb_strlen($cleanWord, 'UTF-8');

        // Cannot gap 1-letter words (floor(1/2) = 0)
        if ($len < 2) {
            return null;
        }

        // Check explicit compound map
        if (isset($compoundMap[$cleanWord])) {
            $constituents = $compoundMap[$cleanWord];
            $finalConstituent = end($constituents);
            $priorConstituents = array_slice($constituents, 0, -1);
            $prefix = implode('', $priorConstituents);

            $cLen = mb_strlen($finalConstituent, 'UTF-8');
            $delCount = (int) floor($cLen / 2);
            $keepCount = $cLen - $delCount;

            $cStub = mb_substr($finalConstituent, 0, $keepCount, 'UTF-8');
            $cSol = mb_substr($finalConstituent, $keepCount, $delCount, 'UTF-8');

            return new GapDto(
                position: $position,
                stub: $prefix.$cStub,
                solution: $cSol,
                fullWord: $cleanWord,
            );
        }

        // Check hyphenated compound (e.g. "Nord-Süd")
        if (str_contains($cleanWord, '-')) {
            $parts = explode('-', $cleanWord);
            $finalPart = end($parts);
            $prefixParts = array_slice($parts, 0, -1);
            $prefix = implode('-', $prefixParts).'-';

            $cLen = mb_strlen($finalPart, 'UTF-8');
            $delCount = (int) floor($cLen / 2);
            $keepCount = $cLen - $delCount;

            $cStub = mb_substr($finalPart, 0, $keepCount, 'UTF-8');
            $cSol = mb_substr($finalPart, $keepCount, $delCount, 'UTF-8');

            return new GapDto(
                position: $position,
                stub: $prefix.$cStub,
                solution: $cSol,
                fullWord: $cleanWord,
            );
        }

        // Standard single word truncation: floor(L / 2)
        $delCount = (int) floor($len / 2);
        $keepCount = $len - $delCount;

        $stub = mb_substr($cleanWord, 0, $keepCount, 'UTF-8');
        $solution = mb_substr($cleanWord, $keepCount, $delCount, 'UTF-8');

        return new GapDto(
            position: $position,
            stub: $stub,
            solution: $solution,
            fullWord: $cleanWord,
        );
    }

    /**
     * Extract the first sentence including its terminating punctuation.
     *
     * @return array{0: string, 1: string} [intactSentence, remainder]
     */
    protected function extractFirstSentence(string $text): array
    {
        // Match first sentence ending with '.', '!', or '?' followed by whitespace or end of string
        if (preg_match('/^(.+?[.!?])(?:\s+|$)(.*)$/us', $text, $matches)) {
            return [trim($matches[1]), trim($matches[2])];
        }

        // Fallback: If no clear punctuation, return whole text as intact sentence
        return [$text, ''];
    }

    /**
     * Tokenize text into words and non-word separators.
     *
     * @return array<int, array{text: string, is_word: bool}>
     */
    protected function tokenize(string $text): array
    {
        $tokens = [];
        // Match sequences of Unicode letters, digits, and hyphens as word tokens, and everything else as separators
        $pattern = '/([\p{L}\p{N}\-]+)|([^\p{L}\p{N}\-]+)/u';

        if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                if (! empty($match[1])) {
                    // It's a word token (check if it's not just a standalone hyphen)
                    if ($match[1] === '-') {
                        $tokens[] = ['text' => '-', 'is_word' => false];
                    } else {
                        $tokens[] = ['text' => $match[1], 'is_word' => true];
                    }
                } elseif (isset($match[2]) && $match[2] !== '') {
                    $tokens[] = ['text' => $match[2], 'is_word' => false];
                }
            }
        }

        return $tokens;
    }

    /**
     * Check if a token is protected (digits, symbols, abbreviations, protected proper names).
     *
     * @param  array<int, string>  $protectedWords
     */
    protected function isProtectedElement(string $word, array $protectedWords): bool
    {
        // Digits or numerical values
        if (preg_match('/^\d+$/', $word)) {
            return true;
        }

        // Abbreviations
        if (in_array($word, $this->protectedAbbreviations, true)) {
            return true;
        }

        // Custom protected words
        if (in_array(mb_strtolower($word, 'UTF-8'), $protectedWords, true)) {
            return true;
        }

        return false;
    }

    /**
     * Count words in German text.
     */
    protected function countWords(string $text): int
    {
        $words = preg_split('/[^\p{L}\p{N}\-]+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

        return is_array($words) ? count($words) : 0;
    }
}
