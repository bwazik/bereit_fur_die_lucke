<?php

use App\Services\CTest\CTestEngine;
use App\Services\CTest\DeterministicScoringEngine;

test('CTestEngine preserves sentence 1 and deletes every second word in subsequent text', function () {
    $engine = new CTestEngine;

    // Sentence 1: "Heute ist ein schöner Tag in Berlin." (intact)
    // Sentence 2: "Wir gehen gerne spazieren und trinken Kaffee."
    // Words in sentence 2:
    // 1: Wir (intact)
    // 2: gehen (gapped: L=5 -> floor(5/2)=2 -> geh[en])
    // 3: gerne (intact)
    // 4: spazieren (gapped: L=9 -> floor(9/2)=4 -> spazi[eren])
    // 5: und (intact)
    // 6: trinken (gapped: L=7 -> floor(7/2)=3 -> trin[ken])
    // 7: Kaffee (intact)
    $text = 'Heute ist ein schöner Tag in Berlin. Wir gehen gerne spazieren und trinken Kaffee.';

    $result = $engine->generate($text, targetGaps: 10);

    expect($result->intactSentence)->toBe('Heute ist ein schöner Tag in Berlin.')
        ->and($result->totalGaps)->toBe(3);

    // Gap 1: gehen
    expect($result->gaps[0]->stub)->toBe('geh')
        ->and($result->gaps[0]->solution)->toBe('en')
        ->and($result->gaps[0]->fullWord)->toBe('gehen');

    // Gap 2: spazieren
    expect($result->gaps[1]->stub)->toBe('spazi')
        ->and($result->gaps[1]->solution)->toBe('eren')
        ->and($result->gaps[1]->fullWord)->toBe('spazieren');

    // Gap 3: trinken
    expect($result->gaps[2]->stub)->toBe('trin')
        ->and($result->gaps[2]->solution)->toBe('ken')
        ->and($result->gaps[2]->fullWord)->toBe('trinken');
});

test('CTestEngine respects truncation formula floor(L / 2) for even and odd words', function () {
    $engine = new CTestEngine;

    // 2 letters: er -> e[r]
    $g2 = $engine->createGap('er', 1);
    expect($g2->stub)->toBe('e')->and($g2->solution)->toBe('r');

    // 3 letters: sie -> si[e]
    $g3 = $engine->createGap('sie', 1);
    expect($g3->stub)->toBe('si')->and($g3->solution)->toBe('e');

    // 4 letters: weil -> we[il]
    $g4 = $engine->createGap('weil', 1);
    expect($g4->stub)->toBe('we')->and($g4->solution)->toBe('il');

    // 5 letters: haben -> hab[en]
    $g5 = $engine->createGap('haben', 1);
    expect($g5->stub)->toBe('hab')->and($g5->solution)->toBe('en');

    // 6 letters: Schule -> Sch[ule]
    $g6 = $engine->createGap('Schule', 1);
    expect($g6->stub)->toBe('Sch')->and($g6->solution)->toBe('ule');

    // 7 letters: Freunde -> Freu[nde]
    $g7 = $engine->createGap('Freunde', 1);
    expect($g7->stub)->toBe('Freu')->and($g7->solution)->toBe('nde');
});

test('CTestEngine handles compound words by truncating only the final constituent', function () {
    $engine = new CTestEngine;

    // Hyphenated compound: Nord-Süd
    // constituent 'Süd' (length 3) -> floor(3/2) = 1 deleted -> Sü[d]
    $hyphenGap = $engine->createGap('Nord-Süd', 1);
    expect($hyphenGap->stub)->toBe('Nord-Sü')
        ->and($hyphenGap->solution)->toBe('d');

    // Explicit compound map: Haustür = Haus + tür
    // 'tür' (length 3) -> floor(3/2) = 1 deleted -> tü[r]
    $compoundGap = $engine->createGap('Haustür', 1, [
        'Haustür' => ['Haus', 'tür'],
    ]);
    expect($compoundGap->stub)->toBe('Haustü')
        ->and($compoundGap->solution)->toBe('r')
        ->and($compoundGap->fullWord)->toBe('Haustür');
});

