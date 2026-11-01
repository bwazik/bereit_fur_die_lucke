# Phase 3 — Technical Approaches

## Findings

### Requirement summary (from research phases)

Before comparing architectures, the key technical requirements derived from the README and research phases 1–2E:

**Content structure.** 12 stages + Bridge, 3 sets per stage, 3 tiers per set (different texts), wildcards, review blocks (2 full + 2 micro C-Tests), stage tests, milestone exams. Each text has metadata: stage, set, tier, grammar topics, vocabulary ceiling level, gap positions with category tags (P-01), correct completions, per-gap explanations. Total content: roughly 150–200 authored texts at launch.

**Deterministic gap engine.** The deletion algorithm (§6.1) must be implemented as code, never delegated to an LM (§8.6). Given a solved text, gap positions, truncation, and scoring are fully deterministic. This is the hardest technical constraint: the gap engine is the authoritative source for every exercise's structure.

**Content pipeline.** Texts are authored with LM assistance → gap engine processes them → automated validation checks (ceiling, uniqueness, gap count, word count, protected elements) → human review → approved content enters the exercise pool (D-22, D-23). This is a build-time pipeline, not a runtime process.

**User state.** Per-learner: current stage, tier completion per set, per-gap attempt records with category tags, error category accumulations, stage test pass/fail history, wildcard personal word lists, retest scheduling. This must persist across sessions and devices.

**Multiple modes.** Learning mode (Guided/Independent/Exam tiers), stage tests, milestone exams, exam simulation (75-gap and 160-gap profiles from E-02), wildcard practice. All modes use the same C-Test format and content structure — they differ in timer behaviour, hint visibility, and text selection logic.

**Scoring integrity.** Binary, case-exact scoring must never change silently. If the scoring algorithm is modified, tests must fail. The gap engine and scorer should be covered by deterministic unit tests with known inputs and expected outputs.

---

### Architecture Option A: Next.js (App Router) + Supabase — Full-stack hybrid

**How it works.** Next.js on Vercel serves the UI. Exercise content is pre-generated as structured JSON during a build-time content pipeline and deployed as static assets or stored in Supabase. The gap engine runs in the content pipeline (Node.js script) at authoring time. Supabase provides authentication, user progress storage (Postgres + RLS), and the exercise content database. The client fetches exercises via Supabase queries or static JSON, runs the timer and input logic client-side, and submits answers to a serverless function or Supabase edge function for scoring.

**Content flow.** Author writes solved text → gap engine (Node.js CLI) produces structured JSON (gaps, correct answers, metadata, category tags) → JSON schema validation → human review → approved JSON uploaded to Supabase or committed to repo as static content.

**Scoring.** Server-side scoring via Supabase edge function or Next.js API route. The scorer receives the learner's answers and the exercise ID, loads the correct answers from the database, and returns per-gap binary results. Client-side scoring is also possible for immediate feedback (the correct answers are already in the JSON), but the server-side record is authoritative.

| Dimension | Assessment |
|-----------|-----------|
| Complexity | Medium. Next.js App Router has a learning curve (Server Components, caching). Supabase abstracts most backend work. |
| Cost | $0 on free tiers. Supabase free: 500 MB DB, 50K MAU, 5 GB egress. Vercel free: 100 GB bandwidth, 1M function invocations. Our content (~200 texts × ~2 KB JSON = ~400 KB) and user data (lightweight attempt records) will stay well within limits for hundreds of learners. |
| Maintainability | Good. Single codebase (TypeScript). Supabase handles auth, DB, and RLS. Next.js handles UI and routing. |
| Fit for project | Strong. Supports all requirements: static content delivery, user state persistence, server-side scoring, responsive UI. The gap engine runs offline as a build tool. |
| Fit for owner | Strong. Owner has Next.js and Supabase experience. This is the owner's stated hosting preference (Vercel + Supabase). |

**Risks.** Supabase free tier pauses after 1 week of inactivity — problematic if learners return after a break. Workaround: a simple health-check ping or upgrade to Pro ($25/month) when the project has active users.

### Architecture Option B: Static site (Astro/Vite) + client-side only — No backend

**How it works.** All exercise content is pre-generated JSON, deployed as static files on Vercel's CDN. No database, no authentication, no server-side code. The gap engine runs at build time. All scoring, progress tracking, and exercise selection happen in the browser using localStorage or IndexedDB. No user accounts.

**Content flow.** Same as Option A's pipeline, but output JSON files are committed to the repo and served as static assets. Exercise selection logic (spiral review, error-driven targeting) runs client-side.

