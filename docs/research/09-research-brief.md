# Phase 5 — Research Brief: "Bereit für die Lücke!"

## Findings

### 1. The Project and Its Non-Negotiables

"Bereit für die Lücke!" is an independent, sovereign German-learning and digital C-Test training platform ([F-01](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L5-L7)). While originally envisioned as a bridge to *Mut zur Lücke! B1*, the platform's confirmed scope spans comprehensive German language mastery and exam preparation from **A1 through C1**, featuring three explicit consolidation bridges:
$$\text{A1} \longrightarrow \text{A2} \longrightarrow \text{Bridge (A2}\rightarrow\text{B1)} \longrightarrow \text{B1} \longrightarrow \text{Bridge (B1}\rightarrow\text{B2)} \longrightarrow \text{B2} \longrightarrow \text{Bridge (B2}\rightarrow\text{C1)} \longrightarrow \text{C1}$$

The platform supports **independent textbook learning paths** (*Netzwerk Neu*, *Menschen*, etc.) as first-class curricula alongside its own Sovereign Path (D-28). The following specifications are established non-negotiables ([F-10](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L44-L86)):

1. **Exact C-Test Deletion (§6.1):** Sentence 1 stays intact (8–12 words). Alternating deletion starts at word 2 of sentence 2 across sentence boundaries. Protected elements (names, digits, abbreviations) are never damaged. Truncation removes `floor(L / 2)` letters from the end. In compounds, only the final constituent is truncated. Scoring is binary and case-exact.
2. **Deterministic Software Engine (§8.6, D-16):** Gap generation, truncation, blank formatting, timers, and scoring must be executed by code, never delegated to an LLM.
3. **Cumulative Ceiling (§8.3, D-05):** Texts at stage $N$ strictly use grammar and vocabulary from stages $1 \dots N$, evaluated dynamically against the student's active curriculum.
4. **Uniqueness Rule (§8.4, D-07):** Every gap stub must have exactly one valid completion in context.
5. **Three Tiers per Set (§7.1):** Guided (letter-count hints, untimed), Independent (fixed line, count-up timer), and Exam (fixed line, strict countdown). Each set uses three distinct texts.
6. **Cumulative Spiral Review (§9, D-09):** Every stage from Stage 2 onward includes 2 full review C-Tests (oldest material first) and 2 micro C-Tests (6–8 gaps targeting specific error types). All review remains in C-Test format.
7. **Unpredictable Wildcards (§10, D-10):** Novel topics outside the curriculum with fading glossaries and an automatic retest ~7 days later.
8. **Milestone Exams (§11, D-11):** Scaled cumulative exams benchmarked against authentic entrance standards (Studienkolleg 75-gap / onSET 160-gap).
9. **German Interface Language (D-17):** Navigation, instructions, and exercise interfaces are entirely in German.
10. **Evidence-Based Learning & D-27 Remediation (D-19, D-21, D-27):** Demonstrable transfer to unfamiliar texts. An 80% mastery threshold gates stage progression; failing a stage test triggers a full targeted remedial test and an unseen transfer test.

---

### 2. Relevant Products and Key Lessons

