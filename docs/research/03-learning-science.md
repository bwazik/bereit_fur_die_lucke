# Phase 2B — Learning Science

## Findings

### T-01 Retrieval practice and the testing effect

**What research supports.** Karpicke & Roediger (2008, *Science*) showed that repeated *testing* of L2 vocabulary produced dramatically better delayed recall than repeated *studying*, even though studying felt more productive in the moment. Rowland's (2014) meta-analysis of 159 experiments confirmed a medium-to-large effect size for retrieval practice over restudy, especially for delayed tests (days to weeks). The effect is strongest when (a) initial retrieval success is above ~50%, (b) corrective feedback follows each attempt, and (c) the retention interval is long. [Sources: Karpicke & Roediger 2008, *Science*; Rowland 2014, *Educational Psychology Review*; Roediger & Karpicke 2006, *Psychological Science*]

**Fit with our project.** The C-Test format is inherently a retrieval-practice task: the learner must *produce* missing word fragments from memory, not select them from options. Our binary scoring (§6.1) and typed-input requirement enforce genuine production. Every C-Test the learner completes is a retrieval event. This is a strong alignment.

**Risk to exam preparation.** None identified. The real exam uses the same production-based format. Practising retrieval in our format directly rehearses the exam skill.

**Design implication.** Retrieval practice benefits multiply with feedback (see T-04). Our per-gap explanations (§8.1 PROPOSAL) would maximise this benefit. Without feedback, retrieval practice still works but is less effective and can reinforce errors.

### T-02 Spaced repetition and cumulative review

**What research supports.** Nakata & Suzuki (2019, *Studies in Second Language Acquisition*; Suzuki, Nakata & DeKeyser 2019, *The Modern Language Journal*) demonstrated that spacing practice across longer intervals improves long-term L2 retention compared to massing, but with an important boundary condition: beginner learners or complex structures sometimes benefit from tighter initial clustering before spacing expands. Cepeda et al. (2006) found optimal inter-study intervals depend on the target retention interval — longer target retention requires longer spacing.

**Fit with our project.** Our spiral review system (§9: 2 full + 2 micro C-Tests per stage) already implements a form of spaced practice. The cumulative ceiling (§8.3) ensures earlier vocabulary reappears in later stages. The error-driven model (D-21) adds targeted re-exposure. The key open question is *what scheduling algorithm* drives review timing (Q-04). Research suggests an expanding-interval schedule tied to error data, not a fixed calendar.

**Design hypothesis (untested).** For A1 learners encountering German morphology for the first time, initial exposures should be closer together (e.g., within the same session or next day), expanding after demonstrated success. This aligns with Nakata & Suzuki's finding that beginners may need tighter initial spacing. *This needs testing with our learners.*

### T-03 Interleaving and progressive difficulty

**What research supports.** Rohrer & Taylor (2007, *Instructional Science*) showed that interleaved practice dramatically outperformed blocked practice on delayed tests, with effects doubling or tripling scores. The mechanism: interleaving forces *discrimination* between similar items, preventing the learner from relying on contextual cues. In language learning, this means mixing grammar structures (e.g., accusative and dative in the same exercise set) forces the learner to analyse which rule applies.

**Fit with our project.** Our stage design already uses progressive difficulty (§5: increasing word count, sentence complexity, timer pressure), but within each stage, the tier system (§7: Guided → Independent → Exam) is *blocked* — the learner works through one tier at a time. The spiral review (§9) provides cross-stage interleaving of previously learned material with current-stage content. *Within-tier interleaving* (mixing error types or grammar structures within a single practice session) would align with this evidence.

**Risk to exam preparation.** The real C-Test exam presents texts in sequence without structural grouping — it is inherently interleaved. Practising in blocked tiers may *under-prepare* for this. However, blocking at the learning stage (tier 1: Guided) can lower cognitive load for beginners, which is appropriate. The design should shift toward interleaving as learners progress to Independent and Exam tiers.

### T-04 Feedback timing and error correction

**What research supports.** Lyster & Ranta (1997, *Studies in Second Language Acquisition*) established that *prompts* (pushing the learner to self-correct) produce more durable learning than *recasts* (the teacher simply providing the correct form). In digital contexts, Shute (2008, *Review of Educational Research*) found that immediate corrective feedback is most effective for low-knowledge learners or complex tasks, while slightly delayed feedback can benefit higher-proficiency learners by forcing initial retrieval effort. The hypercorrection effect (Butterfield & Metcalfe 2001) shows that high-confidence errors corrected with feedback are remembered *better* than items never erred on.