| Dimension | Assessment |
|-----------|-----------|
| Complexity | Low. No backend, no auth, no database queries, no RLS policies. |
| Cost | $0 permanently. Static files on Vercel CDN. No database to pause. |
| Maintainability | Simple codebase, but client-side progress logic can become complex as features grow. No server-side fallback. |
| Fit for project | Partial. Handles content delivery and exercise interaction well. Fails on: cross-device sync (localStorage is device-bound), data durability (clearing browser data loses all progress), and any future multi-user or teacher features. Error accumulation data (P-02) is lost if the learner switches browsers. |
| Fit for owner | Partial. Simpler to build initially, but limits future growth. No server-side scoring authority — learners could inspect correct answers in JSON. |

**Risks.** Progress loss is the critical flaw. For a serious learning platform (D-19), learners must be able to trust that their progress persists. localStorage is fragile.

### Architecture Option C: Next.js + Supabase — Content-as-data (database-first)

**How it works.** Similar to Option A, but *all* content (texts, gaps, metadata, explanations) lives in Supabase Postgres tables rather than static JSON files. The gap engine is a server-side function that processes texts on upload. Content is managed through an admin interface or Supabase dashboard. Exercises are assembled by querying the database at runtime.

| Dimension | Assessment |
|-----------|-----------|
| Complexity | High. Requires designing a relational schema for stages, sets, tiers, texts, gaps, category tags, explanations, and their relationships. Admin interface for content management adds significant development scope. |
| Cost | Same free-tier constraints as Option A, but database storage is consumed by content + user data. 200 texts with full metadata: still well under 500 MB. |
| Maintainability | Better for content updates (change a text in the DB without redeploying). Worse for content integrity (database mutations can break exercises if validation is not enforced at the DB level). |
| Fit for project | Strong on flexibility, but over-engineered for a solo developer with ~200 texts at launch. The content pipeline already produces validated JSON — putting it in a database adds a layer without clear benefit until the content volume grows significantly. |
| Fit for owner | Medium. Stronger Laravel experience might make a database-first approach feel natural, but the admin interface development cost is high for a solo project. |

### Architecture Option D: Hybrid — Static content + Supabase for user state only

**How it works.** A pragmatic middle ground: exercise content is pre-generated JSON deployed as static assets (like Option B), but Supabase provides authentication and user progress storage (like Option A). The client loads exercises from static JSON (fast, cacheable, no DB query needed) and writes attempt records to Supabase. The gap engine runs at build time. Scoring can be client-side (correct answers are in the JSON) with an optional server-side verification layer.

**Content flow.** Gap engine produces JSON → schema validation → human review → JSON committed to repo → deployed as static assets on Vercel CDN. User signs in via Supabase Auth → attempts are recorded in Supabase Postgres → error accumulations and progress are computed from stored attempts.

| Dimension | Assessment |
|-----------|-----------|
| Complexity | Low-medium. Static content eliminates content-serving complexity. Supabase handles only auth and user data. |
| Cost | $0. Static content from CDN (no DB reads for exercises). Supabase handles only user data (tiny). |
| Maintainability | Content updates require a redeploy (change JSON, push, Vercel rebuilds). But content changes are infrequent and reviewed — this is a feature, not a bug (prevents silent content mutation). |
| Fit for project | Strong. Covers all requirements. Static content is fast, cacheable, and inspectable. User state persists across devices via Supabase. Content integrity is guaranteed by the build pipeline. |
| Fit for owner | Strong. Minimises backend complexity while providing real user accounts and data persistence. |

**Risks.** Correct answers are in the static JSON — a determined learner could inspect them. Mitigation: this is a learning platform, not a proctored exam. Cheating on practice exercises harms only the cheater. Exam simulation mode could use server-side scoring if needed later.

---

### Architecture Option E: Laravel + MySQL on InfinityFree — Traditional full-stack PHP

**How it works.** Laravel runs as a traditional MVC backend on InfinityFree's Apache/PHP/MySQL shared hosting. Laravel routes HTTP requests, renders views (Blade templates with Alpine.js or Vanilla JS for interactivity), handles authentication via Laravel Breeze or custom session auth, and persists learner progress to MySQL via Eloquent ORM. 

