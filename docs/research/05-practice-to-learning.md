# Phase 2D — From Practice to Learning

## Findings

### P-01 Recording mistakes at an appropriate level of detail

**What the gap engine already knows.** Because the C-Test deletion algorithm is deterministic (§6, §8.1), the system knows *before the learner types anything* exactly which word is gapped, what the correct completion is, where the gap falls in the sentence, and what grammatical role the word plays. This metadata can be attached to every gap at authoring time, not inferred after the fact. The error record for each gap can therefore include: gap ID, correct completion, learner's answer, binary score, the word's grammatical category (article, preposition, verb ending, compound second component, etc.), the grammar topic it belongs to, and the stage/text it appeared in.

**What can be implemented with explicit rules.** Gap-level recording is straightforward: store the learner's typed answer and the binary result for every gap in every exercise. Assigning each gap a grammatical category (from a fixed taxonomy) is an authoring-time task — the content pipeline (D-22) should require it. A practical taxonomy for German C-Tests, grounded in diagnostic research on C-Test error analysis, would distinguish: (1) function words — articles, prepositions, pronouns, conjunctions, auxiliary/modal verbs; (2) inflectional morphology — verb endings, adjective endings, noun plurals, case markers; (3) derivational morphology — suffixes (-ung, -keit, -bar), compound second components; (4) lexical items — content words requiring vocabulary knowledge; (5) spelling — correct identification of the word but orthographic error in completion. [Source: C-Test error taxonomy from aclanthology.org and uni-muenster.de research on German C-Test diagnostics]

**What might benefit from AI (later).** Distinguishing whether a wrong answer reflects a spelling error vs. a morphological error vs. a vocabulary gap requires comparing the learner's answer to the correct answer. Simple cases (one letter wrong = likely spelling; completely different word = likely vocabulary) can be handled by edit-distance rules. Ambiguous cases (e.g., writing "dem" instead of "den" — is it a case error or a typo?) may benefit from AI classification, but only with a labelled training set from real learner data, which does not yet exist.

### P-02 Distinguishing recurring difficulties from isolated errors

**What research supports.** SLA error analysis (Corder 1967; subsequent corpus-based methodology) distinguishes *systematic errors* (reflecting flawed interlanguage rules) from *slips* (random performance mistakes). The key criteria are: (a) frequency — the same error type must recur across multiple contexts; (b) environment patterning — the error must appear in similar linguistic environments; (c) resistance to self-correction — the learner cannot fix it when prompted. Corpus-based studies typically require a target structure to be attempted at least 10–20 times before classifying error rates as meaningful. [Source: Corder's Error Analysis framework; corpus methodology from scielo.org.co]

**Design implication.** A single wrong answer on a single gap tells us almost nothing about the learner's underlying competence. The system should *not* trigger the D-21 error-driven cycle after one mistake. Instead, it should accumulate evidence across multiple gaps of the same grammatical category (from P-01's taxonomy) before flagging a potential weakness.

**What can be implemented with explicit rules.** A minimum-evidence threshold: flag a category as a potential weakness only when the learner has attempted ≥ N gaps in that category *and* the error rate exceeds a threshold (e.g., ≥5 attempts, >60% error rate). Both parameters (N and the threshold) are configurable and should be treated as design hypotheses to be tuned with real data. Below the minimum, the system withholds judgement — it says "not enough evidence" rather than "no problem."

**What needs statistical analysis.** Setting the right threshold values requires observing real learner data. Too low a threshold produces false positives (diagnosing weaknesses that are actually slips); too high a threshold delays useful intervention. The initial values should be conservative (high N, high error rate) to avoid misleading impressions of proficiency (point 10).

### P-03 Identifying weaknesses by type

**Grounded in research.** German C-Test diagnostic research identifies that gaps on function words test grammatical competency (case, gender, agreement), while gaps on content words and compounds test lexical depth and morphological awareness. The README's own categories (§3.5: "small words," §8.2 error codes for micro C-Tests) align with this research. The five categories from P-01 map to the learner's difficulties:

