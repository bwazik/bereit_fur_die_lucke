# Phase 2C — Interaction Design

## Findings

### I-01 Text display and gap layout

**Verified patterns.** The onSET C-Test interface presents text inline with gaps as editable fields directly within the flowing text. The intact first sentence is fully visible; truncated words show their preserved first half followed by an inline input field. The learner types directly into each gap. A per-text countdown timer is visible but does not obscure the text. [Source: onSET interface documentation via onset.de search results — confirmed inline typing, 5-min per-text timer, no backward navigation]

Cloze test UX research establishes that inline input fields must follow natural reading order (left-to-right for German), use a minimum width even for short answers, and have clearly visible focus states. Screen readers need `aria-label` or `aria-describedby` to associate each input with its surrounding sentence context. [Source: web accessibility research on cloze input design — webaim.org, W3C WCAG patterns]

**Design implications for our project.** The text should render as continuous prose (not a list of isolated sentences), with each gap embedded inline at the truncation point. The preserved half of the word should be displayed as uneditable text immediately preceding the input field, so the learner sees `Sch____` as "Sch" + input box. For the Guided tier (§7), the input field width should match the missing letter count (revealing length). For Independent and Exam tiers, the input field should use a fixed width regardless of answer length (§7: "hides letter count").

### I-02 Keyboard-first navigation between gaps

**Verified patterns.** Standard HTML `<input>` elements naturally follow DOM order via Tab key. For C-Tests with 10–20 gaps per text, Tab/Shift-Tab navigation between gaps is the expected keyboard pattern. The onSET interface supports this — the learner types, presses Tab to advance, and can Shift-Tab to return. Arrow keys should *not* be hijacked for gap-to-gap navigation because they serve cursor-movement within the typed text. [Source: web accessibility keyboard navigation guidelines — vow.design, W3C keyboard interaction patterns]

**Design implications.** Tab advances to the next gap; Shift-Tab returns to the previous gap; Enter could optionally submit the current text (or advance if on the last gap). Auto-advance after the correct number of characters is typed is tempting but risky: the learner may need to revise mid-word. Avoid auto-advance for the first version. On mobile, the software keyboard's "Next" button should map to Tab behaviour.

### I-03 Special character input (ä, ö, ü, ß)

**Verified patterns.** The onSET test provides an on-screen virtual character bar for inserting ä, ö, ü, ß — and explicitly does *not* accept ae/oe/ue/ss substitutions. This is critical: the exam enforces exact orthography. However, answer normalisation for our platform is still an open question (Q-06). [Source: onSET special character handling via onset.de]

**Design implications.** A persistent special-character toolbar (ä, ö, ü, ß) should be visible near the input area. On mobile, consider surfacing these as quick-tap pills above the keyboard. Autocorrect must be disabled on the input fields to prevent the device from "correcting" valid German. Whether to accept ae/oe/ue as valid alternatives remains Q-06 — the decision affects both UX and scoring fidelity.

### I-04 Feedback timing across tiers

**Research basis (from Phase 2B T-04).** Immediate corrective feedback benefits low-knowledge learners on accuracy tasks. Delayed feedback preserves exam fidelity and forces initial retrieval effort.

| Tier | Feedback timing | Rationale |
|------|----------------|-----------|
| Guided | After full text submission (not gap-by-gap) | Preserves the text-level comprehension task while still providing prompt correction. Gap-by-gap feedback would reduce the C-Test to isolated word-completion, losing the inter-sentence context processing that is the format's core strength. |
| Independent | After full text submission | Same as Guided but without letter-count hints. |
| Exam | After full text submission; no revisiting | Matches onSET rules: submit text, see score, move forward. Timer enforced. |

**Design implication.** After submission, each gap should be marked (correct/incorrect) with the correct answer revealed alongside the learner's answer. Colour alone is insufficient (WCAG): pair with icons (✓/✗) and accessible labels. The per-gap grammar explanation (§8.1 PROPOSAL) appears on demand (tap/click the gap) — not all at once, to avoid cognitive overload (T-07).

**Educational value.** Text-level submission maintains the retrieval-practice integrity of the C-Test (T-01). The learner must commit to all answers before seeing any corrections, preventing gap-to-gap "hint leakage."

**Drawback.** Beginners may find submitting an entire text without any intermediate confirmation anxiety-inducing. A visible "gaps completed: 8/12" counter could provide progress awareness without revealing correctness.

**First version vs. later.** First version: text-level submission for all tiers with post-submission review. Later: investigate whether gap-by-gap feedback in a dedicated "tutorial mode" (separate from scored exercises) could help absolute beginners learn the format.

### I-05 Progressive hints without revealing the answer

**Research basis.** Progressive hinting research (from ITS/CALL literature) establishes a 4–5 level hierarchy: metacognitive prompt → semantic clue → morphological constraint → partial orthographic reveal. Effective systems require the learner to attempt at least once before any hint is available. The "generation effect" (self-generated answers are remembered better) is lost when hints become explicit too early.

