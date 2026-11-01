# Bereit für die Lücke! — A1 → C1 German C-Test Training Platform

**Project specification and knowledge base** · Last updated: 2026-10-29

A staged, exam-simulating German learning and digital C-Test training platform spanning **A1 through C1**, featuring explicit consolidation bridge stages (A2→B1, B1→B2, B2→C1) and supporting first-class independent textbook curricula (*Netzwerk Neu*, *Menschen*, etc.) alongside the platform's sovereign curriculum.

---

## 0. How to read this document

Every statement carries a status, so that decisions are never confused with ideas.

| Tag | Meaning |
|---|---|
| **CONFIRMED** | Explicitly stated or decided by the project owner. |
| **ADOPTED** | Proposed during design work and carried into the approved plan without objection. Treat as current, but changeable. |
| **PROPOSAL** | Suggested, but not yet adopted. |
| **ASSUMPTION** | Inferred from available material; needs verification. |
| **OPEN** | Unresolved question or missing information. |
| **SUPERSEDED** | An earlier decision that was replaced. Kept only to explain reasoning. |

Where a section has no tag, every item in it carries its own tag in the text or table.

---

## 1. Project overview

### 1.1 What it is
An independent, digital German learning and C-Test training platform designed for rigorous language acquisition and authentic exam preparation from **A1 through C1** ([F-01](file:///c:/deutsch/BEREIT%20F%C3%9CR%20DIE%20L%C3%9CCKE/docs/research/01-project-understanding.md#L5-L7)). It provides a **platform-owned sovereign curriculum** (39 stages spanning A1 through C1 with explicit consolidation bridge stages: A2→B1, B1→B2, B2→C1) and supports **independent textbook curricula** (*Netzwerk Neu*, *Menschen*, etc.) as standalone learning paths with their own lesson sequences, glossaries, and grammar progression (D-28) **[CONFIRMED]**. Learners practise the authentic C-Test format (§6.1) with strictly enforced cumulative vocabulary/grammar ceilings, explicit solving strategies, and a gradual increase in difficulty and speed until university entrance exam formats (Studienkolleg, onSET, TestDaF, DSH) are mastered.

### 1.2 The problem
- Public Studienkollegs (preparatory courses in Germany for international applicants) and university language assessments require applicants to pass examinations that rely heavily or exclusively on **C-Tests** (*Lückentests*). **[CONFIRMED]**
- Standard exam formats (e.g. Studienkolleg 75 gaps / 3 texts in 15–20 minutes, onSET 160 gaps / 8 texts in 40 minutes) are scored binarily: a single wrong letter or ending gives zero for that gap. **[CONFIRMED]**
- Existing workbooks (e.g. *Mut zur Lücke! B1* and *B2/C1*) start at intermediate level. Beginners (A1–A2) face a catastrophic floor effect and have no structured way to develop C-Test decoding skills. **[CONFIRMED]**

### 1.3 The goal
**Main goal: comprehensive German language acquisition and authentic exam readiness from A1 through C1, ensuring learners achieve fluent decoding and reach the mastery threshold ($\ge 80\%$) on authentic C-Test exams.** **[CONFIRMED]**

Supporting goals, all **[CONFIRMED]**:
- The material must be **learnful**: it teaches strategies, small-word patterns, inflectional morphology, and provides metalinguistic feedback.
- It must **simulate real exams**, with strict timers and standard exam profiles (Studienkolleg, onSET).
- It must be **interactive** and keyboard-accessible.
- It must support **independent curricula**: textbook paths (*Netzwerk Neu*, *Menschen*) remain separate from the sovereign curriculum (D-28).
- Each stage must **re-include earlier stages** via cumulative spiral review.
- It must enforce **hard mastery gates (D-27)**: failing a stage test triggers targeted full remedial tests and novel unseen transfer tests.
- It must include **unpredictable real-life wildcards** outside the syllabus to develop robust transfer skills.

### 1.4 Target users
- **Primary:** non-native German learners, from absolute beginner (A1) to advanced (C1), who need to pass Studienkolleg entrance exams, onSET, TestDaF, DSH, or master German reading comprehension. **[CONFIRMED]**
- **Secondary:** learners following specific textbooks (*Netzwerk Neu*, *Menschen*) in language institutes who need textbook-aligned C-Test practice. **[CONFIRMED]**
- Institutional tutors and teachers: **OPEN**.

---

## 2. Core concepts and terminology

| Term | Definition |
|---|---|
| **C-Test** | A text in which, after an intact first sentence, the second half of every second word is deleted. The learner restores each damaged word. |
| **Gap / damaged word** | A word that has been truncated. |
| **Stub** | The visible part of a damaged word (for example `Lehr____` shows the stub `Lehr`). |
| **Intact first sentence** | The first sentence of every text, left completely undamaged to give context. |
| **Small words** (function words) | Articles, prepositions, conjunctions, pronouns. Short words whose stubs are 1–2 letters. |
| **Binary scoring** | Each gap scores 1 or 0. Any error, even in the ending only, scores 0. |
| **Ceiling** (cumulative ceiling) | A text in stage N may use only grammar and vocabulary taught in stages 1…N. |
| **Stage** | A block of four *Menschen* lessons. There are 12, plus the B1 Bridge. |
| **Set** | A topic group inside a stage. Each stage has three sets. |
| **Tier** | A difficulty version of a set: Guided, Standard or Exam. |
| **Review block** | Four cumulative C-Tests per stage drawn from earlier stages. |
| **Micro C-Test** | A very short C-Test (3–4 sentences, 6–8 gaps) focused on one error type. |
| **Wildcard** | A text on an out-of-curriculum topic, with grammar inside the ceiling. |
| **Gloss** | A short word list (article + plural + meaning) that supports a wildcard text. |
| **Stage test** | A timed test at the end of a stage with a pass mark. |
| **Milestone exam** | A cumulative exam after stages 3, 6, 9 and the Bridge. |
| **B1 Bridge** | A stage after Stage 12 that deliberately covers B1 content beyond A2. |
| **Error code** | A label for the kind of mistake a gap tests (for example `ART-NOM`). |
| **Uniqueness rule** | Every stub must have exactly one valid completion in context. |
| **Retest** | Re-taking the same text about seven days later. |

---

## 3. Findings from the source analysis

Four sources underpin the project: *Mut zur Lücke! B1*, *Mut zur Lücke 2! B2/C1*, the *Menschen* A1 and A2 curriculum (lesson titles, topics and grammar indexes), and the authoring rules described in §8. **[CONFIRMED]**

> **Reliability note.** The findings below come from a language-model analysis of the books. Several counts changed between analysis rounds (for example the B1 gap total was first estimated at about 5,100, then 5,400, then 5,775). Page numbers and counts have **not** been independently verified. Treat them as **ASSUMPTION** until checked against the books.

### 3.1 Structure of *Mut zur Lücke! B1*

| Chapter | Texts | Gaps per text | Time | Notes |
|---|---|---|---|---|
| 1 "Die ersten Lückentests" | 3 | about 55–63 | none | No instructions printed |
| 2 "Kurze Lückentests" | 10 | about 30 | 8 min per text (16 min for 2) | "Speed matters now" |
| 3 "Mehr Lücken" | 20 | 35 | 17 min for 70 gaps | Texts somewhat harder, more *Präteritum* |
| 4 "100 Lücken. Langsam." | 7 | about 100 | 25 min for 100 gaps, but "get used to the text size first" | One text = one test |
| 5 "100 Lücken, 2 Themen, 25 Minuten. Tempo!" | 78 | about 50 | 25 min per 2 texts (100 gaps) | Full exam speed |

Total: 118 texts, about 5,775 gaps. The answer key is a separate section at the back (full solved texts, no explanations).

### 3.2 Structure of *Mut zur Lücke 2! B2/C1*
- 122 texts: 86 texts with 50 gaps, 36 texts with 25 gaps (about 5,200 gaps). No per-text time limits.
- Contains an explicit rule page ("WICHTIG") with the truncation rules and the compound-word rule.
- Per the analysis, the texts were written by the author for practice.

### 3.3 Mechanics the books use
- **Truncation:** about 50% of the letters of a word are removed.
  - B2/C1 rule page: 50% ± 1 letter.
  - B1, Chapter 3 instruction (as quoted by the analysis; page 13 **ASSUMPTION**): 50%, and sometimes 50% minus one letter, meaning never more than half.
- **Compounds:** only the last complete constituent is shortened.
- **First sentence** intact. Numbers, names, symbols and punctuation are never damaged. The first half of a damaged word is never removed.
- **Blanks** are printed as a uniform fixed-length line regardless of how many letters are missing. **[ADOPTED]** as the exam-tier style.
- **Scoring:** every error counts fully, even if only the ending is wrong.
- The phrase "every second word" does not appear in the printed rule text. It is the observed practice. **[ASSUMPTION]**

### 3.4 Key finding: what the books do not do
- Neither book teaches **how** to solve C-Tests (no strategy chapters, no warm-ups).
- Neither explains answers (the key shows only the solved text).
- Difficulty progression in B1 is only **more gaps, longer texts, tighter timing**, never language scaffolding.
- Neither book contains graded preparation for learners below B1.

These gaps define the project's added value. **[ADOPTED]**

### 3.5 Which words become gaps
In a sample of about 60 gaps from two B1 Chapter 2 texts, the analysis found roughly: nouns 20%, prepositions 15%, verb forms 13%, articles and relative pronouns 12%, adverbs and negation 12%, conjunctions 10%, pronouns 8%, adjectives 7%. So **roughly half of all gaps are small words** (articles, prepositions, conjunctions, pronouns). **[ASSUMPTION]**: the sample is small and the table's totals were not exact. The conclusion that small words deserve dedicated training is **[ADOPTED]**.

### 3.6 Expected hurdles between A2 and B1
A hypothesis, not verified: precise inflection (an ending error means zero), *Präteritum* narration, verb-final subordinate clauses, relative clauses (including dative: *in denen*), weak masculine nouns (*der Mensch → die Menschen*), connectors such as *obwohl*, *damit*, *um ... zu*, and passive in the past. **[ASSUMPTION]**

---

## 4. Product concept

### 4.1 Pedagogical principles
1. **Teach first, then test.** Each stage has a mini-lesson (one solving strategy and one small-words group) before the exercises. **[ADOPTED]**
2. **Real format from day one.** The real deletion rule applies from the first tier. Difficulty is changed through hints, timers and text length, not by changing the task. **[ADOPTED]**
3. **One difficulty dial at a time** (hints, then blank style, then timer). This avoids a double jump in difficulty. **[ADOPTED]**
4. **Cumulative.** Earlier material never disappears. **[CONFIRMED]**
5. **Unpredictability.** Wildcards and exams use topics the learner cannot prepare for. **[CONFIRMED]**
6. **Error-driven.** Mistakes are coded, logged and drive review. **[ADOPTED]**
7. **Explained feedback.** One sentence per gap, an error code and a pointer to the relevant mini-lesson. **[ADOPTED]**

### 4.2 Delivery format: history and confirmed decisions
| Step | Decision | Status |
|---|---|---|
| 1 | A new book, with a bridge from A1/A2 to *Mut zur Lücke! B1* | CONFIRMED (SUPERSEDED) |
| 2 | Wants real timers, interactivity and exam simulation | CONFIRMED |
| 3 | Option compared: print book, web app, hybrid. The owner chose **a book**, with a language-model notebook tool writing the content. | CONFIRMED (SUPERSEDED) |
| 4 | Finding: the notebook tool produces chat text, not a laid-out book file. Plan became: tool writes texts, scripts verify and apply gaps, the book is assembled separately. | ADOPTED (SUPERSEDED) |
| 5 | **Application Framework: Laravel.** The core application is built with modern Laravel (PHP 8.2+) following standard conventions (D-24). | CONFIRMED |
| 6 | **Database Engine: MySQL.** Persistent storage uses MySQL via Laravel Eloquent ORM migrations and relationships (D-31). | CONFIRMED |
| 7 | **Admin Studio Interface: CLI First.** The entire administrative and content workflow (generation, validation, review, publishing) is implemented and validated through Laravel Artisan CLI commands before building the web interface (D-32). | CONFIRMED |
| 8 | **Content Factory & LLM Integration:** LLMs draft, critique, and revise passages, while strictly deterministic PHP engines enforce §6.1 deletion rules, ceilings, and scoring. The LLM provider is maintained behind a swappable `LlmClientInterface` (D-33, D-35). | CONFIRMED |
| 9 | **Hosting Selection Deferred:** Hosting provider selection is deferred until the core project is built. The application is designed to be fully portable (D-25). | CONFIRMED |

---

### 4.3 Instruction language
**[ADOPTED]** (Option B):
- Stages 1–6: English for strategy text, summaries and feedback; German grammar terms always with an English gloss in parentheses (for example *Akkusativ (accusative)*).
- Stages 7–9: mixed German and English.
- Stages 10–12 and Bridge: German only, matching the register of *Mut zur Lücke! B1*.
- A future Arabic edition should be possible. **[ADOPTED]**
- German Interface Language: Navigation and exercise chrome are entirely in German (D-17). **[CONFIRMED]**

---

## 5. Learning architecture

### 5.1 Independent Curricula & Dynamic Progression

```mermaid
flowchart TD
  subgraph Curricula["Independent Learning Paths (D-28)"]
    SP["Platform Sovereign Path (A1 → C1, 39 Stages)"]
    NN["Netzwerk Neu Path (Kapitel-based)"]
    ME["Menschen Path (Lektion-based)"]
  end

  subgraph SharedEngine["Shared Technical Engines & Common Taxonomy"]
    DE["§6.1 Deterministic Gap & Truncation Engine"]
    CV["Deterministic Ceiling & Uniqueness Validator"]
    GT["Normalized Grammar Taxonomy (D-30)"]
    MG["D-27 Mastery Gate & Remediation Engine"]
  end

  SP --> SharedEngine
  NN --> SharedEngine
  ME --> SharedEngine
```

- **Independent Curricula (D-28) [CONFIRMED]:** The platform provides its own complete Sovereign curriculum from A1 through C1. Textbook curricula (*Netzwerk Neu*, *Menschen*) are independent learning paths with their own sequences, chapters, vocabulary glossaries, and progress tracking. They are not forced into a single sequence.
- **Dynamic Curriculum & Content Creation (D-29) [CONFIRMED]:** Administrators create stages and publish content incrementally. The full 39-stage, ~536-text blueprint is a long-term planning target, not an upfront launch blocker. When a learner completes all published stages in a curriculum, the next stage displays "In Vorbereitung" with review and path-switching options.
- **Granular Linguistic Diagnostics (D-30) [CONFIRMED]:** Every gap carries granular metadata linking to a hierarchical grammar taxonomy (Category $\rightarrow$ Feature $\rightarrow$ Subrule), tracking specific error types across attempts.
- **Hard Mastery Gating (D-27) [CONFIRMED]:** An 80% pass threshold gates stage completion. Failing a stage test triggers a full targeted remedial test and an unseen transfer test.
- **Prototype-First Scope (D-34) [CONFIRMED]:** The initial build delivers a complete, end-to-end CLI prototype spanning Sovereign A1 (Stages 1 & 2) and *Netzwerk Neu* A1 (Kapitel 1), comprising ~12 validated passages.

### 5.2 Stage map

> **Important caveat.** The curriculum material provided lists grammar per **level**, not per **lesson**. The grammar scope per stage below is therefore **[ASSUMPTION]**, derived from lesson titles and topics. It must be verified against the real table of contents of each *Menschen* volume. The title of A2 lesson 24 is unverified. **[OPEN]**

| Stage | Menschen lessons | Topics (from lesson titles) | Grammar scope **[ASSUMPTION]** | Small-words group **[PROPOSAL]** | Solving strategy **[PROPOSAL]** | B1 hurdle prepared **[PROPOSAL]** |
|---|---|---|---|---|---|---|
| **S01** | A1 L1–4 | Greetings, personal data, professions, family, languages, furniture, prices | Present tense (*sein, heißen, kommen, wohnen*), W- and yes/no questions, nominative articles, possessives, plural, personal pronouns, *ja/nein/doch*. Places without articles (*in Köln*). | Subject pronouns, *und*, *aber* | 1: sentence boundaries and the intact first sentence | Isolating 1–2 letter stubs |
| **S02** | A1 L5–8 | Objects, spelling, office and phone, hobbies and abilities, arrangements | *nicht/kein*, accusative (articles, pronouns), vowel-changing verbs, *können*, time prepositions (*am, um*), sentence frame | Definite and indefinite articles | 2: gender triggers and article–noun agreement | Accusative vs nominative |
| **S03** | A1 L9–12 | Food, transport, daily routine, past events | *möchte*, separable verbs, *Perfekt* with *haben/sein* | Temporal prepositions (*am, um, von … bis*) | 3: verb bracket (*Satzklammer*) | Verb endings at clause boundaries |
| **S04** | A1 L13–16 | Directions, housing, city life, help and appointments | Local prepositions + dative, dative pronouns and verbs | Dative articles (*dem, der, einem, einer*) | 4: prepositional case triggers | Dative endings |
| **S05** | A1 L17–20 | Plans, health, appearance, household instructions | Imperative (*Sie, du, ihr*), *wollen, sollen, dürfen, müssen* | Auxiliary and modal verb forms | 5: command syntax and modal selection | Command forms vs present tense |
| **S06** | A1 L21–24 | Rules and traffic, clothing, weather, celebrations | *Präteritum* of *war/hatte* only, *würde*, ordinal numbers, *denn*, comparatives (*als, wie*), genitive with names | *war/hatte*, *denn*, *als/wie* | 6: present vs narrative past | Past-tense narration |
| **S07** | A2 L1–4 | Professions and family history, housing and moving, tourism, shopping | Two-way prepositions (dative/accusative), *Perfekt/Präteritum* review | Two-way prepositions | 7: *wo?* vs *wohin?* | Dative vs accusative stubs |
| **S08** | A2 L5–8 | Sightseeing, culture, sport, health and accidents | Adjective declension, *könnte/sollte* | Demonstratives | 8: adjective ending signals | Adjective endings |
| **S09** | A2 L9–12 | Working life, restaurant, company profiles, nutrition | *weil, dass, wenn, als, deshalb*, reflexive verbs | Subordinating conjunctions, reflexive pronouns | 9: verb-final clauses | Connectors that move the verb |
| **S10** | A2 L13–16 | Language learning, post and telecom, media, hotel and booking | Present passive, indirect questions (*ob, wie lange*), dative/accusative objects | Passive *werden*, indirect-question words | 10: passive and indirect-question syntax | Passive agreement |
| **S11** | A2 L17–20 | Travel, weather, culture, books and press | *Präteritum* of modals (*durfte, konnte*), verbs with prepositions, *worauf/dafür* | Modal *Präteritum* forms, *da-/wo-* compounds | 11: past modals and pronominal adverbs | Past modal inflection |
| **S12** | A2 L21–24 | Administration, mobility, education, working abroad | Relative clauses (nominative and accusative only), *seit(dem)/bis*, *lassen*, demonstratives, *Präteritum* forms (*kam, sagte*) | Relative pronouns, *seit/bis* | 12: relative clause boundaries | Relative pronoun cases |
| **Bridge** | after A2 | B1-level hurdles | Dative and genitive relative pronouns (*dem, denen, dessen, deren*), genitive prepositions (*während, wegen*) | Advanced relative pronouns | Bridge: relative agreement and genitive triggers | B1 readiness |

The Bridge stage is **ADOPTED**. It exists because dative relative pronouns are B1 material and must not leak into stages whose ceiling is A2, while still being a known B1 hurdle.

### 5.3 Anatomy of a stage
**[ADOPTED]**

```mermaid
flowchart TD
  A[Stage summary and stage card] --> B[Mini-lesson: 1 strategy + 1 small-words group]
  B --> C[New content: 3 sets x 3 tiers, all different texts]
  C --> D[Cumulative review: 2 full + 2 micro C-Tests]
  D --> E[Wildcard text with gloss]
  E --> F[Stage test, pass mark 80%]
  F -->|pass| G[Next stage]
  F -->|fail| D
```

- **Stage 01 has no review block** (nothing earlier exists).
- A stage card contains: stage ID, Menschen lessons, grammar scope, vocabulary pool (cumulative), topics, small-words group, strategy, text length and gap count by tier, timer per gap by tier, pass mark, and the B1 hurdle.
- Pass mark **80%**, gating the next stage. **[ADOPTED]**
- Placement test at the start (so learners can begin at the right stage). **[PROPOSAL]**

---

## 6. The C-Test engine (gap generation rules)

These rules are deterministic and must be implemented by software, not by a language model. Language models miscounted words, gaps and stub lengths in every drafting round. **[CONFIRMED lesson]**

### 6.1 Algorithm
1. Split the solved text into sentences. The **first sentence stays completely intact**. It should have 8–12 words. **[ADOPTED]**
2. In the rest of the text, number the words from 1. **Word 1 stays intact; words 2, 4, 6, … are damaged**, continuing across sentence boundaries. **[ADOPTED]**
3. **Protected elements are never damaged** but still occupy a position: proper names, numbers, abbreviations, symbols, punctuation. **[ADOPTED]**
4. **Truncation:** remove `floor(L / 2)` letters from the end of the damaged word, where `L` is its number of letters. At most half is removed. The extra letter of an odd-length word stays visible. **[ADOPTED]**

| Word length | Letters removed | Example |
|---|---|---|
| 2 | 1 | `i_` |
| 3 | 1 | `bi_` |
| 4 | 2 | `Ha__` |
| 5 | 2 | `kle__` |
| 7 | 3 | `spri___` |
| 8 | 4 | `Lehr____` |

5. **Compounds:** shorten only the last complete constituent by `floor(len(constituent) / 2)` (for example *Vulkaninsel* → `Vulkanins__`, since *insel* has 5 letters and loses 2). **[ADOPTED]** Implementation needs a compound-splitting list. **[OPEN]**
6. **Why "at most half" and not "± 1":** the B2/C1 tolerance allows removing more than half, which makes short stubs (`b_` for *bin*) ambiguous. The B1 book itself, from Chapter 3, removes at most half. Beginners need the more solvable variant. **[ADOPTED]**
7. **Scoring:** binary and case-exact. A gap is correct only if the full word is exactly right. **[CONFIRMED]**

### 6.2 Worked example (illustrative)
Solved: *Ich bin Arzt und meine Frau ist Lehrerin.* After an intact first sentence, *Ich* stays intact and the following words are damaged alternately:

| Tier | Result |
|---|---|
| Guided | `Ich bi_ Arzt un_ meine Fr_ _ ist Lehr_ _ _ _.` |
| Standard / Exam | `Ich bi_______ Arzt un_______ meine Fr_______ ist Lehr_______ .` |

This example also illustrates a **uniqueness failure**: `Fr_______` fits both *Frau* and *Freundin*, so the sentence would have to be rewritten.

### 6.3 Details not yet specified **[OPEN]**
- Treatment of hyphenated words, abbreviations with dots, and quoted speech.
- Whether alternative spellings are accepted when typing (*ae/oe/ue* for umlauts, *ss* for *ß*).
- Whether numbers are written as digits or words. **[PROPOSAL]**: use digits (`300 Euro`), because spelled numbers produce ambiguous stubs (`vier___` fits *vierzig* and *vierzehn*) and the books leave digits undamaged.

---

## 7. Tiers, timers and text length

### 7.1 Three tiers per set
**[ADOPTED]** Each set has **three different texts**, one per tier, with the same topic and grammar but different sentences. Reusing one text across tiers would let learners memorise the answers. A same-text **retest** exists separately (§10).

| | **Guided** | **Standard** | **Exam** |
|---|---|---|---|
| Deletion rule | Real | Real | Real |
| Blank style | One underscore per missing letter | Fixed-length line (no letter count) | Fixed-length line |
| Timer | None | Generous: 30 s per gap, falling to 20 s | Strict: 20 s per gap, falling to 15 s |
| Length | 30–36 words (Stage 1) | 40–60 words (Stage 1) | 40–60 words (Stage 1) |

- Real exam speed is **15 seconds per gap** (100 gaps in 25 minutes). The B1 book is already close to this in Chapters 2–3 (about 16 and 14.6 s per gap).
- Text timer = number of gaps × seconds per gap.
- The exact per-stage interpolation of the timer: **OPEN**. **[PROPOSAL]**: linear.
- Timers for wildcards and stage tests: **OPEN**. **[PROPOSAL]**: Exam-tier timing.
- A lower gap density (every third or fourth word) was considered only as an emergency measure for Stages 1–2 and is **not used**. **[PROPOSAL]**

### 7.2 Length ladder
Starting range **[ADOPTED]**; growth curve **[PROPOSAL]**.

| Stage | Words per text | Gaps per text |
|---|---|---|
| 1 | Guided 30–36, Standard/Exam 40–60, Wildcard 50–60, Test 55–65 | about 9–23 |
| 12 | about 120–150 | about 25–35 |

Rule of thumb: gaps ≈ (words − words in the first sentence) / 2.

---

## 8. Content authoring protocol

### 8.1 Division of labour **[ADOPTED]**
| Task | Done by |
|---|---|
| Write the clean, solved German text, plus metadata, a ceiling check and (for wildcards) the gloss | Language model |
| Choose gaps, apply truncation, render blanks, count words and gaps, compute timers | Software (the gap engine) |
| Write per-gap explanations **for the gap list the engine produced** (never the other way round) | Language model, constrained to the engine's list **[PROPOSAL]** |
| Check uniqueness, ceiling, coherence and German correctness | Automated checks plus human review |

Reason: when the language model also chose gaps and counted, it made errors in most drafts (missed gaps, wrong stub lengths, wrong word counts, wrong timers).

### 8.2 Text-writing rules **[ADOPTED]**
1. One **coherent, natural text** about **one situation**. Not a list of lesson topics. Every gap must be solvable from context.
2. First sentence: 8–12 words, setting up the topic.
3. Length by tier and stage (see §7).
4. Grammar and vocabulary only from stages 1…N (see §8.3).
5. The three tiers of a set are **three different texts** (same topic and grammar).
6. **Vary text types** across sets: e-mail, diary entry, advertisement, short report, message, announcement, form-style profile. Not always self-introductions.
7. All content **original**. Nothing copied or closely paraphrased from the source books or from *Menschen*.
8. Micro C-Tests: 3–4 sentences, 6–8 gaps, **one** error code as focus.
9. Wildcards: out-of-curriculum topic, grammar inside the ceiling, plus a complete gloss for topic words (§10).
10. Avoid repeated template phrases across texts (for example the same stock phrase for naming a city).
11. Avoid texts that jump topic.

### 8.3 The ceiling
- A text in stage N may use only the grammar and vocabulary of stages 1…N. **[CONFIRMED]**
- Wildcards are the only exception: new topic vocabulary is allowed (with gloss), new grammar is not. **[CONFIRMED]**
- **Source of vocabulary limits:** the *Menschen* lesson topics and, as a planned improvement, the official Goethe A1/A2 word lists as machine-readable files. The word lists are **not yet loaded**. **[OPEN]**
- Because grammar per lesson is unknown (§5.2), the allowed structures per stage need to be written as an explicit list and used as a checklist. For Stage 1 the intended list is **[ASSUMPTION]**:
  - **Allowed:** present tense, nominative articles, possessives, questions, negation basics, place names without articles (*in Köln*), numbers as digits.
  - **Not allowed:** dative articles (*in der Stadt, mit seiner Familie, an einer Schule*), adjective endings (*ein gutes Angebot, in dem großen Haus*), accusative beyond simple *haben + noun*. These belong to Stages 2, 4 and 8.

### 8.4 The uniqueness rule **[CONFIRMED]**
Every stub must have **exactly one** valid completion given the stub and the context. Procedure:
1. For each gap, list every word that matches the stub and fits grammatically and in meaning, including informal variants.
2. If more than one fits, rewrite the sentence.

Examples of failures: `Fr…` (*Frau/Freundin*), `s…` (*sehr/so*), `Mut…` (*Mutter/Mutti*), `E_` (*Er/Es* when the referent is not fixed), `vier___` (*vierzig/vierzehn*).

### 8.5 Validation checklist **[ADOPTED, partly automated]**
Automated (engine):
- Word count within the target range; first sentence has 8–12 words and no gap.
- Gaps on exactly the expected positions; protected elements untouched.
- Letters removed = `floor(L/2)` (or the compound rule) for every gap.
- Guided underscore count equals missing letters; timer = gaps × seconds per gap.
- Tiers of a set are different texts.

Review (automated lexicon check plus human):
- Uniqueness of every stub.
- Ceiling: every word and structure within stages 1…N (word-list check; the model's own claim is not enough).
- Coherence and naturalness; correct German.
- Wildcard gloss complete (every topic noun with article and plural).
- **Native-speaker or teacher review of all texts before publication. [PROPOSAL]**

### 8.6 Failure modes observed during drafting
- Wrong gap counts, word counts, stub lengths and timers when the model did the mechanical work.
- Truncation of more than half the letters when a "± 1" tolerance was applied.
- Guided underscore counts that did not match the missing letters.
- A claimed "0 words outside the ceiling" while the same table cited lessons outside the stage.
- All texts of a first batch marked "ceiling: none" although they used dative phrases and declined adjectives from later stages.
- Ambiguous stubs, especially in number words.
- The same text reused for all three tiers.
- Texts that were a patchwork of lesson topics rather than a coherent situation, and a repeated stock phrase for place names.
- Incomplete wildcard glosses.

### 8.7 Identifiers and metadata **[ADOPTED]**
| Item | ID pattern |
|---|---|
| New-content text | `S01-T01-GUD`, `S01-T02-STD`, `S01-T03-EXM` (tier codes GUD / STD / EXM; numbers run T01–T09 within a stage, three per set) |
| Review full / micro | `S02-REV-01`, `S02-MIC-01` |
| Wildcard | `S01-WLD-01` |
| Stage test | `S01-TST-01` |
| Milestone exam | `EXM-A1.1`, `EXM-A1.2`, `EXM-A2.1`, `EXM-B1-READY` |

An earlier pattern in which one ID covered all three tiers (`S01-T01-GUD/STD/EXM` as the same text) is **SUPERSEDED**.

Per-text record: `ID | Stage | Tier | Topic | Grammar | B1 target | Focus (micro only)`, then `TEXT`, `CEILING?` (list of words outside the ceiling, or none) and `GLOSS` (wildcards). Words, gaps and time are **computed by the engine**, not written by the author.

---

## 9. Cumulative review **[CONFIRMED requirement]**

**Requirement:** passing a stage must not mean forgetting it. Each stage's review includes earlier material, so a learner keeps meeting old content. **[CONFIRMED]**

Composition from Stage 2 on: **2 full C-Tests plus 2 Micro C-Tests** per stage (half and half). **[ADOPTED]**
- Full review texts are new texts about earlier-stage content, with **oldest material first**.
- Micro C-Tests train small words (articles, prepositions, conjunctions, pronouns) drawn from **all** earlier stages. **[ADOPTED]**
- Review stays in the C-Test format (no separate drill formats). **[ADOPTED]**
- The learner's error log can select which micro C-Tests to take. **[ADOPTED]**

**Known defect in the rotation map first produced:** it kept Stage 1 in every review but dropped Stages 2–5 after Stage 6 (for example the Stage 12 review drew only on stages 1, 9, 10, 11). That violates the requirement. A correct rotation (an oldest-first pointer, or an algorithmic scheme driven by error-log weakness) is **OPEN**. Milestone exams already cover all earlier content.

---

## 10. Wildcards **[CONFIRMED concept, ADOPTED mechanics]**

Real exams use unpredictable topics. Wildcards train this:
1. **Topic outside the curriculum** (science, nature, society, technology). It must not reuse curriculum themes such as food, housing, city, travel.
2. **Grammar stays inside the stage ceiling.** Only topic vocabulary is new.
3. **Hidden topic:** the topic is not shown in the table of contents or headings; it is revealed when the text is attempted (print plan: listed only in a back-of-book index). In the app the topic is drawn from a large pool (about 50 or more) so it cannot be prepared for. Pool size: **[PROPOSAL]**.
4. **Gloss** (article + plural + meaning for new topic nouns): full in Stages 1–6, only hard words in Stages 7–9, none in Stages 10–12, the Bridge and all milestone exams. The gloss must be complete.
5. **Solving strategy taught:** solve the grammar gaps (small words, endings) first, then infer topic words from context. This is exactly what the real exam rewards.
6. **Self-study loop:** after a wildcard the learner builds a personal word list from new words and **retests the same text about seven days later**. **[ADOPTED]**

Reason: with a curriculum-only ceiling a learner can only be tested on known words; real exams contain unknown ones. Unknown words make endings harder to guess, so the gloss fades as the learner advances.

---

## 11. Milestone exams

| Exam | After | Gaps | Time | Texts | Notes |
|---|---|---|---|---|---|
| `EXM-A1.1` | Stage 3 | about 30 | 12:00 | 3 (about 10 gaps each: 2 standard, 1 wildcard) | about 24 s/gap |
| `EXM-A1.2` | Stage 6 | about 50 | 17:00 | 3 (about 16–17 each: 2 standard, 1 wildcard) | about 20 s/gap |
| `EXM-A2.1` | Stage 9 | about 70 | 20:00 | 3 (about 23–24 each: 2 standard, 1 wildcard) | about 17 s/gap |
| `EXM-B1-READY` | after Bridge | 100 | 25:00 | **4 texts × 25 gaps, all unpredictable topics** | 15 s/gap, the real exam speed |

- Texts get fewer and longer as the learner progresses toward the real format. **[ADOPTED]**
- Difficulty of the final exam is equivalent to the B1 book's Chapters 2–3. **[ADOPTED]** The exact real exam format varies: the B1 book's full tests use 2 texts per 100 gaps, the project's source description speaks of 4 texts. Which Studienkolleg formats to emulate: **OPEN**. Exam 4 uses 4 × 25. **[ADOPTED]**
- All exams are cumulative, include wildcard-type topics, and have no gloss. **[ADOPTED]**
- Using exam results as a gate (pass mark to continue): **[PROPOSAL]**
- An earlier version of Exam 4 (six texts of about 16 gaps) is **SUPERSEDED** because it did not match the real format.

---

## 12. Feedback and learner support

### 12.1 Answer feedback **[ADOPTED]**
Per gap: **solution | word class | error code | one explanatory sentence | pointer to the relevant mini-lesson or vocabulary list**. One concise sentence, not a long rule essay.

### 12.2 Error codes (initial working set) **[PROPOSAL]**
`ART-NOM`, `ART-ACC`, `ART-DAT`, `ART-CASE`, `POSS-NOM`, `POSS-ACC`, `PRON-NOM`, `PRON-DEM`, `PRON-REF`, `REL-PRON`, `VERB-CONJ`, `VERB-POS`, `VERB-PAST`, `PART-II`, `PASS-PRES`, `PREP`, `PREP-LOC`, `PREP-CASE`, `CONJ`, `CONJ-SUB`, `NOUN`, `NOUN-PL`, `NOUN-SUFF`, `ADJ-PRED`, `ADJ-DECL`, `ADV`, `NUM`.

### 12.3 Learner tracking **[ADOPTED]**
- Error log: mistakes by code, used to pick micro C-Tests.
- Progress tracker per stage and tier.
- Retest log for wildcards.

### 12.4 Mini-lessons **[ADOPTED]**
Each stage has a mini-lesson with **one solving strategy** and **one small-words group** (see the stage map). Stage 1 covers sentence boundaries and the intact first sentence, and subject pronouns with *und/aber*.

---

## 13. Content volume (estimates from the original print plan)

**[ASSUMPTION]**: for sizing only. Counts were recomputed after errors in earlier drafts; gap totals and page counts remain unverified.

| Item | Volume 1 (Stages 1–6) | Volume 2 (Stages 7–12 + Bridge) | Total |
|---|---|---|---|
| New-content texts (3 sets × 3 tiers per stage; Bridge has 2 sets = 6) | 54 | 60 | 114 |
| Review texts (Stages 2–12 and Bridge, 4 each) | 20 | 28 | 48 |
| Wildcards | 6 | 7 | 13 |
| Stage and Bridge tests | 6 | 7 | 13 |
| Milestone exam texts (Exams 1 and 2 = 3 + 3; Exams 3 and 4 = 3 + 4) | 6 | 7 | 13 |
| **Total texts** | **92** | **109** | **201** |
| Approximate gaps | about 1,700 | about 3,000 | about 4,700 |

If the app generates content automatically, these numbers act only as a target size.

---

## 14. Digital product

### 14.1 Technical Architecture & Requirements
**Confirmed Architecture [CONFIRMED]:**
- **Application Framework (D-24):** Laravel (PHP 8.2+) following standard Laravel conventions and directory structures.
- **Database Engine (D-31):** MySQL using standard Laravel Eloquent ORM migrations and relationships.
- **Admin Studio Interface (D-32):** CLI first via Laravel Artisan commands (`php artisan ctest:passage:create`, `ctest:passage:validate`, `ctest:passage:publish`) to validate the complete content generation, validation, review, and publishing lifecycle before building the Blade/web admin interface.
- **Deterministic Software Core (§8.6, D-16, D-33):** All §6.1 deletion rules, compound splitting, letter truncation, binary case-exact scoring, cumulative vocabulary/grammar ceilings, and D-27 mastery gates are executed purely in deterministic PHP code. Scoring and gap formatting are never delegated to an LLM.
- **LLM Content Factory (D-33):** LLMs draft candidate texts, provide pedagogical critique, suggest revisions, and assist in generating granular explanations. Kept behind a swappable `LlmClientInterface` abstraction (D-35).
- **Dynamic Publishing & Immutability (D-29, D-33):** Admins publish stages incrementally. Passages transition through `draft` $\rightarrow$ `validated` $\rightarrow$ `reviewed` $\rightarrow$ `published`. Published passages are immutable; edits create a new version. Incomplete stages display "In Vorbereitung".
- **Hard Mastery Gate (D-27):** Timed Stage Tests require $\ge 80\%$ to unlock subsequent stages. Failing triggers a full-length targeted remedial C-Test and an unseen transfer C-Test.
- **Hosting Strategy (D-25):** Deferred until the core project is built. Architecture remains fully portable.

### 14.2 Content Pipeline & LLM Content Factory (D-33)

```mermaid
flowchart TD
  A["1. Admin CLI: ctest:passage:create (Curriculum, Stage, CEFR, Grammar Target, Vocab Ceiling, Batch Size)"] --> B["2. LLM Drafting: Generates candidate passages & initial gap proposals"]
  B --> C{"3. Deterministic Validator: Checks Sentence 1, §6.1 Truncation, Compounds, Ceiling & Uniqueness"}
  C -- "Fail" --> D["4. Automated Revision Loop: Feeds deterministic failure logs back to LLM"]
  D --> B
  C -- "Pass" --> E["5. LLM Pedagogical Critique: Evaluates prose naturalness & CEFR appropriateness"]
  E --> F["6. Deterministic Verification: Confirms critique changes preserve §6.1 compliance"]
  F --> G["7. Admin CLI: ctest:passage:review (Inspect diff, critique, linguistic metadata)"]
  G -- "Approve" --> H["8. Admin CLI: ctest:passage:publish (Persists immutable version in MySQL)"]
  G -- "Reject / Request Revision" --> D
```

### 14.3 Learner Flow & D-27 Remediation Gate

```mermaid
flowchart TD
  A["1. Curriculum Selection (Sovereign Path, Netzwerk Neu, Menschen, D-28)"] --> B["2. Stage Briefing & Strategy Mini-Lesson"]
  B --> C["3. Three Practice Sets (Guided -> Independent -> Exam)"]
  C --> D["4. Spiral Review Block (2 Full + 2 Micro C-Tests)"]
  D --> E["5. Wildcard Challenge & Personal Word List (D-22)"]
  E --> F{"6. Timed Stage Test (80% Mastery Gate, D-27)"}
  F -- "Score >= 80%" --> G{"7. Next Stage Published? (D-29)"}
  F -- "Score < 80%" --> H["8. Targeted Remedial C-Test (Identified Weak Grammar Nodes, D-30)"]
  H --> J{"Remedial Score >= 80%?"}
  J -- "Yes" --> K["9. Unseen Transfer C-Test (Novel Context, D-27)"]
  J -- "No" --> H
  K -- "Score >= 80%" --> G
  K -- "Score < 80%" --> H
  G -- "Yes" --> B
  G -- "No (In Vorbereitung)" --> L["10. Review Current Stage or Switch Learning Path"]
```

### 14.4 Relational MySQL Data Entities (D-31)
| Entity | Table Name | Main Attributes & Relationships |
|---|---|---|
| **Curriculum** | `curricula` | `id`, `slug`, `title`, `type` (*platform_sovereign*, *textbook_independent*), `cefr_level`, timestamps. Has many `stages`. |
| **Curriculum Stage** | `curriculum_stages` | `id`, `curriculum_id` (FK), `stage_number`, `title`, `status` (*draft*, *published*, *in_preparation*), timestamps. |
| **Grammar Node** | `grammar_nodes` | `id`, `category` (5 high-level), `feature`, `subrule`, `cefr_level`, `description`. Normalized taxonomy across all curricula (D-30). |
| **Stage Grammar Binding** | `curriculum_stage_grammar` | `id`, `curriculum_stage_id` (FK), `grammar_node_id` (FK). Defines stage grammar ceiling. |
| **Curriculum Vocabulary** | `curriculum_vocabularies` | `id`, `curriculum_id` (FK), `curriculum_stage_id` (FK), `lemma`, `article`, `plural`, `cefr_level`, `provenance`. |
| **Passage** | `passages` | `id`, `curriculum_id` (FK), `curriculum_stage_id` (FK), `passage_type` (*practice*, *review*, *wildcard*, *stage_test*, *remedial*, *transfer*, *milestone*), `tier`, `solved_text`, `intact_sentence`, `status` (*draft*, *validated*, *published*), `version` (int), timestamps. |
| **Gap** | `gaps` | `id`, `passage_id` (FK), `position`, `stub`, `solution`, `grammar_node_id` (FK), `context_metadata` (JSON: preceding article, case, gender, tense). |
| **Learner Attempt** | `learner_attempts` | `id`, `user_id` (FK), `passage_id` (FK), `passage_version`, `mode` (*guided*, *independent*, *exam*), `score`, `percentage`, `time_spent_seconds`, `is_passed`, timestamps. |
| **Gap Response** | `gap_responses` | `id`, `learner_attempt_id` (FK), `gap_id` (FK), `user_input`, `is_correct`, `observed_error_type`. |
| **Learner Grammar Profile**| `learner_grammar_profiles` | `id`, `user_id` (FK), `grammar_node_id` (FK), `total_attempts`, `total_errors`, `error_rate`, `confidence_score`, `status` (*mastered*, *remedial*, *untested*). |

---

## 15. Decision log

| # | Decision | Rationale | Alternatives considered | Status |
|---|---|---|---|---|
| 1 | Goal is B1 readiness (*Mut zur Lücke! B1*) | The books start at B1; beginners need a bridge | A general C-Test book | CONFIRMED (SUPERSEDED by A1–C1 platform scope) |
| 2 | Real deletion rule from the first tier | Learners must meet the real format early | Easier cloze formats first | ADOPTED |
| 3 | Truncate at most half (`floor(L/2)`) | B1 Chapter 3 does this; "± 1" makes short stubs ambiguous | B2/C1 ± 1 rule | ADOPTED |
| 4 | Three tiers, one dial at a time | Avoids a double jump in difficulty | Lower gap density in early tiers | ADOPTED |
| 5 | Guided blanks show letter count; others use fixed-length line | Matches the books for standard and exam tiers | Same blank style everywhere | ADOPTED |
| 6 | Three different texts per set | Prevents memorising answers | One text in three tiers | ADOPTED |
| 7 | 12 stages of 4 lessons | Finer progression than 8 | 8 stages of 6 lessons | CONFIRMED (SUPERSEDED by 39-stage A1–C1 target, D-29) |
| 8 | Cumulative review in every stage | Nothing is forgotten | Review only at exams | CONFIRMED |
| 9 | Review in C-Test format, including micro C-Tests | Keeps the format; targets weak spots | Separate "error-fixing drills" | ADOPTED |
| 10 | Wildcards outside the curriculum, topic hidden | Real exams have random topics | Curriculum-only topics | CONFIRMED |
| 11 | Gloss that fades out | Supports unknown topic words early, none at exam level | Gloss always / never | ADOPTED |
| 12 | Milestone exams after Stages 3, 6, 9 and the Bridge | Real exam simulation with growing length | A single final exam | CONFIRMED |
| 13 | B1 Bridge stage | Dative/genitive relative clauses are B1, not A2 | Include them in Stage 12 | ADOPTED (expanded into 3 bridges: A2→B1, B1→B2, B2→C1) |
| 14 | Instruction language: English for A1, mixed, then German | A1.1 readers cannot read German explanations | German only; bilingual; Arabic edition | ADOPTED |
| 15 | Models write clean text; software applies gaps | Models miscounted and mis-truncated | Models do everything | ADOPTED |
| 16 | One-sentence explanations with code and pointer | Teaches without long essays | Extended rule references | ADOPTED |
| 17 | German Interface Language (D-17) | Immerses learner in German; aligns with authentic exam software | English interface chrome | CONFIRMED |
| 18 | Web app | Real timers, interactivity, random wildcards | Printed book (SUPERSEDED) | CONFIRMED |
| 19 | Earlier stage texts are not part of this specification | Draft texts violated ceiling; to be generated via content factory | Hand-editing flawed drafts | CONFIRMED |
| 20 | Spiral Review Scheduling (P-05) | Combines oldest-first rotation with error-accumulator injection | Random selection | ADOPTED |
| 21 | Targeted Remediation & Transfer Verification (D-21) | Remediation must be verified on unseen texts | Rescoring the same text | ADOPTED |
| 22 | Wildcard Personal Word List (D-22) | Click-to-save vocab list with automated 7-day retest schedule | Unscheduled review | ADOPTED |
| 23 | Milestone Exam Benchmark Profiles (D-23) | Emulates Studienkolleg (75 gaps) and onSET (160 gaps) | Generic test sizes | ADOPTED |
| 24 | Application Framework: Laravel (D-24) | Robust backend, mature ecosystem, native Artisan CLI, Eloquent ORM | Next.js / TypeScript | CONFIRMED |
| 25 | Hosting Selection Deferred (D-25) | Premature host selection blocks core development; keep portable | Locking to specific PaaS/shared host | CONFIRMED |
| 26 | Canonical Vocabulary Sources & Provenance (D-26) | Preserves owner PDF glossaries with chapter provenance and Goethe CEFR cross-checks | Generic scraped word lists | CONFIRMED |
| 27 | Hard Mastery Gate with Full Remedial & Transfer Tests (D-27) | 80% pass threshold required; failure triggers full remedial C-Test + novel unseen transfer C-Test | Soft progression; immediate retakes | CONFIRMED |
| 28 | Independent Textbook & Sovereign Curricula (D-28) | *Netzwerk Neu*, *Menschen*, and Sovereign Path have independent sequences and boundaries | Forcing all books into one sequence | CONFIRMED |
| 29 | Dynamic Curriculum & Content Creation (D-29) | Admins publish stages incrementally; 39-stage blueprint is a planning target, not a launch blocker | Requiring all 536 texts before launch | CONFIRMED |
| 30 | Detailed Granular Gap-Level Grammar Diagnostics (D-30) | Gaps carry exact rule, subrule, and syntactic context; tracks errors across attempts | High-level 5-category tags only | CONFIRMED |
| 31 | Database Engine: MySQL (D-31) | Standard relational persistence for multi-curriculum, versioned content, and diagnostics. Relational schema must be reviewed and approved before migrations are created | Flat JSON files; SQLite-only | CONFIRMED |
| 32 | Initial Admin Studio: CLI First with Reusable Services (D-32) | Artisan commands are thin adapters over shared application services (`PassageGenerationService`, `PassageValidationService`, etc.) ensuring 100% web reusability | Monolithic Artisan commands; Blade UI first | CONFIRMED |
| 33 | LLM Content Factory & Deterministic Engine (D-33) | Multi-turn LLM generation & critique; deterministic validation of §6.1, ceilings, and scoring; immutable versions | Manual writing only; LLM scoring | CONFIRMED |
| 34 | Prototype-First Development Scope (D-34) | Sovereign A1 (Stages 1–2) + *Netzwerk Neu* A1 (Kapitel 1), ~12 texts, CLI-first, MySQL persistence | Full 39-stage build upfront | CONFIRMED |
| 35 | LLM Dual-Provider Switching & Fallback (D-35) | Abstraction supports Google Gemini API + xAI Grok API (Grok-2/mini) with automatic rate-limit/quota fallback, retry backoff, and unified response format | Hardcoding single provider | CONFIRMED |
| 36 | Publishing Policy: Auto by Default, Exception Review (D-36) | Fully compliant candidates publish automatically; exceptions (unresolved critique, repeated failures, ambiguous stubs) route to admin review queue | 100% manual publishing; LLM self-publish | CONFIRMED |
| 37 | Frontend: Livewire Starter Kit with Flux UI (D-37) | Application built on installed Livewire Starter Kit (Laravel 13, Livewire 4, Flux UI, Tailwind v4). Admin UI built in Livewire calling reusable application services | Separate frontend stack; CLI-only restriction | CONFIRMED |

---

## 16. Project status

| Area | State |
|---|---|
| **Architecture & Specifications** | Fully reconciled across all documentation files (01, 07, 09, 10, README) reflecting confirmed decisions D-01 through D-36. |
| **Persistence Engine** | MySQL relational schema proposal designed and submitted for owner review covering independent curricula, versioned passages, granular gaps, and diagnostics before migrations are created (D-31). |
| **Content Factory Pipeline** | Workflow specified: Multi-turn LLM generation, deterministic validation (§6.1, ceilings, uniqueness), critique loop, automatic publishing by default, and exception routing (D-32, D-33, D-36). |
| **LLM Provider Evaluation** | Free-tier API research and empirical prototype comparison complete. Provider selection remains pending owner review behind `LlmClientInterface` (D-35). |
| **Service & CLI Architecture** | Shared application service boundaries designed (`PassageGenerationService`, `PassageValidationService`, `PassagePublishingService`, `AttemptExecutionService`, `DiagnosticsService`) with thin Artisan CLI adapters for immediate terminal validation and seamless future web front-end reuse (D-32). |
| **Development Scope** | Prototype Milestone M1 defined: Sovereign A1 (Stages 1–2) + *Netzwerk Neu* A1 (Kapitel 1), ~12 passages, CLI Admin Studio + CLI Learner runner, MySQL persistence (D-34). Ready for implementation upon schema approval. |

---

## 17. Open questions

1. **OQ-07 — Free LLM API Provider Selection (D-35):** Final driver selection between Google Gemini API (1,500 RPD, 1M context, native JSON schema) and Groq (1,000 RPD, 100k TPD cap, strict privacy) behind `LlmClientInterface` based on submitted comparison.
2. **OQ-08 — MySQL Schema & Migration Details (D-30, D-31):** Approval of submitted relational table definitions, foreign keys, versioning, audit trail, and indexing strategy before generating migrations.
3. **OQ-09 — CLI Admin Studio Command Signatures (D-32):** Approval of thin Artisan command signatures (`ctest:passage:create`, `ctest:passage:review`, `ctest:passage:publish`) and application service boundaries.
4. **Q-40 — PDF Ingestion Toolchain:** Final selection between native PHP package (`smalot/pdfparser`) and external Poppler utility (`pdftotext -layout`) for extracting vocabulary glossaries.
5. **Q-41 — Authoritative Grammar Curriculum Format:** Final format for independent textbook grammar syllabus mappings (structured YAML vs. JSON).