| Category | What it reveals | Reliability of diagnosis |
|----------|----------------|------------------------|
| Function words (articles, prepositions) | Case/gender system, syntactic processing | High — these gaps have constrained correct answers |
| Inflectional morphology (verb/adjective endings) | Grammar rule application | High — limited correct forms exist |
| Derivational morphology (compounds, suffixes) | Word-formation knowledge | Medium — may conflate vocabulary gaps with morphological gaps |
| Lexical items (content words) | Vocabulary breadth | Medium — failure may reflect ceiling violation if text is poorly authored |
| Spelling | Orthographic accuracy vs. phonological interference | Low in isolation — must be distinguished from morphological errors |

**What can be implemented with explicit rules.** If each gap is pre-tagged with its category (P-01), the system aggregates error rates per category per stage. A simple rule engine surfaces the categories that exceed the P-02 threshold.

**What might benefit from AI (later).** Analysing *why* a specific learner made a specific error (e.g., L1 transfer from Arabic, overgeneralisation of a German rule) requires per-answer linguistic analysis that goes beyond comparing strings. This is a research-grade problem, not a first-version feature.

### P-04 Selecting suitable next exercises

**Research basis.** Bayesian Knowledge Tracing (BKT) — the standard in Intelligent Tutoring Systems — models per-skill mastery as a probability, updated after each response. It uses four parameters: prior knowledge, learning rate, slip rate, and guess rate. When mastery probability exceeds a threshold (typically 0.95), the system advances to new material; below threshold, it selects more exercises targeting the weak skill. BKT is interpretable, well-studied, and does not require large datasets to initialise (unlike deep learning approaches). [Source: BKT framework from Wikipedia, Carnegie Learning's MATHia platform, educational data mining literature]

**Fit with our project.** BKT maps naturally to our error categories (P-01): each category is a "skill," and each gap attempt is an observation. However, our C-Tests are multi-skill tasks — a single text contains gaps across multiple categories. Standard BKT assumes one skill per exercise. We would need to run BKT updates per-category within each text, which is feasible but non-standard.

**What can be implemented with explicit rules (first version).** A simpler alternative to BKT: after the P-02 threshold is met, select the next exercise from the pool of texts that contain a high proportion of gaps in the weak category. This is a rule-based filter on the existing text metadata, not a probabilistic model. The spiral review (§9) provides the structural framework — the error-driven exercise (D-21 step 2) is inserted *within* the spiral, not instead of it.

**What needs statistical analysis (later).** BKT parameter estimation (especially slip and guess rates for C-Test gaps) requires real learner data. A first version should use rule-based selection and collect the data needed to calibrate BKT later.

### P-05 Scheduling review without undermining spiral review

**The constraint.** README §9 specifies: each stage includes 2 full review C-Tests (drawn from earlier stages) and 2 micro C-Tests (targeting specific error codes). The spiral review is structurally fixed — it is part of the stage, not a free-floating algorithm. D-21 (error-driven learning) must integrate with this structure, not replace it.

**Design proposal.** The spiral review's 2 micro C-Tests per stage are the natural insertion point for D-21 step 2 (targeted exercise). The micro C-Test is already defined as "3–4 sentences, 6–8 gaps, one error code as focus" (§8.2) — this matches D-21's requirement for a targeted exercise addressing a specific weakness. The 2 full review C-Tests provide spaced re-exposure to earlier material, which supports retention.

**What can be implemented with explicit rules.** When selecting the error code for the micro C-Tests, prioritise the categories flagged by P-02's threshold. If no category exceeds the threshold, fall back to the spiral review's default ordering (oldest-first or round-robin across past stages — Q-04). The D-21 transfer test (step 3) maps to the next stage's spiral review: when the learner encounters the same grammar category in a future text, their performance on it serves as the transfer measurement.

**Risk.** If the D-21 cycle always overrides the spiral review's topic selection, it could create a narrow focus on one weak area at the expense of broad review. Safeguard: limit D-21 insertions to at most 1 of the 2 micro C-Tests per stage; the other always follows the spiral's default logic.

### P-06 Helping learners see improvement

**Research basis.** Progress visualisation supports competence (SDT) but risks superficial tracking (see Phase 2C I-11). Measuring improvement in language learning requires comparing performance on the *same skill* at different time points — not just raw scores, which are confounded by text difficulty.

**What can be implemented with explicit rules.** Per-category accuracy across stages: "Your accuracy on dative prepositions was 40% in Stage 3 and 65% in Stage 5." This is a direct comparison within a fixed taxonomy, not a complex statistical model. It is honest (it shows actual numbers, not inflated metrics) and supports D-19.

**Design hypothesis (untested).** Whether learners at A1–A2 find per-category accuracy data motivating or overwhelming is an open question (relates to Q-25 from Phase 2B). A simple "improving / stable / needs work" label per category may be more useful than exact percentages for beginners.

### P-07 Adapting assistance and difficulty

**What our existing design provides.** The tier system (§7: Guided → Independent → Exam) is the primary adaptation mechanism. The cumulative ceiling (§8.3) controls vocabulary difficulty. Timer presence/absence varies by tier. These are structural adaptations, not per-learner algorithmic adaptations.

**What could be added (later).** If the P-02 threshold reveals a systemic weakness, the system could offer additional Guided-tier practice on the weak category before allowing the learner to attempt Independent-tier exercises on that topic. This is a rule-based gate, not a machine learning model.

**What should be avoided.** Per-learner difficulty adjustment of the C-Test format itself (e.g., deleting every third word instead of every second word for weaker learners) would compromise exam fidelity (the exam uses every-second-word deletion). Difficulty adaptation should happen through text selection and tier routing, never through format modification.

### P-08 Measuring progress beyond raw scores

**Research basis.** Competence vs. performance distinction (Chomsky; communicative language teaching). A score on a single C-Test measures performance at one moment — it does not measure competence. Portfolio assessment research advocates longitudinal, multi-dimensional evidence. [Source: language assessment literature from tesol.org, ualberta.ca]

**What can be implemented with explicit rules.** Track accuracy per category over time (P-06). Track whether the learner passes stage tests on the first attempt vs. after retries. Track whether D-21 transfer tests (step 3) show improvement in previously weak categories. These are process metrics, not just outcome metrics.

**What should be avoided (D-19).** Do not present a "proficiency level" label (e.g., "You are now A2!") based solely on C-Test scores. A C-Test measures global proficiency only at scale (160 gaps across 8 texts — see onSET). Our Stage 1 exercises have 10–12 gaps per text. A single text's score is not a proficiency measurement — presenting it as one would give a misleading impression.

### P-09 Preparing learners for timed, unfamiliar texts

**What the tier system already provides.** Exam-tier exercises add time pressure (D-18) and hide letter-count hints (§7). Stage tests are timed. This progressively habituates learners to exam conditions.

**What could be added.** A dedicated "exam simulation" mode (part of D-20) that presents multiple texts sequentially under a cumulative timer, with no backward navigation — replicating the onSET format. This should appear only after the learner has completed several stages, so they have enough practice to manage the cognitive load.

### P-10 Avoiding misleading impressions of proficiency

**The core principle (D-19).** Never present limited evidence as if it were conclusive. Specific safeguards:

1. **Do not label categories as "mastered" below the minimum evidence threshold (P-02).** Show "not enough data" instead.
2. **Do not project CEFR levels from C-Test scores.** Our exercises are ceiling-controlled and curriculum-filtered — they do not sample the full CEFR proficiency range.
3. **Allow learners to dispute a diagnosis.** If the system flags "dative prepositions" as a weakness but the learner believes the errors were slips, they should be able to dismiss the flag (or request re-evaluation after more practice). This supports learner autonomy (SDT) and prevents the system from trapping learners in unnecessary remediation loops based on false positives.
4. **Show confidence indicators.** When displaying per-category accuracy, show the sample size: "Dative prepositions: 3/8 correct (8 attempts)" is more honest than "37.5% accuracy."

---

## Decisions

None proposed.

---

## Assumptions

- **A-27** [DESIGN HYPOTHESIS] A five-category error taxonomy (function words, inflectional morphology, derivational morphology, lexical items, spelling) is sufficient for diagnostic purposes at A1–B1. This taxonomy is grounded in C-Test diagnostic research but has not been validated for our specific curriculum.
- **A-28** [DESIGN HYPOTHESIS] A minimum-evidence threshold of ≥5 attempts at >60% error rate is a reasonable starting point for flagging potential weaknesses. These values are informed by corpus methodology norms but need tuning with real learner data.
- **A-29** [DESIGN HYPOTHESIS] Rule-based exercise selection (filter texts by weak-category gap proportion) is sufficient for the first version. BKT or more sophisticated models should be deferred until real learner data is available for calibration.

---

## Open questions

- **Q-29** How should the error taxonomy categories be assigned to gaps at authoring time? Options: (a) manually by the content author as part of the RULES CARD protocol; (b) derived programmatically from the word's part-of-speech and position; (c) a combination. Option (a) is most reliable but adds authoring burden.
- **Q-30** What happens when a learner disputes a weakness diagnosis? Options: (a) the flag is dismissed and the D-21 cycle stops for that category; (b) the flag is dismissed but the system silently continues tracking; (c) the learner is offered a "proof test" — a short exercise targeting that category — and the flag is updated based on performance. Option (c) is most aligned with D-21 but adds complexity.
- **Q-31** How should the D-21 transfer test (step 3) be distinguished from a normal spiral review encounter? If the learner encounters the same grammar category in a regular review text, should that count as transfer evidence? If yes, no special content is needed. If no, a separate "transfer test" text must be selected, adding to the content pipeline burden.
- **Q-32** Can the system distinguish "I didn't know the word" from "I knew the word but misspelled it" without asking the learner? Edit-distance heuristics (1–2 character difference = likely spelling) are a starting point, but false positives exist (e.g., "den" vs. "dem" is 1 character but a case error, not a typo).

---

## Recommendations

### Capability classification

| Capability | Mechanism | Version |
|-----------|-----------|---------|
| Record per-gap results with binary score | Explicit rules | First |
| Tag each gap with error category at authoring time | Explicit rules (authoring protocol) | First |
| Accumulate per-category error rates | Explicit rules (counting) | First |
| Flag weaknesses only above minimum-evidence threshold | Explicit rules (configurable threshold) | First |
| Select next exercise by filtering on weak-category gap density | Explicit rules (text metadata filter) | First |
| Distinguish spelling from morphological errors | Edit-distance heuristic (explicit rules) | First (basic), later (refined) |
| Show per-category accuracy with sample size | Explicit rules (display) | First |
| Estimate per-category mastery probability (BKT) | Statistical analysis | Later |
| Analyse *why* a specific error was made (L1 transfer, overgeneralisation) | AI (requires labelled learner data) | Much later |
| Assign CEFR proficiency label from C-Test scores | Not recommended | — |

### Key recommendations

- **R-26** [FIRST VERSION] Require every gap in every authored C-Test to carry a category tag from the five-category taxonomy (P-01). This is an authoring-protocol addition to the RULES CARD (§8), not a runtime feature.
- **R-27** [FIRST VERSION] Implement the minimum-evidence threshold (P-02) before triggering D-21. Start conservative (≥5 attempts, >60% error rate) and plan to adjust based on observed learner data. Below threshold, show "not enough data" — never "no problem."
- **R-28** [FIRST VERSION] Insert D-21 targeted exercises as micro C-Tests within the spiral review structure (P-05). Limit to 1 of 2 micro C-Tests per stage to avoid narrowing review scope.
- **R-29** [FIRST VERSION] Show per-category accuracy with sample sizes, not isolated percentages. Never label a category as "mastered" or project a CEFR level from our limited data (P-10).
- **R-30** [FIRST VERSION] Allow learners to dismiss a weakness flag. The simplest mechanism: a "dismiss" action that clears the flag and resets the evidence counter for that category. The system resumes tracking silently.
- **R-31** [LATER] Calibrate BKT parameters using accumulated learner data. This requires collecting per-gap response data from real users across multiple stages before the model can be fit.
- **R-32** [LATER] Investigate AI-assisted error classification for ambiguous cases (P-01 last paragraph) only after a labelled training set exists from real learner responses.
