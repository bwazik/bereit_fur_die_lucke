# Phase 1 — Project Understanding

## Findings

### F-01 The project in brief
"Bereit für die Lücke!" is a staged C-Test training programme that takes German learners from A1 through A2 to B1 readiness. It exists because the two published C-Test workbooks (*Mut zur Lücke! B1* and *B2/C1*) assume intermediate-level grammar and vocabulary; beginners have no on-ramp. The programme fills this gap by coupling a strict C-Test format with curriculum-controlled difficulty, explicit solving strategies, and cumulative review. The delivery format is a web app. (§1, §4.2; CONFIRMED)

### F-02 The educational problem
Studienkolleg entrance exams use C-Tests (100 gaps, 25 minutes, binary scoring). A single wrong letter scores zero. Existing practice books start at B1; A1–A2 learners cannot use them. There is no graded preparation material that teaches *how* to solve C-Tests while building the necessary grammar and vocabulary incrementally. (§1.2, §1.3, §3.4; CONFIRMED)

### F-03 Learning progression — Stage 1 to the B1 Bridge
Twelve stages, each covering four *Menschen* lessons (A1 L1–24, A2 L1–24), plus a B1 Bridge stage that introduces dative/genitive relative clauses (B1 material kept out of the A2 ceiling). Difficulty grows along three axes independently: hint richness (Guided → Standard → Exam blank style), timer strictness (no timer → generous → strict, converging on 15 s/gap), and text length (30–36 words up to ~120–150 words). Each stage teaches one solving strategy and one small-words group. After stages 3, 6, 9 and the Bridge, milestone exams simulate the real test at increasing scale, culminating in 100 gaps / 25 minutes. (§5, §7, §11; CONFIRMED/ADOPTED)

### F-04 The exact C-Test rules
1. The first sentence of every text stays fully intact (8–12 words). (§6.1 step 1; ADOPTED)
2. After that, words are numbered from 1; word 1 stays intact; every even-numbered word is damaged. This continues across sentence boundaries. (§6.1 step 2; ADOPTED)
3. Protected elements (proper names, numbers, abbreviations, symbols, punctuation) are never damaged but still occupy a position. (§6.1 step 3; ADOPTED)
4. Truncation: remove `floor(L / 2)` letters from the end. At most half is removed; the extra letter of an odd-length word stays visible. (§6.1 step 4; ADOPTED)
5. Compounds: only the last complete constituent is shortened by `floor(len(constituent) / 2)`. (§6.1 step 5; ADOPTED)
6. Scoring: binary, case-exact. (§6.1 step 7; CONFIRMED)
7. Guided tier shows one underscore per missing letter; Standard and Exam tiers show a fixed-length line regardless of missing letter count. (§7.1; ADOPTED)

### F-05 The role of the three tiers
Each set within a stage has three *different* texts (same topic, same grammar scope) at three difficulty tiers. The deletion rule itself is always real; difficulty varies only through blank style (letter-count hints vs. fixed-length line), timer (none → generous → strict), and text length. This "one dial at a time" principle prevents a double difficulty jump. Guided adds letter-count underscores and no timer. Standard uses fixed-length blanks with a generous timer. Exam uses fixed-length blanks with a strict timer. (§7.1; ADOPTED)

### F-06 Spiral review
From Stage 2 onward every stage contains a review block: 2 full-length C-Tests on earlier-stage content (oldest material first) plus 2 micro C-Tests targeting small-word error types drawn from all prior stages. Review stays in C-Test format — no separate drill formats. The learner's error log drives micro C-Test selection. A known defect: the first rotation map dropped intermediate stages. A correct rotation is OPEN. (§9; CONFIRMED requirement, ADOPTED composition)

### F-07 Wildcards
One wildcard text per stage. Topic is outside the curriculum, hidden until the learner starts. Grammar stays inside the ceiling; only topic vocabulary is new. A gloss (article + plural + meaning for each new noun) accompanies the text: full in Stages 1–6, partial in 7–9, none from 10 onward and in all milestone exams. After attempting a wildcard, the learner builds a personal word list and retests the same text ~7 days later. The app should draw wildcards from a pool of ~50+ topics so they cannot be anticipated. (§10; CONFIRMED concept, ADOPTED mechanics)