**Design proposal for the Guided tier only.** Level 1: a grammar-category prompt ("This word needs a dative ending"). Level 2: the word class and first letter ("It's a preposition starting with 'n'"). Level 3: not implemented — the Guided tier already reveals letter count via blank width. No hints in Independent or Exam tiers (these must simulate unassisted conditions).

**Educational value.** Keeps the learner in their ZPD without collapsing to answer-giving. Supports the scaffolding-to-fading design (T-05).

**Drawback.** Implementing per-gap hint content is an authoring burden comparable to per-gap explanations. Both may need to be part of the content pipeline (D-22).

**First version vs. later.** Later. The Guided tier's letter-count revelation is itself a strong hint. Adding multi-level hints is an authoring and engineering investment that should follow content pipeline design. First version: Guided tier blank width only.

### I-06 Timer design and anxiety management

**Research basis.** Timer anxiety research shows that visible countdown timers spike state anxiety in beginners, consuming working memory and degrading performance. Krashen's Affective Filter hypothesis suggests high anxiety blocks language acquisition. However, D-18 confirms Exam-tier timing from Stage 1 — this is an agreed direction.

**Design proposal.** In practice exercises (Guided and Independent tiers), the timer should be either absent or purely informational ("You've been working for 2:30") — never a countdown. In Exam-tier exercises and stage tests, a visible countdown timer is required to simulate exam conditions. The transition from untimed practice to timed assessment should be clearly signalled: a pre-test screen explaining the format, timer duration, and the no-going-back rule. An optional untimed "practice attempt" before the scored stage test could lower anxiety without undermining D-18.

**Educational value.** Separating untimed learning from timed assessment aligns with the research distinction between practice (where errors are learning events) and assessment (where performance is measured).

**Drawback.** If practice is always untimed, learners may be poorly prepared for exam-speed processing. Consider a "soft timer" in Independent tier: the timer is visible and counts up, but does not cut off the exercise. This exposes learners to time awareness without triggering anxiety.

**First version.** Exam tier: countdown timer, no backward navigation. Guided/Independent: no timer or informational count-up. Stage tests: countdown timer per D-18.

### I-07 Reviewing mistakes and retrying

**Research basis.** The hypercorrection effect (T-04) shows that reviewing and correcting high-confidence errors produces durable learning. Mastery learning (T-10) requires corrective instruction using *different* materials, not identical repetition.

**Design proposal.** After text submission, the review screen shows all gaps with the learner's answer, the correct answer, and an on-demand explanation. The learner should be able to browse all gaps but not re-submit the same text for a new score. Retrying the *exact same text* would measure memory for that specific text, not learning (violates D-19). Instead, the error-driven model (D-21) should generate a targeted follow-up exercise using a different text. A "review past mistakes" section could list all error-coded gaps from recent exercises, with links to the original text context.

**First version.** Post-submission review screen with correct answers and on-demand explanations. Separate retry via D-21 cycle (different text, same error type). No same-text re-scoring.

### I-08 Error pattern highlighting

**Research basis.** Learning analytics research shows that error-pattern dashboards fail when they only display data without actionable recommendations. Effective systems link error clusters to targeted practice. Cognitive overload is a real risk: cluttered visualisations overwhelm language learners.

**Design proposal.** A minimal error summary per stage: "Your most common error types: [dative prepositions — 5 errors], [verb conjugation — 3 errors]." Link each error type to the D-21 targeted exercise flow. Avoid complex heatmaps, network diagrams, or timeline views for the first version — these add extraneous cognitive load without proven benefit for self-directed beginners.

**First version.** Simple error-type frequency list per stage, visible from the stage overview. Later: trend-over-time view, cross-stage comparison.

### I-09 Grammar and vocabulary support

**Design proposal.** Outside of active C-Test exercises, provide access to the grammar lessons and vocabulary glossary for the current stage (sourced from owner-provided *Menschen* materials per D-23). During an exercise, no grammar reference should be available (this would undermine retrieval practice). After submission, the per-gap explanation serves as contextual grammar instruction. A "stage glossary" view lets learners review the cumulative vocabulary ceiling for their current stage before attempting exercises.

**First version.** Stage glossary (vocabulary list) and grammar lesson list, accessible from the stage overview. Per-gap explanations in post-submission review. No in-exercise reference material.

### I-10 Audio and pronunciation

**Research basis.** Audio integration (hearing a word while reading it) strengthens the phonological loop and helps learners connect orthography to pronunciation. However, the C-Test exam is a written test with no audio component. Adding audio to C-Test exercises could introduce a modality that the exam does not test, potentially creating a dependency.