**Fit with our project.** Our project proposes per-gap feedback (§8.1, §12.1). The research supports immediate, explicit correction for A1–A2 learners on accuracy-focused tasks (which C-Tests are). For our Guided tier, the system should show the correct answer *and* explain why (metalinguistic feedback). For the Exam tier, feedback should be delayed until after submission to simulate exam conditions (D-18) — but then delivered fully.

**Design hypothesis (untested).** Showing the learner the incorrect gap, the correct completion, and a brief grammar pointer (e.g., "dative case after *mit*") immediately after a Guided-tier C-Test combines the hypercorrection effect with metalinguistic feedback. Whether this transfers to performance on unseen texts (D-21 step 3) has not been tested with C-Tests specifically. *This is the critical transfer question for Phase 3.*

### T-05 Scaffolding and fading

**What research supports.** Vygotsky's Zone of Proximal Development, operationalised by Bruner as "scaffolding," establishes that support should be calibrated to the learner's current level and progressively withdrawn (faded) as competence develops. In SLA, this means starting with high support (e.g., sentence frames, glosses, simpler texts) and systematically removing aids.

**Fit with our project.** Our three-tier system (§7) is a direct implementation of scaffolding and fading: Guided tier provides full letter-count hints (exact blank length), Independent tier hides letter counts, Exam tier adds time pressure. The wildcard fading gloss (§10, item 4: "later, the tooltip goes away") is another instance. The cumulative ceiling (§8.3) is a vocabulary scaffold — the learner never encounters words beyond their current level. This is one of the project's strongest theoretical alignments.

**Risk.** If scaffolding is removed too quickly (e.g., jumping from Guided to Exam without sufficient Independent practice), cognitive overload results (see T-07). If removed too slowly, learners become dependent on hints that the real exam does not provide, harming exam preparation.

### T-06 C-Tests: validity, reliability, and the A1 floor effect