Analysis of current market benchmarks provides clear operational guidance ([02-existing-products.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/02-existing-products.md#L3-L67)):

| Product | Characteristics | Lessons to Adopt / Adapt | Pitfalls to Avoid |
| :--- | :--- | :--- | :--- |
| **onSET** ([F-01](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/02-existing-products.md#L5-L11)) | 8 texts × 20 gaps (160 total), 5 min/text, strict timer, no backward nav. | **Adopt:** Visible countdown timer, exact orthography, on-screen `ä, ö, ü, ß` bar. | Zero explanations, zero scaffolding; purely evaluative. |
| **C-Tester App** ([F-02](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/02-existing-products.md#L12-L18)) | Free mobile app for Studienkolleg C-Test practice. | **Adapt:** Clean, distraction-free inline gap input. Confirms market demand. | Ungraded, unlevelled texts without curriculum ceilings or explanations. |
| **Clozemaster** ([F-03](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/02-existing-products.md#L19-L25)) | Frequency-ranked sentence cloze with typed production and SRS intervals. | **Adopt:** Typed exact production. **Adapt:** Expanding-interval review scheduling. | Decontextualised single sentences lacking paragraph cohesion. |
| **Duolingo** ([F-04](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/02-existing-products.md#L26-L32)) | Adaptive scaffolding embedding new grammar into 80–90% familiar material. | **Adopt:** Embedding new grammar within known vocabulary. | Extraneous gamification (XP, streaks) obscuring true competence. |
| **Anki / FSRS** ([F-05](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/02-existing-products.md#L33-L39)) | Open-source SRS algorithm using cloze syntax. | **Adapt:** Performance-based interval expansion for review and wildcard retests. | Subjective self-ratings; our platform relies on binary attempt logs. |
| **Readlang** ([F-06](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/02-existing-products.md#L40-L46)) | Contextual reader with click-to-save vocabulary lists. | **Adopt:** Personal word lists generated from wildcard encounters. | Uncontrolled reading without CEFR level progression or grammar ceilings. |
| **soruLab** ([F-08](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/02-existing-products.md#L54-L60)) | AI-generated German cloze with metalinguistic explanations. | **Adopt:** Concise per-gap grammatical explanations pointing to specific rules. | Unvalidated runtime AI generation bypassing deterministic gap rules. |

---

### 3. Strongest Educational Principles

The curriculum design is grounded in SLA and cognitive psychology literature ([03-learning-science.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L3-L95)):

- **Retrieval Practice & Testing Effect [EVIDENCE-BASED]:** Repeated active retrieval produces superior delayed recall compared to restudy (*Karpicke & Roediger 2008*; *Rowland 2014*). C-Tests are production retrieval tasks directly exercising target structures ([T-01](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L5-L14)).
- **C-Test Floor Effects at Low Levels (A1–A2) [EVIDENCE-BASED]:** Standard C-Tests exhibit severe floor effects at A1–A2 because beginners lack lexical depth to reconstruct broken words (*Eckes & Grotjahn 2006*; *Klein-Braley 1997*). The project mitigates this via strict cumulative ceilings, exact letter-count hints in Guided tier, and short texts (30–36 words at Stage 1) ([T-06](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L47-L56)).
- **Feedback Timing & Hypercorrection [EVIDENCE-BASED]:** Metalinguistic feedback yields more durable correction than passive recasts (*Lyster & Ranta 1997*). High-confidence errors receiving immediate correction are retained exceptionally well (*Butterfield & Metcalfe 2001*). Feedback is delivered immediately after text submission in practice, and after the full test in exam mode ([T-04](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L31-L38)).
- **Scaffolding and Fading [EVIDENCE-BASED]:** Instructional support must be systematically withdrawn as competence develops (*Bruner 1976*; *Vygotsky 1978*). The 3 tiers operationalise fading: Guided provides exact character counts; Independent hides length cues; Exam enforces strict time limits ([T-05](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L39-L46)).
- **Interleaving vs. Blocking [EVIDENCE-BASED]:** While blocked practice supports initial acquisition in Guided tier, interleaving grammatical structures forces learners to discriminate between competing rules (*Rohrer & Taylor 2007*), matching real exam conditions ([T-03](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L23-L30)).
- **Cognitive Load Optimization [EVIDENCE-BASED]:** C-Tests impose high intrinsic load across morphology, syntax, and spelling (*Sweller 1988*). Extraneous UI clutter and gamification must be eliminated to protect working memory ([T-07](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L57-L64)).
- **Formative Mastery & Transfer [EVIDENCE-BASED]:** Criterion-referenced mastery (80% pass mark) requires remediation using *novel texts* rather than re-testing identical items (*Bloom 1968*). Under D-21 and D-27, learning is defined as successful transfer to unseen texts ([T-10](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L81-L86), [T-11](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L87-L94)).

---

### 4. Content Ingestion Architecture & Curriculum Source Separation

To enforce cumulative ceilings (§8.3) while preserving independent curriculum isolation (D-26, D-28), the ingestion pipeline separates lexical extraction from grammatical curriculum specification ([07-technical-approaches.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/07-technical-approaches.md#L154-L175)):

#### Multi-Curriculum Vocabulary Ingestion (D-26, D-28)
Vocabulary source materials are provided as publisher PDF glossaries (*Menschen*, *Netzwerk Neu*, etc.):
1. **Source Provenance:** Every parsed entry records: curriculum ID, source URL/filename, edition, import date, parser version, and manual audit status.
2. **Scanned Page & OCR Detection:** Publisher PDFs use embedded vector text. If stream density is near zero, flag the page as a scanned raster image requiring OCR (Tesseract).
3. **Anomaly Flagging:** Never guess missing data; flag missing articles, split compounds, and translation gaps for review.
4. **Isolated Storage:** Reviewed entries are stored in `curriculum_vocabularies` scoped strictly by `curriculum_id` and `stage_id`.

#### Grammar Syllabi & Universal Reference Taxonomy (D-28, D-30)
Vocabulary glossaries are lexical catalogues, not complete grammar syllabi. Each curriculum maintains an explicit grammar mapping linking lesson topics to stages. A universal linguistic taxonomy (e.g. `ADJ.DECL.DAT.NEUT`, `VERB.CONJ.PRES.IRR`) provides a common diagnostic standard across all curricula without coupling their lesson order.

---

## Decisions

Confirmed owner decisions across Phases 1 through 6 ([01-project-understanding.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L89-L122), [07-technical-approaches.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/07-technical-approaches.md#L178-L184), [10-decision-log.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/10-decision-log.md#L17-L50)):

- **D-01 [SUPERSEDED / EXPANDED by D-28 & D-29]** ~~Main goal is B1 readiness for Mut zur Lücke! B1.~~ *Replaced by sovereign platform scope: comprehensive A1–C1 German mastery and exam readiness (Studienkolleg, onSET, TestDaF, DSH, telc C1).*
- **D-02 [CONFIRMED]** Web application delivery format (§4.2).
- **D-03 [SUPERSEDED / EXPANDED by D-29]** ~~12 stages of 4 Menschen lessons each + B1 Bridge.~~ *Replaced by 39-stage long-term planning target (A1 to C1 with 3 consolidation bridges) created incrementally.*
- **D-04 [SUPERSEDED / EXPANDED by D-28]** ~~Curriculum aligned with Menschen A1 and A2.~~ *Replaced by independent curricula: Platform Sovereign path + independent textbook learning paths (Netzwerk Neu, Menschen).*
- **D-05 [CONFIRMED]** Cumulative ceiling: texts use only grammar/lexicon of stages $1 \dots N$ (§8.3), evaluated dynamically against the student's active curriculum.
- **D-06 [CONFIRMED]** Wildcard exception: novel topic vocabulary permitted with gloss; grammar remains within ceiling (§8.3).
- **D-07 [CONFIRMED]** Uniqueness rule: every gap stub must have exactly one valid completion in context (§8.4).
- **D-08 [CONFIRMED]** Scoring: binary, case-exact scoring (§6.1).
- **D-09 [CONFIRMED]** Cumulative spiral review block in every stage from Stage 2 onward (§9).
- **D-10 [CONFIRMED]** Wildcard unpredictability: non-curriculum topics, hidden until start (§10).
- **D-11 [CONFIRMED]** Milestone exams after key stages and level completions (§11).
- **D-12 [CONFIRMED]** Interactive web features: real timers, inline inputs, exam simulation, explanatory feedback (§14.1).
- **D-13 [CONFIRMED]** Unpredictable exam and wildcard topic pools (§1.3).
- **D-14 [SUPERSEDED]** ~~Two-volume print split confirmed.~~ *Deprecated; fully digital, modular web application.*
- **D-15 [CONFIRMED]** Legacy draft texts are not part of production spec and will be regenerated/reviewed (§15).
- **D-16 [CONFIRMED]** Gap generation, truncation, blanks, counts, and timers must be code, not LM (§6, §8.1).
- **D-17 [CONFIRMED]** Entire app interface language is German (*Deutsch*).
- **D-18 [CONFIRMED]** Stage tests enforce Exam-tier timer constraints from Stage 1.
- **D-19 [CONFIRMED]** Evidence-based learning philosophy: measurable competence over vanity metrics.
- **D-20 [CONFIRMED]** Dual-structure platform: curriculum learning path + realistic exam simulation.
- **D-21 [CONFIRMED]** Error-driven 4-step loop: detect weakness from sufficient evidence → targeted exercise → transfer test in unseen text → evaluate.
- **D-22 [CONFIRMED]** Constrained AI authoring: models operate strictly within owner glossaries, grammar ceilings, and validation rules; no unreviewed runtime AI generation.
- **D-23 [CONFIRMED]** Authoritative source ownership: owner provides canonical vocabulary sources and grammar lesson mappings.
- **D-24 [CONFIRMED]** Application Framework: Laravel (standard PHP/Laravel conventions).
- **D-25 [CONFIRMED]** Hosting Decision Deferred: deployment selection deferred until core development is complete; application designed for portability.
- **D-26 [CONFIRMED & EXPANDED]** Canonical Vocabulary Sources: publisher PDF glossaries (*Menschen*, *Netzwerk Neu*, etc.) imported per curriculum.
- **D-27 [CONFIRMED]** Stage Test Failure, Remediation, and Mastery Gate: Hard 80% pass mark; failure leads to targeted remedial test followed by unseen transfer test before unlocking next stage.
- **D-28 [CONFIRMED] Independent Textbook Learning Paths:** Every curriculum has its own database-isolated sequence, lessons, vocabulary boundaries, and assessments. Shared common technical engines and shared linguistic taxonomy.
- **D-29 [CONFIRMED] Dynamic Incremental Publishing & 39-Stage Planning Target:** The 39-stage, ~536-text blueprint is a flexible planning target, not an upfront launch requirement. Admins dynamically create, populate, review, and publish stages incrementally. Incomplete/uncreated stages are locked from learners (showing "In Vorbereitung" with review and wildcard alternatives).
- **D-30 [CONFIRMED] Granular Gap-Level Linguistic Diagnostics:** Gaps carry structured linguistic metadata (domain, rule, subrule, linguistic context, expected solution). The system distinguishes: (1) target grammatical feature, (2) observed learner error, and (3) inferred underlying weakness from accumulated evidence.
- **D-31 [CONFIRMED] Database Engine: MySQL (Schema Review Checkpoint):** MySQL confirmed for persistent storage of curricula, vocabulary, passages, gaps, attempts, and diagnostic profiles. The relational schema must be reviewed and approved before migrations are created.
- **D-32 [CONFIRMED] Initial Admin Studio: CLI First with Reusable Services:** Admin interface is built as a Laravel Artisan CLI suite (`ctest:passage:create`, `ctest:passage:review`, `ctest:passage:publish`). Commands are thin adapters delegating to reusable application services, ensuring 100% logic reuse by the future web front end.
- **D-33 [CONFIRMED] LLM Integration in Content Factory:** The LLM is an active partner in generating passages, proposing metadata, critiquing, and revising content. Deterministic software strictly validates §6.1 deletion rules, ceilings, uniqueness, scoring, and mastery gates.
- **D-34 [CONFIRMED] Prototype-First Development Scope:** Initial development scope is a small, complete vertical prototype: Platform Sovereign A1 (Stages 1 & 2) and *Netzwerk Neu* A1 (Kapitel 1), total ~12 texts, verifying the full 9-step workflow from generation to D-27 remediation and curriculum isolation.
- **D-35 [CONFIRMED] LLM Provider Selection Pending Controlled Comparison:** Comparative empirical testing between Google Gemini API and Groq conducted. Selection remains pending review; integration maintained behind swappable `LlmClientInterface`.
- **D-36 [CONFIRMED] Publishing Policy: Automatic by Default, Administrative Review for Exceptions:** Passages satisfying all machine-checkable requirements are published automatically. Candidates with unresolved linguistic concerns, repeated validation failures, ambiguous stubs, or low diagnostic confidence are routed to administrator review. Audit trail preserved; published versions remain immutable.

---

## Assumptions and Risks

Structured by domain and evaluated against research findings ([01-project-understanding.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L125-L150), [03-learning-science.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L103-L108), [05-practice-to-learning.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/05-practice-to-learning.md#L106-L111), [07-technical-approaches.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/07-technical-approaches.md#L187-L195)):

### 1. Pedagogical Hypotheses & Floor Effect Risks
- **A-23 [HIGH RISK — DESIGN HYPOTHESIS] Viability of C-Tests at A1:** Beginners may still face floor effects despite letter-count hints and ceiling controls ([T-06](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L47-L56)). *Validation:* Pilot test Stage 1 Guided exercises with genuine A1 learners; reduce deletion density if scores fall below 25%.
- **A-24 [MEDIUM RISK — DESIGN HYPOTHESIS] Near-Transfer of Error-Driven Practice:** Assumes targeted micro C-Tests on specific error categories transfer to novel texts ([T-11](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L87-L94)).
- **A-28 [DESIGN HYPOTHESIS] Minimum-Evidence Threshold:** Assumes $\ge 5$ attempts with $>60\%$ error rate in a specific grammar subrule distinguishes systematic errors from careless slips ([P-02](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/05-practice-to-learning.md#L13-L22)).
- **A-42 [DIAGNOSTIC VALIDITY] Granular Metadata Reliability:** Pre-tagging gaps during creation and tracking errors across repeated attempts reliably isolates grammatical weaknesses without runtime AI analysis.

### 2. Curriculum, Authoring, and Ingestion Assumptions
- **A-36 [TECHNICAL FEASIBILITY] PDF Glossary Extraction:** Publisher glossary PDFs contain digitally encoded vector text extractable via standard tools (`pdftotext` or PHP parser).
- **A-37 [CURRICULUM SPECIFICATION] Separate Grammar Specification:** The grammar ceiling cannot be extracted from vocabulary glossaries and requires dedicated curriculum mappings for *Menschen* and *Netzwerk Neu*.
- **A-38 [FINITE INVENTORY BOUNDARY] Operational Remediation Limits:** A static pre-authored content library requires an operational circuit breaker (R-49: 2 cycles max) to prevent inventory exhaustion during repeated test failures under D-27.

### 3. Technical Architecture, Database & Prototype Assumptions
- **A-31 [SUPERSEDED]** ~~Option D provides the cleanest architecture.~~ *Superseded by D-24 (Laravel) and D-31 (MySQL).*
- **A-34 [TECHNICAL HYPOTHESIS] Portable Hosting Architecture:** Designing a portable, standard Laravel application allows deployment to modern VPS or containerized environments when hosting is chosen (D-25).
- **A-39 [FREE TIER FEASIBILITY] LLM Free-Tier Suitability:** Free-tier APIs (Gemini 2.5 Flash, Groq Llama 3.3 70B) provide sufficient rate limits and German grammatical accuracy for CLI batch drafting.
- **A-40 [MYSQL PORTABILITY] Relational Engine Portability:** Standard Laravel Eloquent conventions with MySQL ensure zero platform lock-in.
- **A-41 [PROTOTYPE ADEQUACY] Vertical Slice Sufficiency:** A 12-text prototype spanning 2 curricula (Sovereign A1 and Netzwerk Neu A1) is sufficient to validate all 9 steps of the architectural lifecycle.
- **A-42 [TAXONOMY GENERALITY] Cross-Curriculum Linguistic Model:** A normalized German grammar taxonomy (5 high-level categories branching into granular rule/subrule nodes) can accurately tag gaps across sovereign, Netzwerk Neu, and Menschen curricula without coupling their sequencing.

---

## Open Questions (Ranked by Consequence)

### Priority 1: High Consequence (Architectural, Gating, and Ingestion Blockers)

1. **OQ-07 — Free LLM API Provider Selection (D-35):** Which provider should serve as the default driver for `LlmClientInterface` during prototype development: Google Gemini 2.5 Flash (15 RPM, 1,500 RPD, 1M context, exceptional German nuance, native JSON schema) or Groq Llama 3.3 70B (30 RPM, 1,000 RPD, ultra-fast generation, OpenAI API compatibility, strict privacy)? Both are supported via abstraction.
2. **OQ-08 — MySQL Schema & Granular Diagnostic Indexing (D-30, D-31):** Exact table definitions, foreign key cascades, and compound index strategy for gap-level linguistic metadata, versioned passages, learner responses, and `learner_grammar_profiles` to support sub-10ms diagnostic queries.
3. **OQ-09 — CLI Admin Studio Command Signatures (D-32):** Exact command syntax and interactive review UX for `ctest:passage:create`, `ctest:passage:review`, and `ctest:passage:publish` to enable seamless batch drafting, critique viewing, diff inspection, and publishing authorization.
4. **Q-40 — PDF Extraction Toolchain Selection:** Which extraction tool is most practical for local development: a native PHP package (`smalot/pdfparser`) that runs within Laravel, or an external Poppler utility (`pdftotext -layout`) requiring local binary installation ([07-technical-approaches.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/07-technical-approaches.md#L203))?
5. **Q-41 — Authoritative Grammar Curriculum Format:** What structured format will be used to specify the grammar curriculum mapping for independent textbook lessons (e.g. chapter TOC markdown, structured YAML/JSON, or syllabus table) ([07-technical-approaches.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/07-technical-approaches.md#L204))?
6. **Q-37 — Uniqueness Rule Technical Enforcement (§8.4):** Can stub uniqueness be checked programmatically via a morphological dictionary, or must it rely strictly on author/LLM review ([Q-37](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/07-technical-approaches.md#L200))?

### Priority 2: Medium Consequence (Interaction, UX, and Algorithm Calibration)

7. **Q-04 / Q-21 / Q-31 — Spaced Review Algorithm Calibration:** Mathematical interval schedule governing the return of weak categories in spiral review, and how encounters in normal review texts count as transfer evidence for D-21/D-27 ([Q-04](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L159), [Q-21](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/03-learning-science.md#L113), [Q-31](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/05-practice-to-learning.md#L118)).
8. **Q-06 / Q-27 — Answer Normalisation and Orthography:** Should practice tiers accept `ae/oe/ue/ss` as valid substitutes for `ä/ö/ü/ß`, or must strict orthography apply universally ([Q-06](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L161), [Q-27](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L133))? Note: Exams strictly reject transliterations ([E-03](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/06-exam-format-verification.md#L21)).
9. **Q-33 / Q-34 — Exam Simulation Profiles:** Fixed profiles (75-gap Studienkolleg vs. 160-gap onSET) vs. fully user-configurable timers and text counts ([Q-33](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/06-exam-format-verification.md#L66)).
10. **Q-14 — Wildcard Pool Architecture:** 1 fixed wildcard text per stage vs. drawing from a pool of 50+ texts. If pooled, how is the stage ceiling maintained across all 50 texts ([Q-14](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L171))?
11. **Q-07 / Q-35 — [RESOLVED / CONFIRMED]** ~~Content Pipeline & Tooling.~~ *Resolved by D-32 (CLI-first Admin Studio) and D-33 (LLM Content Factory with deterministic verification).*
12. **Q-12 / Q-13 / Q-09 — [RESOLVED / CONFIRMED]** ~~Remediation Policy on Repeated Failure.~~ *Resolved by D-27 (Hard mastery gate: 80% pass; fail triggers full-length remedial test + unseen transfer test).*
13. **Q-38 — [RESOLVED / CONFIRMED]** ~~Framework Choice.~~ *Resolved by D-24 (Laravel confirmed). Hosting evaluation deferred by D-25.*
14. **Q-39 — [SUPERSEDED]** ~~Laravel Frontend Architecture.~~ *Superseded by D-32: prototype administration and validation is CLI-first. Blade/web UI evaluation deferred to Post-Prototype Milestone M2.*

### Priority 3: Low Consequence / Future Extensions

15. **Q-05 — Timer Curve Interpolation:** Precise mathematical curve for timer reduction from Stage 1 to 12 ([Q-05](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L160)).
16. **Q-15 — Phased Release Strategy:** Releasing Volume 1 (Stages 1–6) prior to Volume 2 ([Q-15](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L172)).
17. **Q-17 — Multi-Tenancy & Institutional Dashboards:** Tutors and institutional roles ([Q-17](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L174)).
18. **Q-20 — Wildcard Retest Scoring:** Whether the 7-day retest counts toward global progress or serves purely as formative review ([Q-20](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L177)).
19. **Q-26 / Q-28 — Micro-Interactions:** Visual tolerance of Guided blank underscores and mandatory vs. skippable post-submission review ([Q-26](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L132), [Q-28](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L134)).

---

## Recommendations

### (a) Interaction and Learning-Experience Improvements

To maximize learning gains while respecting cognitive load and exam fidelity ([04-interaction-design.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L5-L113)):

1. **Text-Level Inline Submission ([R-18](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L140)):** Render texts as continuous prose with inline `<input>` fields positioned after intact stubs. Learners complete all gaps before submitting. Gap-by-gap feedback is rejected because it undermines whole-text contextual inference.
2. **Keyboard-First Navigation ([R-19](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L141)):** DOM-order Tab/Shift-Tab gap navigation. Disable auto-advance on typing to allow mid-word self-correction.
3. **Orthography Toolbar & Input Rules ([R-19](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L141)):** Persistent on-screen bar for `ä, ö, ü, ß` on desktop and mobile. Disable native browser autocorrect and autocomplete on all gap inputs.
4. **Fading Scaffolding UI ([I-01](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L5-L12)):** In Guided tier, `<input>` width reflects missing letter count (e.g. 3 underscores for 3 letters). In Standard and Exam tiers, enforce a constant fixed width.
5. **Calibrated Timer Visibility ([R-20](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L142)):** Guided tier: no timer. Independent tier: count-up timer (habituates time awareness without panic). Exam tier & Stage Tests: visible countdown timer with pre-test warning screen.
6. **Post-Submission Metalinguistic Review ([R-21](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L143)):** Side-by-side review showing learner input, correct completion, granular grammar node badge, and metalinguistic explanation. No same-text rescoring; remediation occurs via novel texts.

---

### (b) End-to-End Learner Journey

A learner’s progression follows an integrated pedagogical path respecting independent curricula (D-28), dynamic stage publishing (D-29), and hard mastery gating (D-27):

```mermaid
flowchart TD
    A["1. Onboarding & Curriculum Selection (Sovereign Path, Netzwerk Neu, Menschen)"] --> B["2. Stage Briefing & Objectives (Vocabulary & Grammar Ceilings)"]
    B --> C["3. Three Practice Sets (Guided -> Independent -> Exam)"]
    C --> D["4. Spiral Review Block (2 Full + 2 Micro C-Tests)"]
    D --> E["5. Wildcard Challenge & Personal Word List"]
    E --> F{"6. Stage Test (Timed, 80% Mastery Gate, D-27)"}
    F -- "Pass (>= 80%)" --> G{"7. Next Stage Published? (D-29)"}
    F -- "Fail (< 80%)" --> H["8. Targeted Full Remedial C-Test (Identified Weaknesses)"]
    H --> J{"Remedial Pass (>= 80%)?"}
    J -- Yes --> K["9. Unseen Transfer C-Test (Novel Context, D-27)"]
    J -- No --> H
    K -- "Pass (>= 80%)" --> G
    K -- "Fail (< 80%)" --> H
    G -- "Yes" --> B
    G -- "No (In Vorbereitung)" --> L["10. Review Current Material or Switch Curriculum"]
```

1. **Curriculum Selection (D-28):** Learner chooses their independent learning path (e.g. Sovereign A1–C1, Netzwerk Neu, or Menschen). Progress, glossaries, and lesson sequences remain independent.
2. **Stage Briefing:** Introduces stage grammar ceiling, new vocabulary, solving strategy, and small-words group.
3. **Core Practice Sets:** Learner works through Sets 1, 2, and 3 across Guided, Independent, and Exam tiers.
4. **Spiral Review Block:** 2 full review texts from older stages plus 2 micro C-Tests (one targeting accumulated errors, one from rotation).
5. **Wildcard Challenge:** Novel unglossed topic outside syllabus; unknown words saved to personal word list; triggers 7-day retest.
6. **Stage Test Gate (D-27):** Under strict Exam timing, learner must score $\ge 80\%$.
7. **D-27 Remediation & Transfer Cycle:** If score $< 80\%$, system diagnoses weak grammar nodes (D-30), issues a full-length remedial C-Test, followed by an unseen transfer C-Test in a novel context. Advancement requires $\ge 80\%$ on the transfer test.
8. **Dynamic Stage Progression (D-29):** Upon mastery, the next stage unlocks. If the next stage is not yet published by an admin, the system displays "In Vorbereitung" and recommends review or another curriculum path.
9. **Milestone Exams:** Cumulative benchmarked exams (Studienkolleg / onSET) at level milestones.

---

### (c) Conceptual Model: Curricula, Gaps, Attempts, and Diagnostics

The system integrates independent curricula (D-28), granular gap-level linguistic metadata (D-30), version-controlled passages (D-33), and evidence-based error accumulation ([05-practice-to-learning.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/05-practice-to-learning.md#L5-L58), [07-technical-approaches.md](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/07-technical-approaches.md#L154-L175)):

```mermaid
classDiagram
    class Curriculum {
        +string curriculumId
        +string slug
        +string title
        +string type
        +string cefrLevel
    }
    class CurriculumStage {
        +string stageId
        +string curriculumId
        +int stageNumber
        +string title
        +string status
    }
    class GrammarNode {
        +string ruleId
        +string category
        +string feature
        +string subrule
        +string cefrLevel
        +string description
    }
    class CurriculumVocabulary {
        +string wordId
        +string curriculumId
        +string stageId
        +string lemma
        +string article
        +string cefrLevel
    }
    class Passage {
        +string passageId
        +string curriculumId
        +string stageId
        +string passageType
        +string status
        +int version
        +string solvedText
        +string intactSentence
    }
    class Gap {
        +string gapId
        +string passageId
        +int position
        +string stub
        +string solution
        +string ruleId
        +json contextMetadata
    }
    class LearnerAttempt {
        +string attemptId
        +string userId
        +string passageId
        +int passageVersion
        +int score
        +float percentage
        +bool isPassed
        +DateTime createdAt
    }
    class GapResponse {
        +string responseId
        +string attemptId
        +string gapId
        +string userInput
        +bool isCorrect
        +string observedErrorType
    }
    class LearnerGrammarProfile {
        +string profileId
        +string userId
        +string ruleId
        +int totalAttempts
        +int totalErrors
        +float errorRate
        +float confidenceScore
        +string status
    }

    Curriculum "1" *-- "many" CurriculumStage
    CurriculumStage "1" *-- "many" Passage
    CurriculumStage "1" *-- "many" CurriculumVocabulary
    GrammarNode "1" ..> "many" Gap : identifies feature
    Passage "1" *-- "many" Gap : contains
    LearnerAttempt "1" *-- "many" GapResponse : logs
    Gap "1" ..> "many" GapResponse : targets
    GapResponse ..> LearnerGrammarProfile : updates evidence
```

- **Independent Curriculum Scoping (D-28):** Every stage, vocabulary term, and passage belongs strictly to its parent `Curriculum`. Vocabulary and grammar ceilings are evaluated relative to stages $1 \dots N$ within that curriculum.
- **Shared Grammar Taxonomy (D-30):** All curricula link gaps to a shared, normalized `GrammarNode` taxonomy (Category $\rightarrow$ Feature $\rightarrow$ Subrule). This enables unified cross-curriculum diagnostic reporting without coupling lesson sequences.
- **Granular Gap Metadata (D-30):** Every gap stores the exact target `ruleId`, linguistic context (e.g. following definite article vs indefinite, case, gender, tense), intended solution, and stub.
- **Attempt Logging & Immutable Versions (D-33):** Every attempt records `passageVersion`. Re-generating or editing a passage creates a new version; prior attempts remain permanently frozen.
- **Evidence-Based Error Accumulation (P-02, D-30):** The `LearnerGrammarProfile` tracks specific rule errors. A weakness is flagged only when total attempts $\ge 5$ and error rate $> 60\%$. D-27 remedial tests draw specifically on these flagged nodes.

---

### (d) Reconciled Technical Architecture & Implementation Trade-Offs

The architecture reconciles all confirmed decisions: **Laravel (D-24)**, **MySQL (D-31)**, **CLI-First Admin Studio (D-32)**, **LLM Content Factory (D-33)**, **Prototype-First Scope (D-34)**, and **Swappable LLM Driver (D-35)**.

#### 1. Core Technical Components
- **Framework & Persistence (D-24, D-31):** Laravel (PHP 8.2+) with MySQL. Relational schema proposal must be formally reviewed and approved before migrations are written or executed. Standard Eloquent ORM relationships enforce referential integrity across curricula, stages, passages, gaps, attempts, and diagnostic profiles.
- **Deterministic Software Core (§8.6, D-16, D-33):** Pure PHP implementation of §6.1 deletion rules, compound-word splitting, letter-count truncation, binary case-exact scoring, cumulative vocabulary/grammar ceiling checks, and D-27 mastery gates. No scoring or gap formatting is ever delegated to an LLM.
- **Swappable LLM Content Factory (D-33, D-35):** Implemented behind `LlmClientInterface` supporting multi-turn batch drafting, peer critique, and automated revision. Concrete adapters for **Google Gemini (Flash)** and **Groq (Llama 3.3 70B)** allow zero-cost operation without vendor lock-in. Final default selection remains pending review.
- **CLI-First Admin Studio with Reusable Application Services (D-32):** Administration, generation, deterministic validation, review inspection, and publication are executed via thin Artisan CLI commands (`ctest:passage:create`, `ctest:passage:review`, `ctest:passage:publish`). All business logic resides in reusable application services (`PassageGenerationService`, `PassageValidationService`, `PassagePublishingService`, `AttemptExecutionService`, `DiagnosticsService`) ensuring 100% logic reuse when the web front end is built.
- **Automatic Publishing with Exception Queue (D-29, D-36):** Passages satisfying all machine-checkable criteria are published automatically. Candidates with unresolved linguistic concerns, repeated validation failures, ambiguous stubs, or low diagnostic confidence are routed to the administrator review queue. Full audit trail preserved; published versions and learner attempts are immutable. Incomplete stages display "In Vorbereitung".

---

### (e) Most Promising Differentiators

1. **Dedicated A1–A2 On-Ramp with Complete A1–C1 Scope:** Unlike *Mut zur Lücke!* (starts at B1) or unlevelled apps, this trains decoding from absolute beginners to university entrance.
2. **First-Class Independent Curricula:** Supports textbook-aligned learners (*Netzwerk Neu*, *Menschen*) alongside the autonomous Sovereign Path.
3. **Deterministic Integrity via Pure Algorithmic Rules:** Guarantees 100% adherence to authentic C-Test exam rules (§6.1), avoiding AI hallucination in scoring and blank placement.
4. **Granular Linguistic Diagnostics & D-27 Mastery Gate:** Identifies precise grammatical failure points (e.g. dative adjective after indefinite article) and enforces mastery via targeted remedial and unseen transfer tests.
5. **AI Content Factory with Human Publishing Control:** Scalable content generation respecting strict cumulative ceilings, with deterministic validation and human sign-off.

---

### (f) Prioritised Implementation Shortlist

Reconciled with prototype-first development scope (**D-34**):

| Milestone | Component / Feature | Educational Value | Technical Effort | Dependencies | Confidence |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **M1: Core Engine** | **Deterministic Artisan Gap Engine ([R-39](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/07-technical-approaches.md#L207))**<br>Executes §6.1 deletion rules, compound splitting, truncation, and JSON schema output with PHPUnit snapshot tests. | Critical | Medium | None | High |
| **M1: Persistence** | **MySQL Schema & Eloquent Models (D-31, [R-50](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/07-technical-approaches.md#L218))**<br>Curricula, stages, vocabulary, grammar taxonomy, versioned passages, gaps, attempts, and diagnostic profiles. | Critical | Medium | Engine Core | High |
| **M1: Content Factory** | **LLM Driver & Admin CLI Pipeline (D-32, D-33, D-35)**<br>`LlmClientInterface` (Gemini/Groq), `ctest:passage:create` (draft + critique), deterministic validator, and `ctest:passage:publish`. | Critical | Medium | MySQL Schema | High |
| **M1: Prototype Seed** | **Prototype Data Seed (~12 Passages, D-34)**<br>Sovereign A1 (Stages 1–2) + Netzwerk Neu A1 (Kapitel 1) seeded with vocabulary, grammar ceiling, and validated texts. | Critical | Low | Admin CLI | High |
| **M1: Learner CLI** | **Learner Attempt & D-27 Runner (D-27, D-30, D-32)**<br>CLI runner for practice sets, timed stage tests, diagnostic analysis, and automated remedial/transfer test assignment. | Critical | Medium | Prototype Seed | High |
| **M2: Web Exercise UI**| **C-Test Inline Web Runner ([R-18](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L140), [R-19](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/04-interaction-design.md#L141))**<br>Accessible prose layout, Tab navigation, `ä/ö/ü/ß` bar, text-level submit, Guided/Independent/Exam timers. | High | Medium | M1 Validated | High |
| **M2: Web Admin** | **Admin Studio Web Dashboard**<br>Visual curriculum management, batch generation monitor, side-by-side passage diff viewer, publication control. | Medium | Medium | Web Exercise UI | High |
| **M2: Spiral Review** | **Dynamic Spiral Review & Error Accumulator (P-02, [R-27](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/05-practice-to-learning.md#L143))**<br>Rule-based micro C-Test injection targeting accumulated weaknesses, 7-day wildcard retest scheduler. | High | Medium | Learner CLI | Medium |
| **M3: Exam Sim** | **Full Exam Simulation Mode ([R-33](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/06-exam-format-verification.md#L73), [R-34](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/06-exam-format-verification.md#L74))**<br>75-gap Studienkolleg profile (3×25) and 160-gap onSET profile (8×20, 5 min/text, strict forward navigation). | High | Medium | Web Runner | High |
| **M3: Blueprint Expansion**| **Sovereign 39-Stage Rollout (~536 Texts, D-29)**<br>Incremental batch generation and publication of remaining Sovereign A1–C1 stages and textbook chapters. | High | High | M2 Admin Web | High |