**Content flow and storage.** Even in a Laravel architecture, exercise content should **remain pre-generated static JSON files** (stored in `resources/content/` or `storage/app/content/` and versioned in Git), rather than living in relational MySQL tables. Storing texts and gaps in MySQL would require an admin UI, complex relational seeders, and risk accidental database mutations that violate the deterministic deletion algorithm (§6.1, §8.6). Loading static JSON files from disk inside Laravel controllers is fast, cacheable (via Laravel's cache or OPCache), and guarantees that content integrity is enforced at authoring time.

**Deterministic gap engine in PHP.** The deletion algorithm (§6.1) can be implemented in PHP as a custom Artisan command (e.g., `php artisan ctest:generate`). Like the TypeScript CLI in Option D, this tool must run **locally at authoring time**, never as a dynamic runtime service on InfinityFree. Running the gap engine locally allows full PHPUnit test coverage with snapshot assertions, ensuring the algorithm cannot drift.

**InfinityFree hosting characteristics and operational constraints.** InfinityFree provides free cPanel-based shared hosting (Apache 2.4, PHP 8.x, MySQL 5.7/8.0). Evaluating its constraints against our project requirements:

1. *No SSH or terminal access.* You cannot run `composer install`, `php artisan migrate`, `php artisan config:cache`, or `npm run build` on the server. Deployment requires running Composer and Vite locally (`composer install --no-dev`, `npm run build`) and uploading the entire `vendor/` and `public/build/` directories via FTP or cPanel File Manager.
2. *Document root mismatch and security risks.* Laravel requires the web root to be the `public/` directory. InfinityFree enforces `htdocs/` as the public web root. Forcing Laravel into `htdocs/` requires either rewriting via `.htaccess` in the root or placing all non-public Laravel core files one level above `htdocs/`. If misconfigured or if Apache's rewrite module misbehaves, sensitive files—including `.env` (containing database credentials and the application encryption key)—can be exposed as plaintext to the public internet.
3. *File and inode limits.* InfinityFree enforces an inode limit (typically 30,000 to 50,000 files). A standard Laravel 10/11 application with its production `vendor/` directory and framework files easily consumes 10,000 to 18,000 inodes immediately—taking 30% to 60% of the entire account's file allowance before any uploads or logs exist.
4. *Anti-bot security interstitial (AES JavaScript challenge).* InfinityFree injects a proprietary client-side JavaScript challenge on incoming HTTP requests to block bots. This challenge sets a cookie in regular browser page visits, but it **frequently blocks or corrupts asynchronous AJAX / `fetch()` requests** made by client-side JavaScript. In an interactive exercise where gap inputs, auto-save state, and timer submissions rely on background `fetch()` calls to a Laravel API route, this interstitial can cause silent network failures, lost answers, and broken sessions.
5. *Execution and CPU limits.* Scripts have a hard timeout (20–30s) and strict daily CPU quotas. Exceeding CPU quotas triggers an automatic, unappealable 24-hour account suspension. While our traffic volume is low, shared hosting "bad neighbor" effects and search crawler hits can trigger sudden CPU spikes.
6. *No background workers or daemon queues.* Laravel queues (`queue:work`) cannot run as background daemons. Background processing (e.g., recalculating error aggregates, asynchronous logging) must either be executed synchronously within the HTTP request lifecycle or triggered via third-party web crons hitting an HTTP endpoint.
7. *Database migration hurdles.* Without CLI access, database schema updates cannot be run via `php artisan migrate`. Migrations must be run via manual SQL exports imported into phpMyAdmin, or via a custom, password-protected web route that invokes `Artisan::call('migrate')`. Both methods are error-prone and introduce maintenance friction.

| Dimension | Assessment |
|-----------|-----------|
| Complexity | High operational complexity. While Laravel development itself is well-understood, deploying and running Laravel on free shared hosting without SSH/Composer requires cumbersome manual FTP syncs, custom `.htaccess` hacks, and manual database management. |
| Cost | $0. Free hosting and free MySQL on InfinityFree. |
| Maintainability | Fragile. Every code change requires local builds and manual FTP diffing. Framework or package upgrades that add files risk hitting the 30k inode ceiling. Database schema changes require phpMyAdmin imports. |
| Fit for project | Questionable. The framework (Laravel) is fully capable of supporting the data model (attempts, P-02 category accumulations, user accounts). However, the hosting environment (InfinityFree) introduces severe risks: the anti-bot JavaScript interstitial threatens interactive AJAX gap submission; document root quirks endanger `.env` security; and shared-server downtime threatens timed exam sessions. |
| Fit for owner | Mixed. The owner is highly proficient with Laravel, which speeds up initial backend and database development. However, maintaining a modern Laravel app on restricted cPanel shared hosting without SSH creates constant operational friction that detracts from content creation and pedagogical refinement. |

**Option E-Alt: Laravel + PostgreSQL/MySQL on a modern PaaS / Low-cost host.** If Laravel is the owner's preferred framework, hosting it on a modern platform (e.g., free/hobby tiers on Render, Railway, or Fly.io; or a low-cost VPS such as Hetzner Cloud for ~€3.50/month with Coolify or Laravel Forge) completely eliminates InfinityFree's blockers:
- Git-push deployments with automated `composer install` and `php artisan migrate`.
- Standard web root isolation (zero risk of `.env` exposure).
- Full CLI access and automated background queues.
- No inode limits, no anti-bot JavaScript interstitials breaking AJAX requests.
- High uptime and stable performance.

---

### Comparative evaluation of architecture options (Options A–E)

| Evaluation Criterion | Option A: Next.js + Supabase (Full-Stack) | Option B: Static Site (Astro/Vite, Local-only) | Option C: Next.js + Supabase (DB-First Content) | Option D: Hybrid (Static JSON + Supabase State) | Option E: Laravel + MySQL on InfinityFree | Option E-Alt: Laravel on Modern PaaS / VPS |
|----------------------|-------------------------------------------|------------------------------------------------|-------------------------------------------------|-------------------------------------------------|-------------------------------------------|---------------------------------------------|
| **Setup & Maintenance** | Medium (Next.js App Router, Supabase RLS) | Low (pure static site, no backend) | High (relational content schema + admin UI) | Low-Medium (clean separation of content & state) | High (manual FTP, `.htaccess` hacks, phpMyAdmin) | Low-Medium (standard Laravel ecosystem + Git CI/CD) |
| **Hosting Cost** | $0 (Vercel free + Supabase free) | $0 (Vercel/Cloudflare CDN free) | $0 (within free tiers) | $0 (Vercel CDN + Supabase free tier) | $0 (InfinityFree free tier) | $0 (Render/Railway free tiers) or ~€3.50/mo (VPS) |
| **Developer Experience (Owner)** | Strong (Next.js / Supabase familiarity) | Good (simple frontend, but lacks server) | Moderate (over-engineered content admin) | Strong (frictionless Git deploys + managed auth) | Frustrating (no SSH/Composer, manual FTP sync) | Excellent (native Laravel tooling, Artisan, migrations) |
| **Content Integrity** | High (build-time pipeline, static assets) | High (JSON committed to Git) | Medium (DB mutations could bypass engine rules) | High (pre-generated JSON on immutable CDN) | High (if kept as static JSON in repo) | High (if kept as static JSON in repo) |
| **Educational Features (Timers, P-02, Wildcards)** | Full support (client timers + serverless persistence) | Limited (localStorage only; lost on device switch) | Full support (relational DB queries) | Full support (fast CDN delivery + durable attempt logs) | Full support logically, but threatened by AJAX issues | Full support (robust relational modeling in Eloquent) |
| **Reliability & Security** | High (global CDN + enterprise-grade Supabase) | High (static CDN uptime >99.9%) | High (Vercel + Supabase managed infrastructure) | High (CDN resilience + isolated user DB) | Low (anti-bot AJAX blocks, `.env` leak risk, downtime) | High (standard isolated containers, SSL, Git CI) |
| **Growth & Migration** | Seamless (scale serverless or move to self-hosted) | Difficult (requires building backend from scratch) | Good (data already in Postgres) | Excellent (modular: static files can move anywhere) | Poor (bound to cPanel quirks; migration required early) | Excellent (standard container or VPS; easy to scale) |

---

### Technical topics

**T-01 Data representation.** Stages, texts, and gaps should be represented as a hierarchy of JSON files: `stages/[stage-id]/sets/[set-id]/tiers/[tier-id].json`. Each tier JSON contains: text metadata (stage, set, tier, word count, gap count, timer duration), the intact first sentence, the gap list (position, stub, correct completion, category tag, explanation), and the full solved text (for review display). This structure is generated by the gap engine from the authored solved text. Regardless of whether the backend is Next.js, Laravel, or a static site, storing exercise content in static JSON files in the Git repository preserves content immutability, zero-query delivery, and effortless diffing.

**T-02 Deletion algorithm preservation.** The gap engine must implement §6.1 exactly: word numbering, protected-element handling, compound-word rules, truncation formula (`floor(L/2)`). It can be implemented in TypeScript (for Node.js CLI) or in PHP (as an Artisan CLI command `php artisan ctest:generate`). A comprehensive test suite with known inputs and expected outputs (including edge cases: 1-letter words, compounds with Fugenlaute, protected proper names adjacent to gapped words) ensures the algorithm cannot change without test failures. The engine must remain a build-time tool executed by the author, never a runtime service invoked by learners.

**T-03 Content validation pipeline.** Before any text enters the exercise pool, automated checks must verify: (a) gap count matches expected range for the tier; (b) word count matches stage specification; (c) every vocabulary item is within the cumulative ceiling for the stage; (d) every stub has exactly one valid completion in context (uniqueness rule — this is the hardest check and may require human verification); (e) every gap has a category tag from the P-01 taxonomy; (f) JSON schema validation passes. Checks (a)–(c) and (e)–(f) are fully automatable. Check (d) is partially automatable (can flag suspicious cases) but requires human judgement.

**T-04 Timer and session recovery.** Timers run client-side (browser `performance.now()` or `setInterval`). For Exam tier and stage tests, the timer is authoritative: when it expires, the exercise is auto-submitted with whatever gaps are filled. For session recovery (browser crash, network loss), the client periodically saves gap state to localStorage (every keystroke or every few seconds) and, less frequently, to the server (every 30 seconds or on explicit save). On reload, the client checks localStorage first, then the server (Supabase or Laravel API), and resumes from the most recent state.

**T-05 Answer persistence and scoring.** On submission, the client sends the full answer set (gap ID + learner answer for each gap) to the backend. Scoring is computed client-side for immediate display (comparing against the static JSON's correct answers) and recorded server-side as the authoritative record. Each attempt record includes: user ID, exercise ID, timestamp, per-gap answers, per-gap binary scores, total score, time taken. In Supabase (Postgres) or Laravel (MySQL), this raw data feeds the P-02 error accumulation queries.

**T-06 Spiral review implementation.** The review block selection logic (§9) is a rule-based algorithm that runs client-side or server-side: given the learner's current stage, their error accumulation data (P-02), and the available text pool, it selects (a) 2 full review texts from earlier stages (oldest-first rotation), (b) 1 micro C-Test targeting the highest-evidence error category from P-02, and (c) 1 micro C-Test from the spiral's default rotation. This is explicit rules, not ML.

**T-07 Responsive and accessible UI.** Server-rendered structure with client-side interactivity (Next.js React components or Laravel Blade + Alpine.js/Vanilla JS). Inline gap inputs following DOM order for Tab navigation. Persistent ä/ö/ü/ß toolbar. Autocorrect disabled. WCAG AA compliance: ARIA labels on gap inputs, visible focus states, colour + icon for correct/incorrect, minimum touch targets (44×44pt). Responsive layout for mobile with auto-scroll on input focus.

**T-08 Testing scoring and educational rules.** The gap engine and scorer must have deterministic unit tests: given input text X, the engine must produce gap list Y with correct answers Z. These tests live in the repo, run in CI, and fail the build if the algorithm changes. Snapshot tests on a representative set of authored texts catch unintended regressions.

**T-10 Ingestion architecture for owner-provided vocabulary PDFs.** The owner provides vocabulary source materials primarily as PDF glossary files from the *Menschen* series (e.g., Hueber *Menschen* A1 Glossar) per D-26. To convert these documents into a machine-readable, canonical vocabulary dataset:
- *Provenance tracking:* Every imported entry must record source metadata: source URL or filename, textbook level (A1, A2), edition/version, import timestamp, parser version, and verification status.
- *Extraction methodology:* Compare extraction options:
  - `pdftotext -layout` (Poppler CLI): Highly reliable for columnar layouts, preserves German umlauts (`ä, ö, ü, ß`), but requires a local binary installation.
  - `smalot/pdfparser` (Native PHP / Composer package): Runs within Laravel without external CLI dependencies; extracts text streams, but complex multi-column wraps can interleave dictionary columns.
  - Python `pdfplumber` / `pypdf`: Advanced spatial table extraction, but introduces an additional runtime dependency.
- *OCR and scanned pages:* Standard publisher PDFs (such as Hueber's official glossaries) use embedded vector text and do not require OCR. However, the ingestion script must inspect each page: if text stream length is near zero, flag the page as a raster scan requiring OCR (e.g. Tesseract) and halt automated ingestion.
- *Anomaly flagging and review:* The extraction script must not guess missing data. It must parse entries into stubs, articles (`der/die/das`), plural forms, and translations, and flag anomalies for human review:
  - Missing or ambiguous gender/part-of-speech markers.
  - Irregular line breaks or severed hyphenated compounds.
  - Non-standard formatting or translation gaps.
- *Canonical dataset storage:* Reviewed and validated entries are saved to version-controlled JSON or YAML files in `resources/curriculum/vocabulary/` (e.g. `menschen_a1_vocabulary.json`). Vocabulary items are linked to stages $1 \dots 12$ based strictly on the textbook lesson mapping (4 lessons per stage per §5.1).

**T-11 Distinct grammar curriculum mapping.** The vocabulary glossary (D-26) is strictly a lexical source and does *not* specify the grammatical progression. A separate curriculum mapping process is required:
- Grammar topics from *Menschen* A1 and A2 must be extracted from chapter tables of contents and syllabus guides, then mapped explicitly to Stages 1–12 and the B1 Bridge.
- Each stage must define allowed grammatical structures (e.g., Stage 1: present tense regular verbs, nominative case, personal pronouns; Stage 4: accusative case, modal verbs *können/müssen*).
- The content validation pipeline (T-03) must check authored texts against two independent, reviewed datasets: the cumulative vocabulary list (stages $1 \dots N$) and the cumulative grammar rule set (stages $1 \dots N$).

**T-12 Portable Laravel application architecture with MySQL and Artisan CLI Studio.** With Laravel confirmed as the application framework (D-24), hosting deferred (D-25), MySQL confirmed as the database (D-31), and the Admin Studio confirmed as CLI-first (D-32):
- *Application role:* Laravel serves the web interface, manages authentication, records attempt histories, tracks granular grammatical errors (D-30), and executes the spiral review and D-27 remediation scheduling logic.
- *Content storage (D-31):* Curricula, stages, vocabulary glossaries, passages, gaps, and error tags are stored in relational MySQL tables, enabling dynamic querying, curriculum-scoped filtering, and personalized assessment assembly. Master vocabulary files and seed templates remain version-controlled in Git.
- *Initial Admin Studio (D-32):* Initial content authoring, generation, validation, and publishing are executed via custom Laravel Artisan CLI commands (e.g. `php artisan ctest:generate-drafts`, `php artisan ctest:validate`, `php artisan ctest:publish`), validating domain logic before web interfaces are built.
- *Hosting portability:* Built using standard, portable Laravel conventions, standard `.env` configuration, and portable MySQL migrations, ensuring deployment flexibility without cloud lock-in.

**T-13 Independent curricula architecture with shared technical engines (D-28).** The platform supports multiple independent curricula (*Platform Sovereign*, *Netzwerk Neu*, *Menschen*, etc.):
- *Complete curriculum isolation:* Every curriculum is an independent educational path with its own database-scoped lesson sequence, vocabulary glossary, cumulative grammar ceiling, practice sets, stage tests, and progression records. Content and vocabulary from one curriculum never leak into another.
- *Shared technical infrastructure:* Curricula share common, reusable software components: the deterministic C-Test gap deletion engine (§6.1), the binary scoring engine, countdown timers, the automated validation suite, and the diagnostic aggregation logic.
- *Universal linguistic reference taxonomy:* A shared linguistic taxonomy (e.g., `ADJ.DECL.DAT.NEUT`, `VERB.CONJ.PRES.IRR`) provides a consistent diagnostic standard for error accumulation and analytics across all curricula without coupling their lesson order.

**T-14 LLM-powered content factory with deterministic guardrails & publishing policy (D-33, D-36).** Content creation is an interactive pipeline between the administrator, an LLM, and deterministic code:
- *LLM role:* Generates candidate passages, proposes gap-level linguistic metadata, critiques coherence, and assists in revisions.
- *Deterministic guardrails:* Deterministic code strictly validates §6.1 deletion rules, word count limits, sentence 1 integrity, cumulative vocabulary and grammar ceilings, stub uniqueness, and binary scoring. An LLM recommendation is never treated as a passing validation.
- *Publishing Policy (D-36):* Content that passes all deterministic checks and presents no exceptions is published automatically. Candidates with unresolved linguistic concerns, repeated validation failures, ambiguous stubs, or low diagnostic confidence are routed to the administrator for review. Bounded correction attempts are enforced via a configurable retry limit.
- *Audit trail & immutable versioning:* Preserves complete audit history of models, prompts, critiques, diffs, and validation outputs. Published passages and learner attempts remain historically immutable; edits spawn a new version tag (e.g. `v2`).

---

## Decisions

- **D-24** [CONFIRMED] **Application Framework: Laravel.** Standard Laravel conventions and PHP will be used for application architecture.
- **D-25** [CONFIRMED] **Hosting Decision Deferred.** Hosting provider and deployment plan will be selected after core development is complete; application designed for portability.
- **D-26** [CONFIRMED & EXPANDED] **Canonical Vocabulary Sources.** Publisher PDF glossaries (*Menschen*, *Netzwerk Neu*, etc.) imported per curriculum into canonical datasets.
- **D-27** [CONFIRMED] **Stage Test Failure, Remediation, and Mastery Gate.** Hard 80% pass mark; failure leads to targeted remedial test followed by unseen transfer test before unlocking next stage.
- **D-28** [CONFIRMED] **Independent Textbook Learning Paths.** Every curriculum has its own database-isolated sequence, lessons, vocabulary boundaries, and assessments. Shared common technical engines and shared linguistic taxonomy.
- **D-29** [CONFIRMED] **Dynamic Incremental Publishing.** 39-stage, ~536-text blueprint is a long-term planning target. Admins create, populate, and publish stages dynamically. Incomplete stages are gated from learners.
- **D-30** [CONFIRMED] **Granular Gap-Level Linguistic Diagnostics.** Hierarchical metadata (domain, rule, subrule, linguistic context, expected solution). Clear distinction between target feature, observed mistake, and inferred weakness.
- **D-31** [CONFIRMED] **Database Engine: MySQL (Schema Review Checkpoint).** MySQL confirmed for persistent storage. The comprehensive relational schema proposal must be formally reviewed and approved before migrations are written or executed.
- **D-32** [CONFIRMED] **Initial Admin Studio: CLI First with Reusable Services.** Admin interface is built as a Laravel Artisan CLI suite (`ctest:passage:create`, `ctest:passage:review`, `ctest:passage:publish`). Artisan commands are thin adapters that delegate all domain logic to reusable application services (`PassageGenerationService`, `PassageValidationService`, `PassagePublishingService`, `AttemptExecutionService`, `DiagnosticsService`). When the web front end is added, controllers call these exact same services, preventing code duplication.
- **D-33** [CONFIRMED] **LLM Integration in Content Factory.** LLM active in passage drafting, metadata proposal, critique, and revision; deterministic software strictly validates §6.1 rules, ceilings, uniqueness, and scoring.
- **D-34** [CONFIRMED] **Prototype-First Development Scope.** Lean vertical prototype: Platform Sovereign A1 (Stages 1 & 2) and *Netzwerk Neu* A1 (Kapitel 1), total ~12 texts, verifying the full 9-step workflow.
- **D-35** [CONFIRMED] **LLM Dual-Provider Switching & Fallback (Gemini + xAI Grok).** Provider abstraction `LlmClientInterface` supports Google Gemini API and xAI Grok API (with Groq as optional third provider). Automatic fallback on HTTP 429, quota exhaustion, or 5xx retryable availability errors with bounded backoff and normalized schema handling.
- **D-36** [CONFIRMED] **Publishing Policy: Automatic by Default, Administrative Review for Exceptions.** Automatic publication for fully compliant candidates; administrative routing for exceptions (repeated validation failures, ambiguous stubs, unresolved critique flags). Full audit trail preserved; published versions immutable.
- **D-37** [CONFIRMED] **Frontend Architecture: Laravel Livewire Starter Kit with Flux UI.** Initial admin and learner interfaces are implemented directly in Livewire using Flux UI components and Tailwind CSS v4, calling reusable application services (`PassageGenerationService`, `PassageValidationService`, etc.) to prevent duplicate logic. Artisan CLI tools remain for testing, automation, and seeding.

---

## Assumptions

- **A-31** [SUPERSEDED] ~~Option D (static content on Vercel CDN + Supabase) provides the cleanest architecture.~~ *Superseded by D-24 (Laravel) and D-31 (MySQL).*
- **A-32** [DESIGN HYPOTHESIS] Client-side scoring from pre-compiled JSON is acceptable for learning; server-side deterministic scoring validates high-stakes exams.
- **A-33** [INTERPRETATION] The gap engine is a local build-time Artisan CLI tool (`php artisan ctest:generate`), not an unreviewed runtime service.
- **A-34** [DESIGN HYPOTHESIS] Portable Laravel application allows deployment to standard VPS or containerized environments when hosting is decided (D-25).
- **A-35** [SUPERSEDED] ~~Deploy Laravel to Render/Railway or VPS.~~ *Superseded by D-25 (hosting deferred).*
- **A-36** [TECHNICAL FEASIBILITY] Publisher glossary PDFs contain digitally encoded vector text extractable via standard tools (`pdftotext` or PHP parser).
- **A-37** [CURRICULUM SPECIFICATION] Grammar ceilings require structured curriculum maps linking lesson grammar points to stages independently of vocabulary.
- **A-38** [FINITE INVENTORY BOUNDARY] A static pre-authored content library requires an operational limit (cycle cap or study reset) to prevent inventory exhaustion during repeated test failures under D-27.
- **A-39** [FREE TIER FEASIBILITY] Free-tier LLM APIs (Gemini 2.0/2.5 Flash, Groq Llama 3.3 70B) provide sufficient rate limits and German grammatical accuracy for CLI batch drafting, subject to Groq's daily token limit (100k TPD).
- **A-40** [MYSQL PORTABILITY] Using standard Laravel Eloquent conventions with MySQL ensures zero platform lock-in.
- **A-41** [PROTOTYPE ADEQUACY] A 12-text prototype spanning 2 curricula (Sovereign A1 and Netzwerk Neu A1) is sufficient to validate all 9 steps of the architectural lifecycle.
- **A-42** [DIAGNOSTIC VALIDITY] Pre-tagging gaps during content creation and evaluating errors across $\ge 5$ attempts reliably isolates grammatical weaknesses without runtime AI analysis.

---

## Open questions

- **Q-35** [RESOLVED] Content pipeline implemented via local Artisan commands (`php artisan ctest:*`).
- **Q-36** [RESOLVED] The gap engine accepts clean plain text with punctuation; deterministic code splits sentences, detects protected elements, and applies §6.1 deletion rules.
- **Q-37** How should the uniqueness rule (§8.4) be enforced technically? Options: (a) automated dictionary lookup checking if any other German word matches stub + gap pattern; (b) human review; (c) hybrid automated check + author sign-off.
- **Q-38** [SUPERSEDED / RESOLVED] ~~Framework selection between Laravel and Next.js.~~ *Resolved by D-24.*
- **Q-39** [RESOLVED] Initial admin studio is CLI-first (D-32); web interfaces deferred until the core domain is validated.
- **Q-40** Which PDF extraction toolchain is most practical for the developer environment: native PHP package (`smalot/pdfparser`) vs. external Poppler (`pdftotext -layout`)?
- **Q-41** What source format will the owner use to provide the authoritative grammar curriculum mapping for *Menschen* and *Netzwerk Neu* lessons?
- **OQ-07** [PENDING COMPARISON] Free-tier LLM Provider Selection: Final driver selection between Google Gemini API (1,500 RPD, 1M context, native JSON schema) and Groq (1,000 RPD, 100k TPD cap, strict privacy) behind `LlmClientInterface`.
- **OQ-08** [PENDING APPROVAL] Relational Schema Approval: Review and approval of the comprehensive MySQL schema proposal prior to generating migrations.
- **OQ-09** [PENDING APPROVAL] CLI Command & Service Architecture: Review and approval of the shared application service boundaries and thin Artisan command signatures.

---

## Recommendations

- **R-38** [SUPERSEDED] ~~Architecture Option D is the overall recommended architecture.~~ *Superseded by D-24 (Laravel) and D-31 (MySQL).*
- **R-39** [FIRST VERSION] Build the gap engine as a **local Laravel Artisan CLI tool** (`php artisan ctest:generate`) that reads solved texts, applies the §6.1 deletion algorithm, and outputs validated data with PHPUnit snapshot tests.
- **R-40** [FIRST VERSION] Enforce structural and ceiling validation programmatically before any text can be approved or published.
- **R-41** [FIRST VERSION] Store per-gap attempt records in MySQL (user ID, passage ID, gap ID, learner answer, binary score, grammar node ID, timestamp). Compute error accumulations from this raw data (D-30).
- **R-42** [FIRST VERSION] Implement scoring as a **pure deterministic function** with snapshot tests on known inputs.
- **R-43** [SUPERSEDED / RECONCILED] ~~Do not build an admin interface in the first version.~~ *Reconciled with D-32: Build a CLI-first Admin Studio via thin Artisan commands calling shared application services.*
- **R-44** [SUPERSEDED] ~~Deploy Laravel to Render/Railway or VPS.~~ *Superseded by D-25.*
- **R-45** [SUPERSEDED] ~~Do not store C-Test texts and gaps in database tables.~~ *Superseded by D-31: Store curricula, stages, passages, and gaps in MySQL to enable dynamic curriculum creation, independent textbook scoping, and diagnostic queries.*
- **R-46** [CONFIRMED ARCHITECTURE] **Portable Laravel Application Architecture with MySQL.** Build adhering strictly to standard Laravel conventions with MySQL database persistence (D-24, D-31).
- **R-47** [FIRST VERSION] **PDF Vocabulary Ingestion Pipeline.** Develop dedicated Artisan import command (`php artisan vocab:import-pdf`) to process publisher PDF glossaries into `curriculum_vocabularies` (D-26).
- **R-48** [FIRST VERSION] **Independent Grammar Curriculum Specification.** Establish structured YAML/JSON specifications for grammar ceilings mapped to stages, independent of vocabulary glossaries.
- **R-49** [CONFIRMED] **2-Cycle Circuit Breaker for D-27.** Cap automated testing cycles at 2 before requiring an instructional study reset, keeping required test inventory bounded.
- **R-50** [CONFIRMED ARCHITECTURE] **Implement Reusable Application Services.** Build domain logic (`PassageGenerationService`, `PassageValidationService`, `PassagePublishingService`, `AttemptExecutionService`, `DiagnosticsService`) independently of CLI command classes, ensuring 100% reusability by future web controllers (D-32).
- **R-51** [CONFIRMED CHECKPOINT] **Review Schema Before Writing Migrations.** Submit comprehensive MySQL schema specification for owner review before migration execution (D-31).
- **R-52** [FIRST VERSION] **Configure Gemini Flash as Default Driver with Groq Fallback.** Use Gemini 2.0/2.5 Flash for high-volume batch generation and critique (1,500 RPD) while supporting Groq as an alternate privacy-first driver behind `LlmClientInterface` (D-35).
- **R-53** [CONFIRMED] **Deploy Automatic Publishing with Exception Queue.** Enable auto-publishing when all deterministic checks pass; route exceptions (repeated failures, unresolved critique flags, ambiguous completions) to admin review queue (D-36).
