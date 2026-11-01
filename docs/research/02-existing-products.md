# Phase 2A — Existing Products

## Findings

### F-01 onSET — the institutional C-Test benchmark
The onSET (Online-Spracheinstufungstest) is a standardised placement test in C-Test format, used by German universities and DAAD for language assessment. It uses 8 texts × 20 gaps (160 gaps total), 5 minutes per text, 40 minutes maximum. First sentence intact; every second word truncated from the second sentence onward. Results map to CEFR A2–C1. No teaching, no feedback, no explanations — pure assessment. [VERIFIED — onset.de homepage and search results from onset.de confirm format, timing, and CEFR mapping]

**Relevance to our project:** onSET validates that the C-Test format is the accepted institutional standard (§6 alignment). Its "no going back" rule and strict per-text timer are the real-exam UX our Exam tier must simulate. However, onSET has zero pedagogy — no strategy instruction, no error feedback, no level-appropriate content — which is exactly the gap our project fills (§3.4, §4.1). **Pattern to adapt:** the per-text timer with visible countdown and no backward navigation for stage tests and milestone exams. **Pattern to avoid:** its complete absence of feedback.

Source: https://www.onset.de/ (opened; returned HTML), search results confirming structure.

### F-02 C-Tester app — the closest direct competitor
A free iOS/Android app targeting Studienkolleg applicants. Offers pre-made C-Tests and a random-test simulation mode. Users can also input custom texts to generate C-Tests. Clean, distraction-free gap-fill interface. No teaching, no scaffolding, no level progression, no error explanations. [VERIFIED from Apple App Store listing and search results; c-tester.com domain could not be opened — DNS failure]

**Relevance:** This is the only product I found that targets the exact same user (Studienkolleg C-Test preparation). It validates demand. However, it has no curriculum scaffolding (conflicts with §5), no tier system (§7), no ceiling control (§8.3), and no explanations (§12.1). It is a practice-only tool, not a learning system. **Pattern to adapt:** custom text input could be a future feature for self-study. **Pattern to avoid:** throwing learners into ungraded, unexplained C-Tests.

Source: Apple App Store listing via search; https://www.c-tester.com/ — could not open (DNS failure).

### F-03 Clozemaster — cloze + SRS at scale
A gamified cloze-deletion platform covering 50+ languages. Sentences are drawn from frequency-ranked word lists (top 100 to 10,000). Two answer modes: multiple-choice (recognition) or typed input (production). Built-in spaced repetition schedules reviews at increasing intervals. AI-powered grammar breakdowns on demand. Cloze-Listening mode plays audio before showing text. [VERIFIED from clozemaster.com (opened; mostly JS) and detailed search results from clozemaster.com blog pages]

**Relevance:** Clozemaster's cloze deletion tests one missing word in a full sentence — fundamentally different from the C-Test format, which mutilates every second word across a whole text (§6). However, several patterns are relevant: (a) frequency-based ordering aligns with our cumulative ceiling concept (§8.3); (b) typed input forcing exact production matches our binary scoring (§6.1); (c) SRS scheduling is a research-supported approach for retention (relevant to D-19, Phase 2B). **Pattern to adapt:** spaced repetition for wildcard retests (§10) and error-driven micro C-Test selection (§9). **Pattern to avoid:** decontextualised single-sentence cloze — our method is whole-text C-Tests where inter-sentence context matters.

Source: https://www.clozemaster.com/ (opened), search results.