### F-08 Milestone exams
Four exams after Stages 3, 6, 9 and the Bridge. Gap counts grow from ~30 to 100; time from 12:00 to 25:00; per-gap time from ~24 s to 15 s (real exam speed). Texts get fewer but longer. All exams are cumulative, include wildcard-type topics, and have no gloss. The final exam (EXM-B1-READY) is 4 × 25 gaps in 25 minutes. (§11; CONFIRMED placement, ADOPTED numbers)

### F-09 The authoring protocol and what must stay deterministic
The division of labour is explicit (§8.1; ADOPTED):
- A language model writes the clean, solved German text with metadata and ceiling check.
- *Software* (the gap engine) chooses gap positions, applies truncation, renders blanks, counts words/gaps, and computes timers. This must be deterministic — language models miscounted in every drafting round (§8.6; CONFIRMED lesson at §6 line 228).
- A language model writes per-gap explanations *for the gap list the engine produced*, never the reverse (§8.1; PROPOSAL).
- Automated checks + human review verify uniqueness, ceiling, coherence, and German correctness.

The gap engine's algorithm (§6.1) is fully deterministic given a solved text. The uniqueness rule (§8.4; CONFIRMED) requires that every stub has exactly one valid completion in context; violations force a sentence rewrite.

### F-10 NON-NEGOTIABLES (CONFIRMED/ADOPTED items the digital version must preserve)

| # | Constraint | Source |
|---|---|---|
| 1 | 12 stages + B1 Bridge, 4 *Menschen* lessons per stage | §5.1 CONFIRMED |
| 2 | Stage content follows *Menschen* A1 L1–24 and A2 L1–24 | §5.1 CONFIRMED |
| 3 | Cumulative ceiling: text in stage N uses only grammar/vocabulary of stages 1…N | §8.3 CONFIRMED |
| 4 | Wildcard exception: new topic vocabulary allowed (with gloss), new grammar is not | §8.3 CONFIRMED |
| 5 | Uniqueness rule: every stub has exactly one valid completion in context | §8.4 CONFIRMED |
| 6 | Binary, case-exact scoring | §6.1 CONFIRMED |
| 7 | Cumulative review in every stage (nothing is forgotten) | §9 CONFIRMED |
| 8 | Wildcards outside the curriculum, topic hidden | §10 CONFIRMED |
| 9 | Unpredictability of wildcard and exam topics | §1.3 CONFIRMED |
| 10 | Milestone exams after Stages 3, 6, 9 and the Bridge | §11 CONFIRMED |
| 11 | Main goal: readiness for *Mut zur Lücke! B1* | §1.3 CONFIRMED |
| 12 | Web app with real timers, interactivity, exam simulation | §4.2, §14.1 CONFIRMED |
| 13 | First sentence fully intact | §6.1 ADOPTED |
| 14 | Alternating deletion (every second word damaged) across sentence boundaries | §6.1 ADOPTED |
| 15 | Protected elements never damaged | §6.1 ADOPTED |
| 16 | Truncation: `floor(L/2)`, at most half | §6.1 ADOPTED |
| 17 | Compound rule: shorten only the last constituent | §6.1 ADOPTED |
| 18 | Fixed-length blanks for Standard/Exam tiers | §7.1, §3.3 ADOPTED |
| 19 | Three different texts per set (no text reuse across tiers) | §7.1 ADOPTED |
| 20 | One difficulty dial at a time | §4.1 ADOPTED |
| 21 | Teach first, then test (mini-lesson before exercises) | §4.1 ADOPTED |
| 22 | Real deletion rule from the first tier | §4.1 ADOPTED |
| 23 | Error-driven: mistakes coded, logged, drive review | §4.1 ADOPTED |
| 24 | Explained feedback: solution, word class, error code, one sentence, pointer to mini-lesson | §12.1 ADOPTED |
| 25 | Review stays in C-Test format (including micro C-Tests) | §9 ADOPTED |
| 26 | Micro C-Tests: 3–4 sentences, 6–8 gaps, one error code focus | §8.2 ADOPTED |
| 27 | Wildcard gloss fades: full Stages 1–6, partial 7–9, none 10–12/Bridge/exams | §10 ADOPTED |
| 28 | Wildcard retest ~7 days later | §10 ADOPTED |
| 29 | Milestone exam 4: 4 × 25 gaps, 25 min, all unpredictable topics | §11 ADOPTED |
| 30 | Software (not LM) applies gaps, truncation, blanks, counts, timers | §8.1 ADOPTED, §6 CONFIRMED lesson |
| 31 | Stage anatomy: summary/card → mini-lesson → 3 sets × 3 tiers → review → wildcard → stage test 80% | §5.3 ADOPTED |
| 32 | Pass mark 80%, gating the next stage | §5.3 ADOPTED |
| 33 | Instruction language: English for A1, mixed for A2, German from Stage 10 | §4.3 ADOPTED |
| 34 | B1 Bridge stage (dative/genitive relatives kept out of A2 ceiling) | §5.2 ADOPTED |
| 35 | Texts are original — nothing copied from source books or *Menschen* | §8.2 ADOPTED |
| 36 | Models write clean text; software applies gaps (division of labour) | §8.1 ADOPTED |
| 37 | Two-volume split confirmed for the book; relevance to the app is OPEN | §4.2 CONFIRMED for book |
| 38 | Earlier stage texts are not part of this spec; may be rebuilt or generated | §15 #19 CONFIRMED |

