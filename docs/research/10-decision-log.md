# Phase 6 — Decision Log: "Bereit für die Lücke!"

## Findings

### Discussion Synthesis & Current Architectural Baseline
1. **Sovereign Educational Scope Confirmed (D-28, D-29):** The platform is no longer merely a preparatory bridge for *Mut zur Lücke! B1*. It is an independent, full-scale German C-Test and language mastery platform spanning A1 through C1, featuring three explicit consolidation bridges:
   $$\text{A1} \longrightarrow \text{A2} \longrightarrow \text{Bridge (A2}\rightarrow\text{B1)} \longrightarrow \text{B1} \longrightarrow \text{Bridge (B1}\rightarrow\text{B2)} \longrightarrow \text{B2} \longrightarrow \text{Bridge (B2}\rightarrow\text{C1)} \longrightarrow \text{C1}$$
2. **Independent Textbook Learning Paths (D-28):** Each curriculum (*Platform Sovereign*, *Netzwerk Neu*, *Menschen*, etc.) is an independent educational path with its own database-isolated lesson order, vocabulary glossary, grammar sequence, exercises, and assessments. They share common software engines (deterministic C-Test gapping, scoring, timers, validation, and diagnostics) and a shared linguistic reference taxonomy, but their educational sequences and content remain strictly isolated.
3. **Dynamic Incremental Publishing (D-29):** The 39-stage, ~536-text blueprint is a long-term planning target, not an upfront launch blocker. The administrator creates, populates, reviews, and publishes levels and stages dynamically. Incomplete or uncreated stages are gated from learners (showing an informative "In Vorbereitung" status with review and wildcard alternatives).
4. **Hierarchical Gap-Level Diagnostics (D-30):** Gaps carry granular linguistic metadata (domain, rule, subrule, linguistic context, expected solution). The system strictly distinguishes between:
   - *Target feature:* What the gap is engineered to test.
   - *Observed mistake:* What the student actually typed.
   - *Inferred underlying weakness:* Misconceptions deduced from accumulated evidence ($\ge 5$ attempts, $>60\%$ error rate).
5. **Technical Decisions Confirmed (D-31, D-32, D-33):**
   - **Database:** MySQL confirmed for persistent storage of curricula, vocabulary, passages, gaps, attempts, and error logs.
   - **Admin Studio:** CLI-first via Laravel Artisan commands to validate the end-to-end workflow before building web Blade interfaces.
   - **LLM Integration:** The LLM is an active collaborator generating passages, proposing metadata, critiquing, and revising content. Deterministic software strictly validates §6.1 deletion rules, cumulative ceilings, stub uniqueness, scoring, and mastery gates.
6. **Prototype-First Development Roadmap (D-34):** Development begins with a lean, vertical end-to-end prototype (~12 texts total) spanning Sovereign A1 (Stages 1 & 2) and *Netzwerk Neu* A1 (Kapitel 1), proving the entire 9-step workflow from generation to D-27 remediation and curriculum isolation.

---

## Decisions