### F-04 Duolingo — adaptive scaffolding and half-life regression
Duolingo uses real-time adaptive difficulty within lessons (adjusting question complexity based on performance), scaffolding (embedding new grammar in 80–90% familiar sentences), a Half-Life Regression model predicting per-item forgetting probability, and CEFR-mapped progression. [VENDOR CLAIM — from duolingo.com blog and search results; the Half-Life Regression model is described in Duolingo's own engineering blog. Adaptive scaffolding claims are from duolingo.com.]

**Relevance:** Duolingo's scaffolding principle (new concept embedded in mostly familiar material) closely parallels our cumulative ceiling (§8.3) and the "teach first, test later" rule (§4.1). Its predictive forgetting model is sophisticated but proprietary and requires massive user data — not available to us at launch. **Pattern to adapt:** the principle of scaffolding new grammar within known vocabulary; the principle that adaptive review scheduling can be driven by per-item difficulty estimates (consider for review rotation, Q-04). **Pattern to avoid:** gamification mechanics (XP, streaks, leagues) as proxies for learning — this conflicts with D-19. Duolingo's exercise types (drag-and-drop, translation) do not match the C-Test format and should not be imported.

Source: duolingo.com blog (tag page opened), search results.

### F-05 Anki — the open SRS reference
An open-source flashcard application using the SM-2 (now FSRS) spaced repetition algorithm. Supports native cloze deletion cards with `{{c1::...}}` syntax. Multiple deletions per card, custom hints, multimedia. The user rates recall difficulty (Again/Hard/Good/Easy), and the algorithm adjusts review intervals. Highly customisable but requires manual deck creation. [VERIFIED from apps.ankiweb.net (opened) and search results]

**Relevance:** Anki is the gold standard for user-controlled spaced repetition but has no curriculum, no scaffolding, no assessment, and high setup friction. Its cloze card type is mechanically different from C-Tests (§6). However, its FSRS algorithm is open-source and could inform our review scheduling (Q-04) and wildcard retest timing (§10). **Pattern to adapt:** the FSRS or a simpler leitner-style scheduling algorithm for error-driven micro C-Test selection, potentially for wildcard retests. **Pattern to avoid:** requiring learners to self-rate recall difficulty — our scoring is binary and deterministic (§6.1), so scheduling should use performance data directly.

Source: https://apps.ankiweb.net/ (opened), search results.

### F-06 Readlang — contextual reading with click-to-translate
A web reader that lets learners read any web content with instant click-to-translate. Unknown words are saved automatically and converted into SRS flashcards. AI-powered context explanations. ePub support. [VERIFIED from readlang.com (opened) and detailed search results]

**Relevance:** Readlang's model — reading authentic text with a vocabulary safety net — maps well to our wildcard concept (§10). The click-to-translate + automatic word list is analogous to our wildcard gloss (§10, item 4) and the self-study personal word list (§10, item 6). **Pattern to adapt:** the personal word list from wildcard encounters, with SRS review of those words. This directly supports the adopted wildcard retest mechanism. **Pattern to avoid:** Readlang has no controlled difficulty, no curriculum, and no assessment — its "read anything" philosophy conflicts with our ceiling principle (§8.3) for non-wildcard content.

Source: https://www.readlang.com/ (opened), search results.

### F-07 LingQ — comprehensible input with vocabulary tracking
A platform built on Krashen's comprehensible input hypothesis. Colour-codes words by familiarity (blue = unknown, yellow = learning, white = known). Users read/listen to authentic content and track "known words" count. Built-in SRS review modes including cloze deletions. Import feature turns any web content into lessons. [VERIFIED from lingq.com (opened) and search results]

**Relevance:** LingQ's word-familiarity tracking is a design pattern worth considering for our cumulative vocabulary. Its colour-coding makes learning progress visible per-word, not per-exercise. However, LingQ is entirely input-driven with no structured progression, no assessment, and no ceiling — the antithesis of our stage-gated, exam-oriented design. **Pattern to consider (later):** a vocabulary-status dashboard showing which words from the ceiling list the learner has encountered and demonstrated knowledge of. **Pattern to avoid:** replacing structured progression with self-directed input browsing.

Source: https://www.lingq.com/en/ (opened), search results.

### F-08 soruLab — AI-generated cloze with explanations (discovered)
A Turkish-based platform (sorulab.app) that generates CEFR-levelled German cloze exercises using AI. Key differences from standard cloze: it uses "rational deletion" (strategically removes grammar-testing words rather than mechanical every-second-word), provides detailed explanations for each answer, and generates fresh content on every request. Printable PDF with answer keys. [VERIFIED from sorulab.app homepage (opened — Turkish-language landing page) and search results describing German cloze features]

**Relevance:** soruLab's approach of AI-generated, level-filtered exercises with per-gap explanations is the closest model to our proposed content pipeline (§14.2). Its "rational deletion" is not the C-Test format (conflicts with §6), but its explanation quality — English explanations for why a specific grammar rule applies — parallels our §12.1 feedback design. **Pattern to adapt:** the idea of per-gap explanations with grammar-rule pointers, generated after gap positions are determined. **Critical difference:** soruLab appears to have no human review step, no uniqueness checking, and no curriculum ceiling. Our pipeline must include these (§8.4, §8.5).

Source: https://sorulab.app/ (opened — Turkish site), search results.

### F-09 Goethe-Institut online exercises — the institutional reference (discovered)
The Goethe-Institut offers free online exercises mapped to CEFR levels A1–C2, including the "Deutsch für dich" community platform (hundreds of exercises with social features), exam simulation materials for Goethe-Zertifikat A1/A2, vocabulary trainer apps, pronunciation modules, and immersive scenario games. Exercises cover listening, reading, grammar, and vocabulary with multimedia. [VERIFIED from search results describing goethe.de features; the actual pages at goethe.de returned 403 errors when opened directly]

**Relevance:** The Goethe-Institut is the institutional authority for German language certification. Their A1/A2 exercises are level-appropriate and curriculum-aligned — but they do not use the C-Test format. Their exam simulation materials are for Goethe-Zertifikat (not Studienkolleg C-Tests), which is a different exam type. **Pattern to adapt:** their CEFR-mapped exercise categorisation and progressive difficulty within levels. Their vocabulary trainer could inform our cumulative vocabulary tracking. **Pattern to avoid:** their exercise formats (multiple-choice, matching, drag-and-drop) do not simulate C-Test mechanics and should not replace our core format (§4.1: real format from day one).

Source: goethe.de search results (multiple pages); direct access to goethe.de returned 403 — could not open the exercise pages directly.

---

## Decisions

None yet.

---

## Assumptions

- **A-01** [INTERPRETATION] No existing product combines all three elements our project requires: (1) the actual C-Test format with deterministic gap generation, (2) curriculum-controlled scaffolding from A1, and (3) explained feedback per gap. The C-Tester app has (1) but not (2) or (3). soruLab has elements of (3) but not (1). This suggests genuine market differentiation.
- **A-02** [INTERPRETATION] The SRS scheduling model used by Clozemaster, Anki, and Readlang is relevant to our review rotation (Q-04) and wildcard retests (§10), but must be adapted to work with whole-text C-Tests rather than individual flashcards. The scheduling unit in our system is a text or error code, not a single word.

---

## Open questions

- **Q-01** The C-Tester app is the only direct competitor found. Is the owner aware of it, and has its approach been evaluated? Its existence validates demand but its lack of pedagogy may also signal that Studienkolleg applicants are accustomed to unscaffolded practice.
- **Q-02** Several products (Clozemaster, Anki, LingQ) use SRS algorithms to schedule reviews. Our review rotation (Q-04 from Phase 1) currently has no defined algorithm. Should we investigate FSRS or a simpler model in Phase 2B?
- **Q-03** soruLab generates fresh content on demand using AI without apparent human review. Our README explicitly warns against this (§8.6 failure modes, §6 line 228). If we adopt a hybrid content model (Q-07 from Phase 1), what minimum validation must AI-generated content pass before it reaches a learner?
- **Q-04** The Goethe-Institut's exercise pages could not be opened (403 errors). Their A1/A2 vocabulary lists (Q-02 from Phase 1) are separately relevant as a ceiling-enforcement resource. Should we attempt to access them through another channel?

---

## Recommendations

### Adopt (first version)
- **R-01** Per-text countdown timer with no backward navigation for stage tests and milestone exams, modelled on onSET's exam UX. This directly supports D-18 (Exam-tier timing from Stage 1) and the exam simulation goal (§14.1).
- **R-02** Typed input requiring exact production (not multiple-choice) as the primary answer mode, matching Clozemaster's text-input mode and Anki's production-oriented cards. This aligns with binary scoring (§6.1) and the exam's requirement for letter-exact answers.
- **R-03** A personal word list generated from wildcard encounters, inspired by Readlang's click-to-save vocabulary model. This directly implements the adopted wildcard self-study loop (§10, item 6).
- **R-04** Per-gap explanations with grammar pointers, drawing on soruLab's explanation pattern but constrained to the engine's gap list (§8.1) and subject to quality review.

### Adapt (investigate for first version, implement when validated)
- **R-05** A spaced-repetition-inspired algorithm for review rotation (Q-04) and wildcard retest scheduling (§10). Use error-code frequency as the scheduling signal rather than self-rated difficulty. The FSRS model is open-source and could be simplified. This supports D-19 (evidence-based learning) and should be grounded in Phase 2B research.
- **R-06** Duolingo's scaffolding principle (new content embedded in 80–90% familiar material) as a validation heuristic for authored texts: check that the proportion of new-to-known vocabulary in each text does not exceed a threshold. This operationalises the ceiling (§8.3).

### Avoid
- **R-07** Gamification mechanics (XP, streaks, leagues, badges) as engagement drivers. No examined product demonstrates that these produce measurable learning gains as opposed to session frequency. Conflicts with D-19.
- **R-08** Multiple-choice answer modes for core C-Test exercises. Every product that offers both modes (Clozemaster, Quizlet) treats multiple-choice as the easier, less effective mode. Our format requires typed production (§6.1). Multiple-choice could be considered only for mini-lesson activities, not for scored C-Tests.
- **R-09** Unvalidated AI-generated content delivered directly to learners without deterministic gap-engine processing and human review. soruLab's model is convenient but incompatible with our uniqueness rule (§8.4), ceiling enforcement (§8.3), and the confirmed lesson about LM errors (§6 line 228).