---

## Decisions

> These are CONFIRMED decisions already made by the project owner.

- **D-01** The main goal is B1 readiness (*Mut zur Lücke! B1*). (§1.3)
- **D-02** Web app delivery. (§4.2 #18)
- **D-03** 12 stages of 4 *Menschen* lessons each, plus a B1 Bridge. (§5.1)
- **D-04** Stage content from *Menschen* A1 L1–24 and A2 L1–24. (§5.1)
- **D-05** Cumulative ceiling: grammar and vocabulary of stages 1…N only. (§8.3)
- **D-06** Wildcard exception: new topic vocabulary (with gloss), no new grammar. (§8.3)
- **D-07** Uniqueness rule on every stub. (§8.4)
- **D-08** Binary, case-exact scoring. (§6.1)
- **D-09** Cumulative review in every stage. (§9)
- **D-10** Wildcards outside the curriculum, topic hidden. (§10)
- **D-11** Milestone exams after Stages 3, 6, 9 and the Bridge. (§11)
- **D-12** Real timers, interactivity, exam simulation, explanations that teach. (§14.1)
- **D-13** Unpredictability of wildcard and exam topics. (§1.3)
- **D-14** Two-volume split confirmed for the book format. (§4.2)
- **D-15** Earlier stage texts are not part of this spec. (§15 #19)
- **D-16** Software (not LM) handles gap generation, truncation, blanks, counts, timers — lesson confirmed. (§6, §8.1)

> The following decisions were confirmed by the project owner after Phase 1 review.

- **D-17** The entire app interface language is German (*Deutsch*): navigation, buttons, instructions, and the learning interface. The system should be usable for beginners without introducing language beyond their current proficiency level, but this is a UX design challenge, not a reason to switch to another interface language. The relationship between interface language (German) and educational scaffold language (English in Stages 1–6 per §4.3) requires investigation — they are separate concerns. (Owner clarification; resolves Q-11)
- **D-18** Stage tests use Exam-tier timing from Stage 1. This is confirmed as a direction, while the underlying deletion rules remain unchanged across tiers. How to introduce this time pressure without compromising the learning process is an open UX/pedagogical question, not a reason to change the decision. (Owner clarification; resolves R-03, updates A-11 from PROPOSAL to CONFIRMED)
- **D-19** Evidence-based learning philosophy. The platform's primary objective is actual, measurable, lasting learning — not engagement metrics. Every significant educational design decision must have a clear rationale, appropriate evidence, and an explanation of its limitations. Scores, streaks, and time spent are not evidence of learning. Where evidence is insufficient, acknowledge uncertainty and consider how the idea could be tested. The platform should not be presented as scientifically validated until its effectiveness has been evaluated. (Owner clarification; governing principle for all phases)

> The following decisions were confirmed by the project owner after Phase 2A review.

- **D-20** Product direction: structured learning path + exam simulation. The platform combines (a) a progressive, curriculum-driven learning path following the existing stages, tiers, review, and wildcard system with (b) realistic exam simulation that prepares learners for actual C-Test examinations. These are complementary parts of the same platform, not alternative modes. (Owner decision)
- **D-21** Error-driven learning model (4-step process): (1) Identify a potentially recurring weakness based on *sufficient* performance evidence — a single mistake is not sufficient. (2) Provide a short, targeted exercise addressing that weakness. (3) Later, test whether the learner can apply the relevant skill in a *different, previously unseen* C-Test text (transfer). (4) Use subsequent performance to determine whether additional review may be beneficial. The goal is transfer to unfamiliar texts, not memorisation of previously seen answers. The scheduling algorithm is not yet decided. Phase 2B should investigate evidence for this approach. (Owner decision; refines Q-04, Q-12, Q-13, §9, §12.3)
- **D-22** AI content generation — strictly constrained. If AI is used, it must operate within explicitly defined constraints: (a) an owner-approved vocabulary glossary and vocabulary scope per stage, (b) defined grammar scope and relevant grammar lessons, (c) the cumulative content ceiling, (d) the C-Test deletion algorithm and protected-element rules, (e) text uniqueness and validation requirements, (f) consistency with previously authored texts, (g) the RULES CARD and authoring protocol (§8). Providing a glossary to an LLM is *not* assumed sufficient to guarantee compliance — programmatic validation and human review must be investigated. The precise enforcement mechanism is an open research/design question. Which content is pre-authored vs. AI-assisted vs. runtime-generated is not yet decided. (Owner decision; constrains Q-07)
- **D-23** Vocabulary and grammar source ownership. The owner will provide the authoritative vocabulary sources (from textbook glossaries) and grammar lesson names. External sources (e.g. Goethe word lists) may be useful for validation but must not silently replace the chosen curriculum. (Owner decision; partially resolves Q-02)

> The following decisions were confirmed by the project owner in Phase 5 and Phase 6.

- **D-01 [SUPERSEDED / EXPANDED by D-28 & D-29]** ~~Main goal is B1 readiness for Mut zur Lücke! B1.~~ *Replaced by sovereign platform scope: comprehensive A1–C1 German mastery and exam readiness (Studienkolleg, onSET, TestDaF, DSH, telc C1).*
- **D-03 [SUPERSEDED / EXPANDED by D-29]** ~~12 stages of 4 Menschen lessons each + B1 Bridge.~~ *Replaced by 39-stage long-term planning target (A1 to C1 with 3 consolidation bridges).*
- **D-04 [SUPERSEDED / EXPANDED by D-28]** ~~Curriculum aligned with Menschen A1 and A2.~~ *Replaced by independent curricula: Platform Sovereign path + independent textbook learning paths (Netzwerk Neu, Menschen).*
- **D-14 [SUPERSEDED]** ~~Two-volume print split confirmed.~~ *Deprecated; fully digital, modular web application.*
- **D-24** [CONFIRMED] **Application Framework: Laravel.** Standard Laravel conventions and PHP will be used for application architecture.
- **D-25** [CONFIRMED] **Hosting Decision Deferred.** Deployment selection deferred until core development is complete; application designed for portability.
- **D-26** [CONFIRMED & EXPANDED] **Canonical Vocabulary Sources.** Publisher PDF glossaries (*Menschen*, *Netzwerk Neu*, etc.) imported per curriculum into canonical datasets.
- **D-27** [CONFIRMED] **Stage Test Failure, Remediation, and Mastery Gate.** Hard 80% pass mark; failure leads to targeted remedial test followed by unseen transfer test before unlocking next stage.
- **D-28** [CONFIRMED] **Independent Textbook Learning Paths.** Every curriculum has its own database-isolated sequence, lessons, vocabulary boundaries, and assessments. Shared common technical engines and shared linguistic taxonomy.
- **D-29** [CONFIRMED] **Dynamic Incremental Publishing.** 39-stage, ~536-text blueprint is a flexible planning target. Admins create, populate, and publish stages dynamically. Incomplete stages are gated from learners.
- **D-30** [CONFIRMED] **Granular Gap-Level Linguistic Diagnostics.** Hierarchical metadata (domain, rule, subrule, linguistic context, expected solution). Clear distinction between target feature, observed mistake, and inferred weakness.
- **D-31** [CONFIRMED] **Database Engine: MySQL (Schema Review Checkpoint).** MySQL confirmed for persistent storage of curricula, vocabulary, passages, gaps, attempts, and diagnostic profiles. The relational schema must be reviewed and approved by the owner before migrations are created.
- **D-32** [CONFIRMED] **Initial Admin Studio: CLI First with Reusable Services.** Admin interface is built as a Laravel Artisan CLI suite (`ctest:passage:create`, `ctest:passage:review`, `ctest:passage:publish`). Commands are thin adapters delegating to reusable application services, ensuring 100% logic reuse by the future web front end.
- **D-33** [CONFIRMED] **LLM Integration in Content Factory.** LLM active in passage drafting, metadata proposal, critique, and revision; deterministic software strictly validates §6.1 rules, ceilings, uniqueness, and scoring.
- **D-34** [CONFIRMED] **Prototype-First Development Scope.** Lean vertical prototype: Platform Sovereign A1 (Stages 1 & 2) and *Netzwerk Neu* A1 (Kapitel 1), total ~12 texts, verifying the full 9-step workflow.
- **D-35** [CONFIRMED] **LLM Provider Selection Pending Controlled Comparison.** Comparative empirical testing between Google Gemini API and Groq conducted. Selection remains pending review; integration maintained behind swappable `LlmClientInterface`.
- **D-36** [CONFIRMED] **Publishing Policy: Automatic by Default, Administrative Review for Exceptions.** Candidates satisfying all machine-checkable criteria are published automatically; exceptions (unresolved critique flags, repeated failures, ambiguous stubs) are routed to administrator review. Audit trail preserved; published versions remain immutable.

---

## Assumptions

> README items tagged ASSUMPTION or PROPOSAL that a digital design would depend on.

- **A-01** [ASSUMPTION] Grammar scope per stage is derived from lesson titles, not from the actual *Menschen* table of contents. (§5.2 line 185)
- **A-02** [ASSUMPTION] The gap analysis of the B1 book (~50% small words) is based on a small sample of ~60 gaps. Conclusion that small words deserve dedicated training is ADOPTED, but the underlying data is unverified. (§3.5)
- **A-03** [ASSUMPTION] Content volume estimates (~201 texts, ~4,700 gaps) come from a print plan with recomputed but unverified numbers. (§13)
- **A-04** [ASSUMPTION] "Every second word" as the deletion pattern is observed practice, not a printed rule. (§3.3 line 112)
- **A-05** [ASSUMPTION] The B1 hurdles listed in §3.6 (Präteritum, verb-final, relative clauses, etc.) are hypothesised, not verified.
- **A-06** [ASSUMPTION] Print-era features (page-count budgets, answer-key pages, etc.) are not requirements for the app. (§4.2 line 151)
- **A-07** [PROPOSAL] Placement test at the start. (§5.3 line 222)
- **A-08** [PROPOSAL] Small-words groups per stage. (§5.2 stage map column)
- **A-09** [PROPOSAL] Solving strategies per stage. (§5.2 stage map column)
- **A-10** [PROPOSAL] Timer interpolation: linear. (§7.1 line 280)
- **A-11** ~~[PROPOSAL] Wildcards and stage tests use Exam-tier timing.~~ Stage tests: now CONFIRMED (D-18). Wildcards: still PROPOSAL — the owner confirmed stage-test timing but did not explicitly address wildcard timing.
- **A-12** [PROPOSAL] Lower gap density (every 3rd/4th word) as emergency measure, currently not used. (§7.1 line 282)
- **A-13** [PROPOSAL] Error codes (the initial working set of 27 codes). (§12.2)
- **A-14** [PROPOSAL] The content pipeline (§14.2): LM writes text → automated checks → gap engine → uniqueness check → LM writes per-gap notes → human review.
- **A-15** [PROPOSAL] Data entities list (§14.4).
- **A-16** [PROPOSAL] Wildcard pool size ~50 or more. (§10 line 396)
- **A-17** [PROPOSAL] Native-speaker or teacher review of all texts before publication. (§8.5 line 349)
- **A-18** [PROPOSAL] Using milestone exam results as a gate (pass mark to continue). (§11 line 417)
- **A-19** [PROPOSAL] Numbers as digits, not words. (§6.3 line 262)
- **A-20** [PROPOSAL] LM writes per-gap explanations constrained to the engine's gap list. (§8.1 line 303)
- **A-21** [PROPOSAL] Derived digital requirements (§14.1 lines 463–471): automatic answer checking, per-gap feedback, stage unlocking, error-log-driven micro C-Test selection, random wildcard draw, retest scheduling, placement test.

---

## Open questions

### From the README's own §17
- **Q-01** Real grammar per *Menschen* lesson (currently assumed from titles). Title of A2 lesson 24 unverified. (§17 #1)
- **Q-02** ~~Machine-readable Goethe A1/A2 word lists for ceiling enforcement.~~ **Partially resolved → D-23.** The owner will provide authoritative vocabulary from *Menschen*. Remaining question: how to represent, version, map to stages, and enforce these sources technically. External lists (e.g. Goethe) may supplement but not replace. Phase 3 should address the data model and enforcement mechanism.
- **Q-03** Which Studienkolleg exam formats to emulate (texts per 100 gaps differ between sources). (§17 #3)
- **Q-04** Review rotation algorithm. **Owner update → D-21.** The 4-step error-driven model is now decided (identify → targeted exercise → transfer test in unseen text → evaluate). Remaining questions: (a) what constitutes "sufficient evidence" of a weakness (threshold, sample size)? (b) what scheduling algorithm drives the timing of steps 2–4? (c) how does this integrate with the existing spiral review structure (§9: 2 full + 2 micro C-Tests per stage)? Phase 2B should ground these in learning-science evidence.
- **Q-05** Timer interpolation curve per stage; timer for wildcards (stage-test timing is now confirmed as Exam-tier per D-18). (§17 #5, partially resolved)
- **Q-06** Numbers as digits vs. words; typed-answer normalisation (ae/oe/ue for umlauts, ss for ß); compound-splitting list for the engine. (§17 #6)
- **Q-07** Content generation approach. **Owner update → D-22.** AI generation, if used, must be strictly constrained by owner-provided vocabulary/grammar, ceiling, deletion rules, uniqueness checks, and authoring protocol. Glossary-to-LLM is not assumed sufficient. Remaining questions: (a) which content types are pre-authored vs. AI-assisted vs. runtime-generated? (b) what validation pipeline ensures compliance? (c) what is the human review workflow? (d) how are duplicates and excessive similarity detected? Phase 3 should design the enforcement mechanism.
- **Q-08** App decisions: accounts, roles, persistence, privacy, accessibility, offline, hosting, stack. (§17 #8) **Note:** UI language resolved (D-17: German).
- **Q-09** Whether placement tests and exam gating are wanted. (§17 #9)
- **Q-10** Independent verification of source-book figures. (§17 #10)

### Additional questions found during close reading
- **Q-11** ~~Interface language.~~ **RESOLVED → D-17.** App interface is in German. Remaining sub-question: how does the German interface interact with the §4.3 content-language plan (English scaffolding in Stages 1–6)? The learner sees German buttons/navigation but English strategy explanations. Investigate whether this creates friction or is actually beneficial (immersion in interface, clarity in instruction).
- **Q-12** The stage test failure loop (§5.3 flowchart) sends the learner back to the review block. What happens on repeated failure? Is there a limit or an alternative path? **Owner update:** a performance-tracking system is intended, but its behaviour and consequences are unspecified. Investigate how tracking could support educationally justified remediation (targeted practice, review scheduling, progression decisions) rather than arbitrary penalties. Phase 2B should address this with evidence from learning science.
- **Q-13** The 80% pass mark gates the next stage (ADOPTED), but milestone exams as gates are only PROPOSAL (§11 line 417). If a learner passes all stage tests but fails a milestone exam, what happens? **Owner update:** same guidance as Q-12 — remediation should be evidence-based, not punitive.
- **Q-14** The stage map assigns one wildcard per stage (§13 counts 13 wildcards for 13 stages). But §10 says the app should draw from a pool of ~50+. Does each stage have a fixed wildcard, or does the learner get a random one from the pool? If random, how is the ceiling enforced — are all 50+ texts written at varied ceiling levels, or per-stage? **Owner update:** has not decided. Wants the contradiction investigated explicitly — possible interpretations, implications for content management, learner experience, assessment consistency, and implementation. Do not silently resolve.
- **Q-15** The two-volume split is CONFIRMED for the book but its relevance to the app is OPEN (§4.2 line 154). Does the owner want a phased release (Volume 1 = Stages 1–6 first)?
- **Q-16** The per-gap explanation authoring is PROPOSAL (§8.1 line 303). If the app generates content on demand, who writes these explanations and when are they reviewed?
- **Q-17** Teachers or institutions as users are OPEN (§1.4 line 50). This affects roles, permissions, analytics, and potentially multi-tenancy.
- **Q-18** The worked example (§6.2) shows a text with only one sentence and no intact first sentence preceding the damaged words. The real algorithm requires an intact first sentence *before* any damage begins. The example seems to illustrate truncation mechanics only, but it could be read as contradicting §6.1 step 1. Clarify whether this is intentional shorthand.
- **Q-19** Micro C-Tests are "3–4 sentences, 6–8 gaps, one error code as focus" (§8.2). With every-second-word deletion, 6–8 gaps needs roughly 20–24 words after the intact first sentence (~28–36 words total). This is close to the Guided-tier length for Stage 1 (30–36 words). Are micro C-Tests always at this length regardless of stage, or do they grow?
- **Q-20** The retest (§10, §2 glossary) retests "the same text about seven days later." Is the retest scored? Does it count toward progress? What tier/blank style is used?

---

## Recommendations

- **R-01** Challenge A-07 (placement test) first. A placement test requires a validated mapping from test performance to stage. Without verified grammar-per-lesson data (Q-01), a placement test may misplace learners. Decide whether to defer it to a later release.
- **R-02** Resolve Q-07 (content generation approach) before any architecture work. Pre-authored content requires a content management workflow; on-demand generation requires an LLM integration with real-time quality assurance, which conflicts with the CONFIRMED lesson that LMs make mechanical errors (§6 line 228) and the PROPOSAL for human review (A-17). This is the single highest-impact architectural decision.
- **R-03** ~~Challenge A-11 (wildcard/stage-test timers = Exam-tier).~~ **RESOLVED for stage tests → D-18.** Remaining question: investigate how to introduce Exam-tier time pressure from Stage 1 without compromising learning. This is now a UX/pedagogical design challenge, not a decision to revisit. Wildcard timing remains PROPOSAL.
- **R-04** ~~Resolve Q-11 (interface language).~~ **RESOLVED → D-17.** No RTL requirement (German is LTR). Remaining design challenge: the German interface + English content scaffolding (Stages 1–6) interaction.
- **R-05** Verify A-04 ("every second word" deletion pattern) against the actual B1/B2 books before building the engine. If the real books deviate (e.g. skipping short words, or using a different selection rule), the engine would produce non-exam-like exercises.
- **R-06** Resolve Q-14 (wildcard pool structure) before designing the data model. A pool of 50+ texts at varied ceiling levels is architecturally different from one fixed wildcard per stage. It affects content volume, storage, and the draw algorithm.
- **R-07** Pin down the answer normalisation rules (Q-06) before building the scoring engine. Accepting or rejecting `ae` for `ä` changes the binary scoring outcome and will affect learner pass rates.
- **R-08** [NEW] Investigate the pedagogical implications of Exam-tier timing on Stage 1 tests (D-18). Evidence from testing effect and time-pressure research should inform whether any mitigations (e.g. practice attempts before the scored test, clear distinction between practice and assessment) are needed. The decision is confirmed; the implementation design is not.
- **R-09** [NEW] In Phase 2B, ground the remediation design (Q-12, Q-13) in learning-science evidence — retrieval practice, spacing, desirable difficulty, error-driven review. The owner explicitly requires that failure-handling be educationally justified, not arbitrary.
- **R-10** [NEW, post-2A] In Phase 2B, investigate the evidence for *transfer* of error-driven practice to unseen texts (D-21 step 3). This is the critical claim: that targeted practice on one error type improves performance on that error type in new, unfamiliar contexts. If the evidence is weak or conditional, document the limitations and propose how this could be tested with our learners.
- **R-11** [NEW, post-2A] In Phase 3, design the vocabulary/grammar constraint enforcement mechanism (D-22, D-23). Investigate: (a) data representation of owner-provided vocabulary and grammar per stage; (b) programmatic ceiling checks that go beyond LLM self-reports; (c) similarity/duplicate detection across authored texts; (d) validation pipeline integrating deterministic checks with optional human review.