test('CTestEngine protects numbers and abbreviations without breaking alternation', function () {
    $engine = new CTestEngine;

    // Word 1: Im (odd, intact)
    // Word 2: Jahr (even, gapped -> Ja[hr])
    // Word 3: 2024 (odd, protected number, intact)
    // Word 4: lebte (even, gapped -> leb[te])
    // Word 5: er (odd, intact)
    // Word 6: dort (even, gapped -> do[rt])
    $text = 'Das ist der erste Satz. Im Jahr 2024 lebte er dort.';
    $result = $engine->generate($text);

    expect($result->gaps)->toHaveCount(3)
        ->and($result->gaps[0]->fullWord)->toBe('Jahr')
        ->and($result->gaps[1]->fullWord)->toBe('lebte')
        ->and($result->gaps[2]->fullWord)->toBe('dort');

    // Case 2: Protected element placed at an EVEN position
    // Word 1: In (odd, intact)
    // Word 2: 2024 (even, protected number, must NOT be gapped!)
    // Word 3: lebte (odd, intact)
    // Word 4: er (even, gapped -> e[r])
    $textEvenProtected = 'Das ist der erste Satz. In 2024 lebte er glücklich.';
    $resultEven = $engine->generate($textEvenProtected);

    expect($resultEven->gaps)->toHaveCount(1)
        ->and($resultEven->gaps[0]->fullWord)->toBe('er')
        ->and($resultEven->bracketedText)->toContain('In 2024 lebte e[r] glücklich.');
});

test('DeterministicScoringEngine performs binary case-exact scoring and error classification', function () {
    $scoring = new DeterministicScoringEngine;

    // Exact match
    $exact = $scoring->scoreGap('Schule', 'Schule');
    expect($exact['is_correct'])->toBeTrue()
        ->and($exact['observed_error_type'])->toBeNull();

    // Wrong capitalization
    $wrongCase = $scoring->scoreGap('Schule', 'schule');
    expect($wrongCase['is_correct'])->toBeFalse()
        ->and($wrongCase['observed_error_type'])->toBe('wrong_capitalization');

    // Umlaut transliteration
    $umlaut = $scoring->scoreGap('Tür', 'Tuer');
    expect($umlaut['is_correct'])->toBeFalse()
        ->and($umlaut['observed_error_type'])->toBe('umlaut_transliteration');

    // Blank
    $blank = $scoring->scoreGap('Freund', '');
    expect($blank['is_correct'])->toBeFalse()
        ->and($blank['observed_error_type'])->toBe('blank');
});

test('DeterministicScoringEngine evaluates full attempt and calculates mastery status', function () {
    $scoring = new DeterministicScoringEngine;

    $expectedGaps = [
        ['gap_id' => '1', 'solution' => 'en'],
        ['gap_id' => '2', 'solution' => 'il'],
        ['gap_id' => '3', 'solution' => 'te'],
        ['gap_id' => '4', 'solution' => 'ung'],
        ['gap_id' => '5', 'solution' => 'er'],
    ];

    // 4 out of 5 correct = 80.00% -> passed
    $passInputs = [
        '1' => 'en',
        '2' => 'il',
        '3' => 'te',
        '4' => 'ung',
        '5' => 'wrong',
    ];

    $passEval = $scoring->evaluateAttempt($expectedGaps, $passInputs);
    expect($passEval['correct_count'])->toBe(4)
        ->and($passEval['percentage'])->toBe(80.00)
        ->and($passEval['is_passed'])->toBeTrue();

    // 3 out of 5 correct = 60.00% -> failed
    $failInputs = [
        '1' => 'en',
        '2' => 'il',
        '3' => 'te',
        '4' => 'wrong',
        '5' => 'wrong',
    ];

    $failEval = $scoring->evaluateAttempt($expectedGaps, $failInputs);
    expect($failEval['correct_count'])->toBe(3)
        ->and($failEval['percentage'])->toBe(60.00)
        ->and($failEval['is_passed'])->toBeFalse();
});