**Design proposal.** Audio is pedagogically justified for the *vocabulary glossary* (I-09) — letting learners hear words they will encounter in texts. Audio is also justified for the *intact first sentence* of a C-Test text — hearing the context sentence could support comprehension without revealing gap answers. Audio for individual gap answers is a later consideration.

**Drawback.** Audio content requires sourcing or generating German speech. TTS quality for German is generally high, but pronunciation of compound words and regional variants may introduce errors.

**First version.** No audio in C-Test exercises. Audio in vocabulary glossary (TTS or recorded) as a later feature. The first version is text-only, matching the exam format.

### I-11 Progress visualisation

**Research basis.** Progress bars support competence (SDT) but risk "rushing the bar" — learners optimise for completion rather than mastery. Mastery-based visualisation (skill levels rather than linear completion) avoids the 100% motivation collapse. Progress tied to qualitative metrics (accuracy, skill mastery) rather than page views reflects actual learning.

**Design proposal.** A stage map showing: completed stages, current stage, locked stages. Within each stage: tier progress (Guided ✓, Independent ✓, Exam ◯), accuracy on recent exercises, and whether the stage test has been passed. No percentage-complete bar for the overall curriculum. Accuracy trends should be visible but honest — showing actual performance, not inflated engagement metrics (D-19).

**First version.** Stage map with tier completion and stage-test pass/fail status. Later: accuracy trend graphs, error-type progress across stages.

### I-12 Mobile and accessibility

**Verified patterns.** Mobile fill-in-the-blank UX requires: auto-scroll on focus (so the keyboard does not obscure the text), minimum 44×44pt touch targets for gap inputs, disabled autocorrect, and a persistent special-character bar. Action buttons ("Submit") belong in the bottom thumb zone. [Source: mobile language app UX research]

**Accessibility requirements.** Each gap input must have an accessible name linking it to its surrounding text context. Colour must never be the sole indicator of correctness (WCAG 1.4.1). Focus states must be highly visible. Timer pausing for screen-reader users should be investigated (WCAG 2.2.1 timing adjustable).

**First version.** Responsive layout that works on mobile browsers. Special-character bar. Disabled autocorrect. Semantic HTML with ARIA labels. WCAG AA compliance as the target. Native app wrappers are a later consideration.

---

## Decisions

None proposed.

---

## Assumptions

- **A-25** [DESIGN HYPOTHESIS] Text-level submission (not gap-by-gap) preserves the C-Test's integrated comprehension task. This is a design choice aligned with research on retrieval practice and cognitive load, but whether beginners find it too frustrating is untested.
- **A-26** [DESIGN HYPOTHESIS] A "soft timer" (visible count-up, no cutoff) in Independent tier will habituate learners to time awareness without triggering the anxiety effects documented in timer research.

---

## Open questions

- **Q-26** Should the Guided-tier blank width exactly match the missing letter count (giving an explicit hint), or should it show a slightly wider field (giving a weaker hint)? The README specifies "exact blanks" for Guided tier (§7), but this is PROPOSAL-status.
- **Q-27** How should the mobile keyboard interaction work when the learner needs to type ä, ö, ü, ß? Options: (a) custom character bar above native keyboard, (b) long-press native keys, (c) both. This interacts with Q-06 (whether ae/oe/ue are accepted).
- **Q-28** Should the post-submission review screen be mandatory (the learner must scroll through all gaps) or optional (the learner can skip to the next exercise)? Mandatory review supports metacognition; optional review respects autonomy.

---

## Recommendations

- **R-18** [FIRST VERSION] Implement text-level submission for all tiers: the learner fills all gaps, submits once, then sees the review screen. This preserves retrieval practice integrity and matches the exam format. Defer gap-by-gap tutorial mode to later.
- **R-19** [FIRST VERSION] Use Tab/Shift-Tab for gap navigation and a persistent ä/ö/ü/ß toolbar. Disable autocorrect on all input fields. These are non-negotiable for usability and exam fidelity.
- **R-20** [FIRST VERSION] Timer: countdown for Exam tier and stage tests; no timer or count-up for Guided and Independent. Pre-test information screen for timed exercises. This balances D-18 (exam timing from Stage 1) with timer anxiety research.
- **R-21** [FIRST VERSION] Post-submission review: show learner's answer vs. correct answer for each gap, with on-demand explanation access. No same-text retry — errors feed the D-21 cycle instead.
- **R-22** [FIRST VERSION] Minimal progress visualisation: stage map with tier completion and test pass/fail. No gamification elements (D-19, R-07). Accuracy displayed honestly.
- **R-23** [LATER] Progressive multi-level hints in Guided tier. Requires content pipeline support (authoring per-gap hints) and evidence that Guided-tier blank-width alone is insufficient scaffolding.
- **R-24** [LATER] Audio for vocabulary glossary (TTS). No audio during C-Test exercises in the first version.
- **R-25** [LATER] Error-type trend visualisation across stages. First version provides per-stage error summary only.
