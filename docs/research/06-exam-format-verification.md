# Phase 2E — Exam Format Verification

## Findings

### E-01 There is no single national C-Test format

German Studienkolleg entrance exams are not centrally standardised. Each federal state (and often each institution within a state) sets its own exam. The C-Test section varies in number of texts, total gaps, and time allocation. The deletion rule itself is consistent: second half of every second word, starting from the second sentence; first and last sentences intact; binary scoring; exact spelling required including capitalisation and umlauts. [Source: search results citing studienkolleg.org, studienkolleg-muenchen.de, fu-berlin.de, uni-marburg.de, c-test.de]

### E-02 Specific institutional formats found

| Institution | Texts | Gaps per text | Total gaps | Time | Source |
|------------|-------|--------------|------------|------|--------|
| FU Berlin Studienkolleg | 3 | 25 | 75 | 30 min | fu-berlin.de (Aufnahmeprüfung page) |
| Studienkolleg Mittelhessen (Marburg) | 3 | 25 | 75 | Part of broader test | uni-marburg.de (Musterprüfung) |
| Studienkolleg München (Bayern) | 4–5 | 15–20 | 75–80 | Part of 60-min Deutsch block (C-Test + Satzbau + Leseverstehen) | studienkolleg-muenchen.de |
| onSET (placement test, used by some Studienkollegs and DAAD) | 8 | 20 | 160 | 40 min (5 min per text) | onset.de |

### E-03 Key confirmed parameters across institutions

- **Deletion rule:** Second half of every second word. For odd-letter words, the larger portion is deleted (e.g., 5-letter word → 2 letters remain, 3 deleted). This matches our README §6.
- **Scoring:** 1 point per correct gap. No partial credit. Spelling must be exact: ae/oe/ue are not accepted for ä/ö/ü. Capitalisation errors count as wrong. This aligns with binary scoring (§6.1) and is relevant to Q-06 (answer normalisation — the exam does *not* normalise).
- **Time pressure:** Approximately 5–10 minutes per text depending on institution. Time is strict; no backward navigation in computer-based formats (onSET).
- **Text content:** Short factual or journalistic texts on general-knowledge topics. Texts are at approximately B1–B2 level. No institution found uses A1-level texts in the entrance exam.
- **Aids:** None (no dictionaries, no electronic devices).

### E-04 Differences that matter for our design

1. **Total gap count varies significantly:** 75 gaps (FU Berlin, Marburg) vs. 160 gaps (onSET). The README's B1 workbook mentions "2 texts per 100 gaps" — this does not match any institutional format found. It may refer to practice material rather than an exam specification.

2. **Number of texts varies:** 3 (FU Berlin) to 8 (onSET). This affects the exam simulation design — a simulation targeting one institution will not match another.

3. **Time structure varies:** Some institutions allocate a fixed block for the C-Test only (FU Berlin: 30 min for 75 gaps). Others embed it in a broader test with shared time (München: 60 min for C-Test + Satzbau + Leseverstehen). onSET has strict per-text timers (5 min each).

4. **Computer-based vs. paper-based:** The onSET is fully computer-based with per-text timers and no backward navigation. Most Studienkolleg entrance exams are paper-based (handwritten), though this is shifting. Our platform is inherently computer-based, which aligns better with the onSET format.

5. **Proficiency level at entry:** Studienkolleg entrance exams typically require B1–B2 German. Our curriculum starts at A1 (§4.1). The exam simulation mode (D-20) should target the exam format, but only at later stages — not at A1.

### E-05 The onSET as a reference standard

The onSET is the most precisely specified format, with official documentation:
- 8 texts × 20 gaps = 160 gaps total
- 5 minutes per text, strict per-text timer
- No backward navigation between texts
- Results mapped to CEFR levels (A2–C1)
- Accepted by many institutions for admission/placement
- Computer-based, typed input, virtual character bar for ä/ö/ü/ß

However, the onSET is a *placement test*, not the Studienkolleg *entrance exam* itself. Many Studienkollegs use their own paper-based C-Tests with different parameters. The onSET is the closest to our platform's format (computer-based, typed, timed), but learners preparing for a specific Studienkolleg should know their institution's exact format.

---

## Decisions

None proposed.

---

## Assumptions

- **A-30** [INTERPRETATION] The "2 texts per 100 gaps" format mentioned in the README likely refers to practice workbook material, not an official exam specification. No institution found uses exactly this format.

---

## Open questions

- **Q-33** Should the app's exam simulation mode emulate a specific institution's format, or should it offer configurable parameters (number of texts, gaps per text, total time)? Configurable parameters would cover all institutions but add design complexity.
- **Q-34** Should the app enforce the onSET's "no backward navigation" rule in exam mode, or allow learners to navigate back within a text (but not between texts)?

---

## Recommendations

- **R-33** [FIRST VERSION] Implement the exam simulation mode with the **75-gap format** (3 texts × 25 gaps, 30 minutes total) as the default. This matches the most common Studienkolleg entrance exam format (FU Berlin, Marburg, and broadly representative of 75–80 gap exams nationwide). It is also a manageable size for learners who have progressed through several stages.
- **R-34** [FIRST VERSION] Add the **onSET format** (8 texts × 20 gaps, 5 minutes per text, no backward navigation) as a second exam simulation profile. This is the most precisely defined format, matches our computer-based platform, and is directly relevant for learners who will take the onSET for placement.
- **R-35** [LATER] Allow configurable exam parameters (text count, gap count, time) so learners can match their specific institution's format. This is a later-version feature — the two default profiles (75-gap Studienkolleg and 160-gap onSET) cover the majority of use cases.
- **R-36** [FIRST VERSION] The exam simulation mode should only be available after the learner has completed a minimum number of stages (to be determined). Presenting a 75-gap or 160-gap exam to an A1 learner would produce floor effects (T-06) and serve no learning purpose.
- **R-37** [FIRST VERSION] Binary scoring in exam mode must enforce exact spelling, including capitalisation and umlauts. ae/oe/ue must *not* be accepted as valid in exam simulation mode, regardless of how Q-06 is resolved for practice exercises. This matches all institutional scoring rules found.