### Confirmed Decisions (Baseline & Updates D-01 – D-35)
- **D-01 [SUPERSEDED / EXPANDED by D-28 & D-29]** ~~Main goal is B1 readiness for Mut zur Lücke! B1.~~ *Replaced by sovereign platform scope: comprehensive A1–C1 German mastery and exam readiness (Studienkolleg, onSET, TestDaF, DSH, telc C1).*
- **D-02 [CONFIRMED]** Web application delivery format (§4.2).
- **D-03 [SUPERSEDED / EXPANDED by D-29]** ~~12 stages of 4 Menschen lessons each + B1 Bridge.~~ *Replaced by: 39-stage long-term planning blueprint (6 stages per CEFR level A1, A2, B1, B2, C1 + 3 stages per bridge) created incrementally.*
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
- **D-28 [CONFIRMED] Independent Textbook Learning Paths:** Every curriculum has its own database-isolated sequence, lessons, vocabulary boundaries, and assessments. Shared common technical engines (C-Test gapping, scoring, timers, validation, diagnostics) and shared linguistic reference taxonomy, but complete content and progression isolation.
- **D-29 [CONFIRMED] Dynamic Incremental Publishing & 39-Stage Planning Target:** The 39-stage, ~536-text blueprint is a flexible planning target, not an upfront launch requirement. Admins dynamically create, populate, review, and publish stages incrementally. Incomplete/uncreated stages are locked from learners (showing "In Vorbereitung" with review and wildcard alternatives).
- **D-30 [CONFIRMED] Granular Gap-Level Linguistic Diagnostics:** Gaps carry structured linguistic metadata (domain, rule, subrule, linguistic context, expected solution). The system distinguishes: (1) target grammatical feature, (2) observed learner error, and (3) inferred underlying weakness from accumulated evidence.
- **D-31 [CONFIRMED] Database Engine: MySQL (Schema Review Checkpoint):** MySQL is confirmed as the database for storing curricula, vocabulary, passages, gaps, learner attempts, and diagnostic profiles. The relational database schema must be formally reviewed and approved by the owner before any migrations are written or executed.
- **D-32 [CONFIRMED] CLI-First Admin Studio with Reusable Application Services:** The initial admin interface is built as a Laravel Artisan CLI suite (`ctest:passage:create`, `ctest:passage:review`, `ctest:passage:publish`) to validate the workflow before web forms are introduced. Crucially, Artisan commands must remain thin adapters that delegate all business logic to reusable application services/use-cases (`PassageGenerationService`, `PassageValidationService`, `PassagePublishingService`, `AttemptExecutionService`, `DiagnosticsService`). When the web front end is introduced, web controllers will call these exact same services, preventing code duplication.
- **D-33 [CONFIRMED] LLM Content Factory & Deterministic Engine Integration:** The LLM actively generates candidate passages, proposes metadata, performs pedagogical critiques, and suggests revisions. Deterministic software strictly validates §6.1 deletion rules, cumulative ceilings, compounds, stub uniqueness, scoring, and mastery gates. The LLM cannot override validation or declare its own output valid.
- **D-34 [CONFIRMED] Prototype-First Development Scope:** Initial development scope is a small, complete vertical prototype: Platform Sovereign A1 (Stages 1 & 2) and *Netzwerk Neu* A1 (Kapitel 1), total ~12 texts, verifying the full 9-step workflow from generation to D-27 remediation and curriculum isolation.
- **D-35 [CONFIRMED] LLM Dual-Provider Switching & Resilient Fallback (Google Gemini + xAI Grok):** Implement a provider-independent abstraction (`LlmClientInterface`) supporting **Google Gemini API** and **xAI Grok API** (with Groq as optional third provider). The system attempts the primary configured provider; on HTTP 429 (rate limit), quota exhaustion, or retryable 5xx availability errors, it automatically falls back to the secondary provider respecting `Retry-After` headers and bounded exponential backoff. Non-retryable errors (auth, bad requests, malformed outputs) halt without endless loops. All responses are normalized into a unified schema, and audit logs capture provider, exact model ID, attempts, errors, and fallback decisions.
- **D-36 [CONFIRMED] Publishing Policy: Automatic by Default, Administrative Approval for Exceptions:** Passages that satisfy all machine-verifiable requirements (C-Test deletion rules, protected tokens, compound-word splitting, answer keys, cumulative vocabulary/grammar ceilings, metadata consistency) and present no exception flags are published automatically. Failed validations trigger bounded correction attempts (configurable retry limit). Content with unresolved linguistic concerns, repeated validation failures, ambiguous answers, or insufficient diagnostic confidence is routed to the administrator for review. A complete audit trail (model, prompts, critique, diffs, validation logs, publication decisions) is preserved, and published versions remain immutable.
- **D-37 [CONFIRMED] Frontend Architecture: Laravel Livewire Starter Kit with Flux UI:** The application is built on the installed official Laravel Livewire Starter Kit (Laravel 13/PHP 8.3, Livewire 4, Flux UI 2, Tailwind CSS v4, Fortify auth). The CLI-only initial restriction is lifted; frontend admin and learner interfaces can be developed directly in Livewire. Livewire components orchestrate user interaction and call reusable application services (`PassageGenerationService`, `PassageValidationService`, `PassagePublishingService`, `AttemptExecutionService`, `DiagnosticsService`), ensuring business logic remains clean, testable, and decoupled. Artisan commands remain available for maintenance, automation, and seeding.