**What research supports.** C-Tests consistently report high internal reliability (Cronbach's α > .85) and correlate strongly with global proficiency measures — but primarily at intermediate-to-advanced levels (B1+). At A1–A2, research identifies a serious **floor effect**: learners score near zero because they lack the vocabulary, spelling, and contextual-processing capacity to reconstruct mutilated words. This introduces construct-irrelevant variance — the test measures spelling and memory rather than global proficiency. Researchers recommend modifying the deletion density, strictly controlling text vocabulary to A1/A2 thresholds, or pairing C-Tests with receptive measures for beginners. [Sources: research on C-Test validity at low levels from ijlt.ir; Georgetown University C-Test methodology review; general C-Test psychometric literature]

**Fit with our project.** This is a critical finding. Our curriculum starts at Stage 1 (A1), using the C-Test format from day one (§4.1: "real format from the first day"). The research suggests this will produce floor effects and frustration unless we *compensate*. Our existing mitigations are: cumulative vocabulary ceiling (§8.3) ensuring only A1 words appear; the Guided tier (§7) providing letter-count hints; and short texts (§5: 30–36 words in Stage 1). These compensations are well-aligned with the research recommendations.

**Risk to exam preparation.** The real C-Test exam does not use A1-level texts — it starts at A2 or higher. If our A1 texts are too simplified, they may not build the contextual-processing skills needed for authentic C-Test difficulty. The gap between our Stage 1 C-Tests and real exam texts must be bridged progressively.

**What is a design hypothesis (untested).** Whether learners who begin C-Test practice at A1 (with ceiling-controlled texts and scaffolded tiers) develop stronger C-Test skills than learners who start C-Test practice at B1 (as traditional preparation does) is an empirical question. Our project is implicitly testing this hypothesis. *Document this as an assumption to be evaluated.*

### T-07 Cognitive load

**What research supports.** Sweller's Cognitive Load Theory distinguishes intrinsic load (inherent task complexity), extraneous load (poor instructional design), and germane load (beneficial schema-building effort). In SLA, the C-Test format creates high intrinsic load because learners must simultaneously process morphology, syntax, semantics, and spelling. Extraneous load comes from interface clutter, confusing instructions, or distracting gamification elements.

**Fit with our project.** The tier system directly manages intrinsic load: the Guided tier reduces it via hints; the Exam tier deliberately raises it via time pressure. The cumulative ceiling (§8.3) manages intrinsic load by controlling vocabulary complexity. The evidence supports our project's avoidance of gamification elements (D-19, R-07 from Phase 2A) — these would add extraneous load without germane benefit.

**Design implication.** The interface for C-Test exercises should be minimal: text, input fields, timer (when applicable), and nothing else during the active exercise. Explanations and feedback belong *after* submission, not during.

### T-08 Metacognition and self-assessment

**What research supports.** Dunlosky et al. (2013, *Psychological Science in the Public Interest*) found that learners are poor at monitoring their own learning, frequently confusing familiarity (recognition) with genuine knowledge (production). The illusion is especially strong for passive review. Delayed Judgments of Learning (JOLs) — asking learners to assess their knowledge after a gap — are more accurate than immediate JOLs.

**Fit with our project.** The C-Test format naturally exposes the recognition–production gap: a learner may understand a text but fail to reconstruct mutilated words. Our binary scoring makes this gap visible. However, we do not currently have a mechanism for learners to *self-assess* or reflect on error patterns. The error-driven model (D-21) implicitly provides metacognitive information — showing learners what types of errors they make — but explicit self-reflection tools are not specified.

**Design hypothesis (for later).** A simple error-category summary after each stage (e.g., "You made 5 errors on dative prepositions and 2 on verb endings") could support metacognitive calibration. Whether learners use this information productively or find it overwhelming is untested.

### T-09 Motivation and habit formation

**What research supports.** Deci & Ryan's Self-Determination Theory identifies three psychological needs: autonomy (sense of choice), competence (sense of growth), and relatedness (sense of connection). In language learning, autonomy-supportive environments produce deeper engagement than controlling ones. Competence is supported by tasks within the learner's ZPD — not too easy, not too hard. Extrinsic rewards (badges, streaks) can undermine intrinsic motivation if they become the primary driver, a phenomenon called the "overjustification effect."

**Fit with our project.** Our project supports *competence* well (the tier system ensures progressive challenge; the cumulative ceiling prevents overwhelming difficulty). *Autonomy* is partially supported by wildcard choice (§10). *Relatedness* is weak for a solo-study platform — there is no peer interaction in the current spec.

**Risk to exam preparation.** Excessive gamification (R-07 from Phase 2A) would conflict with D-19 and potentially undermine intrinsic motivation. However, removing all motivational feedback (progress indicators, completion markers) would deprive learners of competence signals. The design should include minimal, honest progress indicators (e.g., stages completed, accuracy trends) without artificial engagement mechanics.

### T-10 Formative assessment and mastery progression

**What research supports.** Bloom's mastery learning model (1968) establishes that nearly all students can achieve mastery if given sufficient time, appropriate instruction, and formative feedback cycles. Criterion-referenced assessment (measuring against a fixed standard, not against peers) is essential: the 80% pass mark is a criterion-referenced gate. Corrective instruction after formative assessment failures should use *different* materials and methods, not simply repeat the same content.

**Fit with our project.** Our 80% stage-test pass mark (ADOPTED) is a criterion-referenced mastery gate. The spiral review (§9) provides corrective re-exposure. The error-driven model (D-21) adds targeted corrective instruction. A critical alignment with Bloom: the corrective exercise in D-21 step 2 should use a *different text* addressing the same skill, not a repeat of the failed text. D-21 step 3 (transfer to unseen text) directly operationalises Bloom's requirement that mastery be demonstrated in new contexts.

### T-11 Transfer of error-driven practice

**What research supports.** Transfer research distinguishes *near transfer* (applying a skill to a similar task) from *far transfer* (applying to a very different context). Near transfer is reliably achieved; far transfer is notoriously difficult. Error-driven learning research (predictive processing models) shows that prediction errors trigger cognitive updates, and the hypercorrection effect (Butterfield & Metcalfe 2001) demonstrates that corrected high-confidence errors are well remembered. Contextual variation during practice — changing the surface features while keeping the target skill constant — promotes transfer.

**Fit with our project (D-21).** The 4-step error-driven model explicitly targets near transfer: step 2 (targeted exercise on the error type) and step 3 (test the same skill in a different text). Research supports this if the transfer text varies surface context (different topic, vocabulary) while preserving the target structure (e.g., dative after *mit*). This is achievable if our content pipeline (D-22, D-23) can produce multiple texts targeting the same grammar point at the same ceiling level.

**What needs testing.** Whether near transfer works for C-Test-specific skills (word reconstruction under every-second-word deletion) is an open empirical question. The C-Test's integrated demands (morphology + context + spelling simultaneously) may make transfer harder than for isolated grammar drills. *This should be treated as an assumption to be evaluated with actual learners, not as a confirmed outcome.*

---

## Decisions

None proposed — findings are research inputs for design, not decisions.

---

## Assumptions

- **A-22** [INTERPRETATION] The C-Test format is inherently a retrieval-practice task. Each gap is a production-based retrieval event. This alignment is structural, not a design choice — it comes from the format itself.
- **A-23** [INTERPRETATION] Floor effects at A1 are a real risk. Our existing mitigations (ceiling, Guided tier, short texts) address the known vulnerabilities, but whether they are *sufficient* to make A1 C-Tests viable as a learning tool (not just assessment) is untested.
- **A-24** [INTERPRETATION] The error-driven model (D-21) targets near transfer. Research supports near transfer when surface context varies but target skill is held constant. Whether this holds for C-Test-specific word reconstruction is an empirical question specific to our project.

---

## Open questions

- **Q-21** What initial spacing schedule should the error-driven review cycle (D-21) use for A1 beginners? Research suggests tighter initial intervals expanding over time, but the optimal values for C-Test practice are unknown.
- **Q-22** How should within-tier interleaving work? Should a single practice session mix texts targeting different grammar structures, or should each text target a single structure with interleaving happening across sessions?
- **Q-23** Should the Guided tier provide the correct answer immediately after each gap (gap-by-gap feedback) or after the full text is submitted (text-level feedback)? Research favours immediate feedback for beginners, but gap-by-gap feedback changes the task from text-level comprehension to word-level production.
- **Q-24** How can the project measure whether learning (not just performance) is occurring? The distinction between short-term performance and genuine learning (D-19) requires delayed post-tests — testing the same skill days or weeks later. Does our spiral review (§9) serve this function, or do we need a separate measurement mechanism?
- **Q-25** Should the platform include any explicit metacognitive tool (e.g., error-type summary per stage) or rely entirely on implicit metacognition from the retrieval practice itself?

---

## Recommendations

- **R-12** [EVIDENCE-BASED] Design the feedback system to provide immediate, explicit, metalinguistic correction after Guided-tier and Independent-tier C-Tests (per-gap: show correct answer + grammar pointer). Delay feedback until after full submission for Exam-tier to preserve exam fidelity. This follows Lyster & Ranta's prompts-over-recasts finding and Shute's guidance on feedback timing for low-knowledge learners.
- **R-13** [EVIDENCE-BASED] Treat the viability of A1-level C-Tests as an explicit design assumption, not a proven fact. Document it (A-23). Plan to evaluate it: if pilot learners at A1 score below ~25% on Guided-tier C-Tests despite ceiling-controlled vocabulary, the texts may need further simplification or the starting format may need adjustment (e.g., reduced deletion density for Stage 1 only). See T-06.
- **R-14** [DESIGN HYPOTHESIS] Implement the D-21 error-driven cycle using contextual variation: the targeted exercise (step 2) and transfer test (step 3) should use texts with different topics and vocabulary but the same target grammar structure. This is supported by transfer research but has not been validated for C-Tests specifically.
- **R-15** [DESIGN HYPOTHESIS] Shift from blocked to interleaved practice as learners progress through tiers. Guided tier may remain blocked (one grammar focus per text) to manage cognitive load. Independent and Exam tiers should increasingly interleave grammar structures within sessions, matching the interleaved nature of real exams.
- **R-16** [CAUTION] Do not implement SRS scheduling as an exact algorithm yet. The optimal spacing intervals for C-Test practice are unknown. Begin with a simple expanding-interval model (e.g., review after 1 day, 3 days, 7 days) and plan to adjust based on observed learner data. The FSRS algorithm is a future consideration, not a first-version requirement.
- **R-17** [CAUTION] Do not add explicit metacognitive tools (error dashboards, self-assessment prompts) in the first version. The C-Test format already provides implicit metacognitive feedback through the production–recognition gap. Add metacognitive features only after observing whether learners are able to self-correct without them. Premature metacognitive tools risk adding extraneous cognitive load (T-07).