### Rejected Alternatives & Reasons
- **Universal Curriculum Backbone Forcing All Textbooks into One Sequence:** Rejected under D-28; textbooks have incompatible lesson progressions, vocabularies, and classroom pacing.
- **Mandatory 536-Text Upfront Authoring Requirement:** Rejected under D-29; creates an unnecessary launch blocker. Incremental publishing delivers immediate value.
- **Monolithic Artisan Commands with Inline Business Logic:** Rejected under D-32; embedding domain logic directly in CLI commands forces a total rewrite when building the web front end. Thin CLI adapters calling reusable application services ensure 100% web reusability.
- **100% Manual Admin Publishing:** Rejected under D-36; forces unnecessary administrative overhead on passages that flawlessly satisfy all deterministic and CEFR constraints.
- **LLM Self-Publishing Override:** Rejected under D-33 & D-36; LLMs cannot be trusted to independently certify formal C-Test structural compliance or override programmatic validators.
- **Blade-First Admin Interface:** Rejected under D-32; building web forms before validating core gapping and scoring logic wastes effort. CLI-first proves the domain model.
- **SQLite as Production Database:** Rejected under D-31; MySQL provides standard enterprise relational persistence, concurrency, and json querying.
- **Hardcoded Single LLM Provider:** Rejected under D-35; API terms, rate limits, and pricing evolve rapidly. A clean swappable driver (`LlmClientInterface`) protects against lock-in.
- **Next.js / Node.js Framework:** Rejected under D-24 in favor of Laravel.
- **Immediate Free-Tier Hosting Commitment:** Rejected under D-25; deferred to avoid host-specific constraints during development.
- **Runtime AI Generation of Tests:** Rejected under D-16, D-22, and D-33; runtime generation cannot guarantee 100% deterministic validity or sub-second latency.

---

## Assumptions

- **A-39 [Free Tier Feasibility]:** Free-tier LLM APIs (Gemini 2.0/2.5 Flash, Groq Llama 3.3 70B) provide sufficient rate limits and German grammatical accuracy for CLI batch drafting during development, subject to Groq's daily token limit (100k TPD).
- **A-40 [MySQL Portability]:** Using standard Laravel Eloquent conventions with MySQL ensures zero platform lock-in, permitting local MySQL, containerized Docker, or managed cloud DBs.
- **A-41 [Prototype Adequacy]:** A 12-text prototype spanning 2 curricula (Sovereign A1 and Netzwerk Neu A1) is sufficient to validate all 9 steps of the architectural lifecycle.
- **A-42 [Diagnostic Validity]:** Pre-tagging gaps during content creation and evaluating errors across $\ge 5$ attempts reliably isolates grammatical weaknesses without runtime AI analysis.

---

## Open Questions

- **OQ-07 [Priority 1]:** Final LLM Provider Selection: Based on the comparative evaluation of Google Gemini API (1,500 RPD, 1M context, native JSON schema) vs. Groq (1,000 RPD but 100k TPD cap, strict privacy), which should be configured as the initial primary driver?
- **OQ-08 [Priority 1]:** Relational Schema Approval: Approval of the proposed relational MySQL schema proposal (tables, foreign keys, indexes, versioning, audit trail, draft separation) prior to generating migrations (D-31).
- **OQ-09 [Priority 2]:** Shared Service & CLI Command Finalization: Approval of the application service boundaries and thin Artisan command signatures (`ctest:passage:create`, `ctest:passage:review`, `ctest:passage:publish`) (D-32).

---

## Recommendations

1. **Implement Reusable Application Services First (R-50):** Encapsulate all generation, validation, review, publishing, and scoring logic in domain service classes before wiring CLI commands or web controllers (D-32).
2. **Review & Approve Schema Before Migration Creation (R-51):** Review the submitted comprehensive schema proposal covering independent curricula, versioned passages, gaps, attempts, and audit logs (D-31).
3. **Configure Gemini Flash as Default Driver with Groq Fallback (R-52):** Use Gemini 2.0/2.5 Flash for high-volume batch generation and critique (1,500 RPD with no daily token throttle) while supporting Groq as an alternate privacy-first driver behind `LlmClientInterface` (D-35).
4. **Deploy Automatic Publishing with Exception Router (R-53):** Enable auto-publishing when all deterministic checks pass; route exceptions (repeated failures, unresolved critique flags, ambiguous completions) to admin review queue (D-36).
