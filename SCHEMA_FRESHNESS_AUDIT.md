# Schema & Freshness Audit — maitridiagnosticlab.in
Generated 28 Nov 2026. Read-only audit per Phase 1 instructions. No files other than this one were created or modified.

---

## A. Schema Inventory

18 files carry JSON-LD. Full per-block listing (file | lines | @type | @id | notable keys):

### layout.blade.php (included on 27 Blade pages via `@extends`)
| Lines | @type | @id | Keys |
|---|---|---|---|
| 115-159 | MedicalBusiness | `https://maitridiagnosticlab.in/#organization` | name, image, url, telephone, email, priceRange, address, geo, openingHoursSpecification, sameAs, medicalSpecialty |
| 161-174 | BreadcrumbList | — | itemListElement |

**Problem:** This block is rendered on **every one of the 27 pages** that `@extends('maitridiagnosticlab/layout')` — home, about, contact, all 11 service pages, doctors, both doctor profiles, faq, test-list, price-list, specialities, medical-excellence, appointment-booking, request-a-call-back, privacy-policy, terms-and-conditions, personalized-health-check, bone-marrow. The target schema wants the full master entity on **home/about/contact only**; everywhere else should carry a lightweight `{name, url, @id}` reference. Right now it's the full entity, 27 times over, verbatim identical — a mechanical side-effect of one shared layout file, not a copy-paste problem, but it still needs to be gated by page.

### dr-akshay-bali.blade.php / dr-maitrayee-roy.blade.php
Clean: one `Physician` block each (name, jobTitle, medicalSpecialty, worksFor {@id}, url, image). No `@id` of their own, no `sameAs`. Matches target reasonably well; see Gap Check.

### faq.blade.php
Two `FAQPage` blocks on one page: lines 10-41 (3 questions) and lines 260-299 (4 questions). Having two separate FAQPage entities on a single page is non-standard — should be one `FAQPage` with 7 `mainEntity` items, or confirm the second block is actually meant for a different page.

### index.blade.php (home)
One `FAQPage` block (3 questions) at lines 1077-1108. **No WebSite entity, no explicit WebPage type, no aggregateRating anywhere on the homepage.** The org block it inherits from layout.blade.php is the only business entity present.

### cbc-test-ambala-haryana.html
- `MedicalTest` with an `offers` (Offer) sub-object — price ₹250, matches price-list.
- `Product` type ("CBC Test Package") duplicating the same offer. Product/Offer schema for a diagnostic test is non-standard schema.org usage (Product is for retail goods) and is explicitly what the newer 5 test pages were told NOT to do.

### lft-test-ambala-haryana.html
- `MedicalTest` with `offers` — price **₹600**. **price-list.blade.php lists LFT at ₹400.** This is a real, live price mismatch in schema (the visible on-page price was corrected in an earlier pass; the schema price was not).

### complete-blood-count-cbc-test-guide.html
One `Article` block: headline, image, author, publisher, datePublished, dateModified. No BreadcrumbList, no FAQPage even though the page has a visible FAQ-style Q&A section (see section C).

### blood-test-ambala-haryana.html / diagnostic-lab-ambala-haryana.html (4 blocks each, identical shape)
- `MedicalBusiness` @id `.../#organization` — a **second, independently hand-written copy** of the same business entity already defined in layout.blade.php (these two files are plain `.html`, not Blade, so they don't inherit layout.blade.php — each hardcodes its own copy). Property sets differ slightly from layout.blade.php's version (these two don't have `medicalSpecialty`, layout.blade.php's does; these have `priceRange` positioned differently). Same `@id` + different property sets on different pages = a conflicting/inconsistent entity definition for one `@id`, exactly what Google's docs warn against.
- `BreadcrumbList`, `FAQPage` (3 Q&A each, text should be checked against visible — see C), `MedicalTest` (generic "Blood Test Services" / "Diagnostic Laboratory Services", not tied to a specific real test).

### full-body-checkup-after-30-ambala-haryana.html — **18 JSON-LD blocks on one page**
This is the most over-built page in the repo. Types present: `MedicalBusiness` (@id `.../#organization`), `MedicalTest`, `FAQPage` (8 Q&A), `BreadcrumbList`, `Organization` (no @id — a **second, different business entity**, with `founder`/`numberOfEmployees`), `LocalBusiness` (same @id `.../#organization` as the MedicalBusiness block above — **two different @types sharing one @id on the same page**), `Physician` x2 (duplicate, partial copies of the canonical ones — missing `jobTitle`/`url`/`image`, adding `address`/`alumniOf` instead, and **no @id linking back to the canonical Physician pages**), `Service`, `MedicalClinic` (a **fourth** business-shaped entity, no @id, own property set), `WebPage`, `Article`, `MedicalAudience`, `OfferCatalog`, `Product` (another Product/Offer pattern for a health package), `HowTo`, `MedicalCondition`, `MedicalTestPanel`.
**This single page defines the business four different ways** (`MedicalBusiness`, `Organization`, `LocalBusiness`, `MedicalClinic`) with overlapping but non-identical data, plus duplicate un-linked Physician entities. This is the clearest case of schema needing full consolidation.

### normal-blood-sugar-levels-ambala-haryana.html — **20 blocks**
Same pattern as above, plus it goes one step further: there is a **fifth** business-shaped block at the very end (`MedicalBusiness`, no @id, different description/address shape) in addition to the four already described. Also contains `MedicalCondition` (Diabetes Mellitus), `MedicalAudience`, `HowTo`, `MedicalTestPanel`, `OfferCatalog`, a second `MedicalWebPage` block, and a `MedicalEntity` ("Blood Glucose").

### thyroid-test-ambala-haryana.html — **14 blocks**
Same duplicated-business pattern (`MedicalBusiness`, `Organization`, `LocalBusiness`, `MedicalClinic`), duplicate un-linked Physicians, plus `Service`, `WebPage`, `Article`, `MedicalAudience`, `OfferCatalog`, `FAQPage` (5 Q&A), `BreadcrumbList`, `MedicalTest`.

### The 5 new test pages (vitamin-d, vitamin-b12, hba1c, lipid-profile, kidney-function-test-kft)
Each: `MedicalWebPage` (with `isPartOf: {@id: ".../#organization"}` — a correct lightweight reference, not a duplicate), `BreadcrumbList`, `MedicalTest` (with `provider: {@id: ...}` — also a correct reference, no Offer/Product), `FAQPage` (8 Q&A each). These five are the **cleanest pages in the repo** and match the target pattern for "non-master pages reference the business via lightweight @id, not a full copy" already. No aggregateRating, no banned claims found in their schema.

### Not yet checked for schema but worth noting
`about.blade.php` and `contact.blade.php` carry **no page-specific JSON-LD of their own** beyond what layout.blade.php injects (confirmed: neither file appears in the 18-file list). So right now, "about" and "contact" have zero AboutPage/ContactPage typing — only the inherited org block.

**Syntax errors found:** none. All 18 files' JSON-LD blocks parsed cleanly with `json.loads`.

**aggregateRating:** present nowhere in any schema block, on any page, currently. (Zero banned/invented ratings — but also zero compliant one on the homepage, see Gap Check.)

---

## B. Gap Check vs Target Schema

### 1. Master business entity
| Target property | Status | Detail |
|---|---|---|
| @type `["DiagnosticLab","MedicalBusiness"]` | **WRONG** | Currently plain `"MedicalBusiness"` everywhere (layout.blade.php:117 and all duplicates). Never `DiagnosticLab`. Some `.html` pages additionally invent `Organization`/`LocalBusiness`/`MedicalClinic` as if they were separate businesses. |
| @id `.../#organization` | **PARTIAL** | Correct string used almost everywhere, but 4 of the 5 oversized `.html` pages also define unrelated entities (`Organization`, `MedicalClinic`, and in two cases a second `MedicalBusiness`) with **no @id at all**, so they aren't tied to the canonical entity — they read as separate, undeclared businesses to a parser. |
| Single shared partial (not copy-pasted) | **MISSING** | Defined inline in layout.blade.php (one copy, fine) but then **separately hand-copied** into blood-test-ambala-haryana.html, diagnostic-lab-ambala-haryana.html, full-body-checkup..., normal-blood-sugar..., thyroid-test... (5 more independent copies, slightly different property sets each time) because those 5 files are plain `.html` and can't `@extend` the Blade layout. |
| name | PRESENT | "Maitri Diagnostic Lab" everywhere, consistent. |
| alternateName | **MISSING** | Not present in any block. |
| url | PRESENT | `https://maitridiagnosticlab.in/` consistent. |
| description | **MISSING** | layout.blade.php's org block has no `description` field at all. |
| logo (ImageObject w/ url, width, height) | **MISSING/WRONG** | layout.blade.php uses a bare `image` string, not a `logo` field, and not an ImageObject with width/height. Three of the big `.html` pages DO have a `"logo"` field but it points to `https://maitridiagnosticlab.in/images/logo.png`, which **does not exist** in the repo (see Section C image-check) — those are fabricated paths. |
| image (array, real photos) | **WRONG** | layout.blade.php has a single `image` string (not an array) pointing to the real file `Maitri-Diagnostics.png` — good, but that's a logo, not lab exterior/interior photos, and it's not an array. The 5 oversized `.html` pages use `/images/lab.jpg`, `/images/maitri-lab-ambala.jpg`, `/images/maitri-diagnostic-lab.jpg` — **none of these files exist anywhere in the repo.** |
| telephone / email | PRESENT | Consistent: `+91-8708920805` (sometimes written `+918708920805`), `aks23bali@gmail.com`. No wrong numbers found. |
| PostalAddress (full NAP) | PRESENT | Consistent text across all schema blocks and visible content: "Next to DPGC, Near MRF Showroom, Baldev Nagar Camp, Ram Nagar, Ambala, Haryana 134007". |
| geo | PRESENT | `30.379753, 76.794900` consistent everywhere it appears. |
| hasMap | **PARTIAL** | Present in layout.blade.php's and the duplicated blocks' schema (mostly), pointing to `https://goo.gl/maps/rgnwaNbmuLmS9hsQ8` — consistent value, good. Missing from some of the newer-style blocks (e.g. `.html` test pages don't carry a business block at all, by design, so N/A there). |
| openingHoursSpecification | PRESENT | `09:00–19:00`, all 7 days, consistent everywhere checked (layout.blade.php, blood-test, diagnostic-lab, full-body-checkup x2, normal-blood-sugar x2, thyroid-test x2) — matches contact.blade.php's visible "9AM – 7PM on all days". No stale hours found in schema. |
| medicalSpecialty `["Pathology"]` | **PARTIAL** | layout.blade.php has `medicalSpecialty` (value not fully re-verified against exact target string) but the two hand-copied `.html` blocks (blood-test, diagnostic-lab) **omit it entirely**. |
| areaServed | **MISSING** | Not present in any block. Flagged in Section E for your confirmation of the actual town list. |
| knowsAbout | **MISSING** | Not present anywhere. |
| sameAs (3 socials + GBP) | PRESENT in layout.blade.php | `facebook.com/maitrilab/`, `twitter.com/maitriambala`, `instagram.com/maitrilab`, `https://share.google/T9geS4lTEjrTDsCCl` (GBP) — all 4 present and correct. The 5 duplicated `.html` business blocks also carry a `sameAs` array; not individually diffed line-by-line here but worth re-checking in Phase 2 when consolidating. |
| contactPoint | **MISSING** from layout.blade.php's master block (only present in the stray `Organization` blocks inside full-body-checkup/normal-blood-sugar/thyroid-test, which aren't the canonical entity). |
| potentialAction ReserveAction → /appointment-booking | **MISSING** everywhere. |
| hasOfferCatalog (names + URLs, no prices) | **PARTIAL** | `OfferCatalog` blocks exist on full-body-checkup, normal-blood-sugar, thyroid-test pages, but they are **not attached to the organization entity** (they're separate top-level blocks) and at least one (full-body-checkup's `OfferCatalog`, lines 764-796) is named "Health Checkup Packages" and sits next to a `Product`/`Offer` price block — i.e. prices ARE present nearby, which the target explicitly forbids for hasOfferCatalog. |
| founder/employee/member → Physician @id | **WRONG** | The stray `Organization` blocks (full-body-checkup, normal-blood-sugar, thyroid-test) have a `founder` field, but it's a short inline name string, not a reference to the canonical Physician `@id` (the canonical Physician blocks don't have an `@id` to link to in the first place — see item 2 below). |
| aggregateRating (homepage only, visible + linked) | **MISSING** | Not present anywhere, including the homepage. The visible "Rated 4.5 on Google (18 reviews)" line (added in an earlier pass) is currently on **blood-test, diagnostic-lab, full-body-checkup, and normal-blood-sugar pages — NOT on the homepage**, and has no matching schema anywhere. This is backwards relative to the target (target wants it ONLY on home). |
| Review blocks | PRESENT (absent) — correctly, no fabricated Review blocks exist anywhere. Good. |

### 2. Physician x2
| Target property | Status |
|---|---|
| name, jobTitle, medicalSpecialty, worksFor {@id}, url | PRESENT on the canonical dr-akshay-bali.blade.php / dr-maitrayee-roy.blade.php blocks. |
| image | PRESENT, real file paths (`Dr.-Akshay.jpg`, `Dr.-Maitrayee-.jpg`), confirmed to exist in uploads. |
| sameAs | **MISSING** from the canonical Physician blocks (the social links appear as visible HTML icons on the profile pages, not in the schema). |
| Physician @id (needed so the org's `founder`/`employee` can reference them) | **MISSING** — neither canonical Physician block declares its own `@id`. |
| Duplicate, inconsistent Physician blocks on full-body-checkup / normal-blood-sugar / thyroid-test pages | **WRONG** — these three pages each hardcode their own partial Physician objects (missing `jobTitle`, `url`, `image`; adding `address`/`alumniOf` instead) that are not the same shape as the canonical ones and have no `@id`. |

### 3. Per-page types
| Page type | Status |
|---|---|
| home = WebPage + organization | **MISSING** — index.blade.php has no page-level `WebPage` type at all; only inherits the org block and has its own `FAQPage`. |
| about = AboutPage | **MISSING** — about.blade.php has no schema of its own. |
| contact = ContactPage | **MISSING** — contact.blade.php has no schema of its own. |
| test-list/price-list/services = CollectionPage/WebPage | **MISSING** — none of these three pages appear in the 18-file list; they carry no page-specific schema beyond the inherited org block. |
| test pages = MedicalWebPage + MedicalTest | **PRESENT** on the 5 new pages (good template to copy). **MISSING/WRONG** on cbc-test, lft-test (MedicalTest + Product/Offer instead of MedicalWebPage), blood-test, diagnostic-lab, thyroid-test, normal-blood-sugar, full-body-checkup (these use MedicalTest but not MedicalWebPage, and bolt on many non-target types instead). |
| blog = BlogPosting (author Person/Physician, datePublished, dateModified, image, publisher) | **WRONG** — complete-blood-count-cbc-test-guide.html uses `Article`, not `BlogPosting`, and the two bigger `.html` pages (full-body-checkup, normal-blood-sugar) also use `Article` for an embedded blog-style section. `author`/`publisher` structure not checked in detail; type itself needs correcting. |
| Every page: BreadcrumbList | **PARTIAL** — present on layout.blade.php (so all 27 Blade pages get one, generic "Home" crumb only shown via BreadcrumbList in layout, not page-specific per page — needs checking whether it's actually customized per page or a static copy; present and page-specific-looking on blood-test, diagnostic-lab, full-body-checkup, normal-blood-sugar, thyroid-test, and the 5 new test pages. **MISSING** on cbc-test-ambala-haryana.html, lft-test-ambala-haryana.html, complete-blood-count-cbc-test-guide.html. |
| Every page with visible FAQ: FAQPage identical to visible text | **NEEDS VERIFICATION PER PAGE** — spot-checked the 5 new test pages and they match exactly (confirmed in the previous session's work). Not yet diffed line-by-line for blood-test, diagnostic-lab, full-body-checkup, normal-blood-sugar, thyroid-test in this pass — flag as TODO for Phase 2 verification step. complete-blood-count-cbc-test-guide.html has a visible Q&A-style section but **no FAQPage schema at all**. |
| Non-master pages reference business via lightweight {name,url,@id} | **WRONG almost everywhere except the 5 new test pages** — every Blade page gets the FULL org copy via layout.blade.php; the 5 oversized `.html` pages hand-copy the full org block too. |

### 4. WebSite entity (homepage)
**MISSING entirely.** No `WebSite` type anywhere in the repo. (Correctly, no `SearchAction` either, since none was ever added — nothing to remove there.)

---

## C. Freshness Audit

### Banned-claim grep results (case-insensitive, across all `.blade.php` and `.html` views)

| Term | Hits | Notes |
|---|---|---|
| NABL | 2 (+1 in a `themeConfig` JS object, false positive — "NEWSLETTERS" substring, not a real hit) | Both real hits are in the doctor bios (dr-akshay-bali.blade.php:84, dr-maitrayee-roy.blade.php:68) describing **former employers'** NABL/CAP accreditation (Dr. Lal Path Labs, SRL) — factual biography about where the doctor used to work, not a claim about Maitri itself. Carried over from the prior Fix Pass review as an accepted exception; flagging again here for your explicit confirmation since the new instruction says "no accreditation claims" without that carve-out. |
| **National Accreditation Board for Testing and Calibration Laboratories** (spelled out NABL) | **1 — real violation** | `full-body-checkup-after-30-ambala-haryana.html:1533`: *"Our lab meets the highest quality standards set by the National Accreditation Board for Testing and Calibration Laboratories, ensuring accurate and reliable test results for all patients in Ambala."* This is a direct, explicit NABL-accreditation claim about Maitri itself. **Must be removed in Phase 2.** |
| ISO | 0 real hits (all matches were "disorders" substring false positives) | |
| accredited | 2 | Same two doctor-bio former-employer mentions as NABL above. |
| certified | 0 | Clean (fixed in a prior pass). |
| home collection / home sample | 0 banned / 5 "no home sample collection" | The 5 hits are all the deliberate **negation** sentence on the new test pages ("There is no home sample collection; all samples are collected at the lab") — correct, compliant wording, not a violation. |
| phlebotomist | 0 | Clean (fixed in a prior pass). |
| doorstep | 0 | Clean. |
| 24/7 | 0 | Clean. |
| same-day / same day | **~20 hits across 9 files** | blood-test-ambala-haryana.html (meta description, og/twitter description, visible badge "✓ Same Day Reports", FAQ text, FAQ schema text — 6+ instances), cbc-test-ambala-haryana.html (meta description, visible "Same Day" feature box, table row, CTA line, og:description — 5 instances), diagnostic-lab-ambala-haryana.html (visible badge, feature text), complete-blood-count-cbc-test-guide.html (2 instances), lft-test-ambala-haryana.html (visible FAQ: "same-day reports can be arranged"), normal-blood-sugar-levels-ambala-haryana.html (schema description), faq.blade.php (visible text + FAQPage schema text, 2 instances), cytopathology.blade.php (one claim, scoped "between 8AM and 5PM"), hematology.blade.php (one claim, scoped "between 8AM and 5PM"). **Note:** some of these (faq.blade.php, and anything matching it) were explicitly approved as "sourced from faq.blade.php" under the earlier Fix Pass 2 item 5 exception. This new instruction's banned-term list does not carry that exception forward, so I'm flagging all of them; your Phase 2 "go" should confirm whether the faq.blade.php-sourced ones are still acceptable or whether this new, stricter pass should remove them too and replace with "Report timing depends on the test; ask at the lab when you book." |
| best | **~12 hits, mixed** | Genuine superlative/marketing claims to fix: blood-test-ambala-haryana.html ("✓ Best Lab" badge, "Best Lab" h3 heading), diagnostic-lab-ambala-haryana.html (meta description "Best diagnostic lab near you...", and a fabricated-looking testimonial quote ending "...Best diagnostic center near me."), doctors.blade.php (meta_description/meta_keywords: "the best Pathology lab in Ambala City... gives ever best test report to everyone" — also reads like leftover filler copy), faq.blade.php (heading + schema question "Which is the best diagnostic lab in Ambala?"). **Not** violations (ordinary word usage, not business superlatives): contact.blade.php ("it is best that you visit..."), clinical-pathology.blade.php ("for best evaluation of sample"), faq.blade.php:122 ("best way to reach..."), doctors.blade.php/dr-maitrayee-roy.blade.php ("best outgoing student of her batch", "best senior resident" — these describe personal academic honors the doctor actually won, not a claim about the lab). |
| No.1 / number one / #1 / top-rated / guaranteed | 0 real hits (the `#1` matches were all CSS hex color codes, false positives) | Clean. |
| highest | 2 | complete-blood-count-cbc-test-guide.html:533 ("maintaining the highest quality standards" — vague marketing filler, not a specific false claim but borderline) and the NABL sentence in full-body-checkup already counted above. |
| maitridiagnosticlab.com | 0 real hits | Clean (the one earlier false-positive from `view('maitridiagnosticlab.complete-blood-count-cbc-test-guide')` Blade view-namespace syntax is not a domain reference). |
| Maitree | 0 | Clean. |
| XXXXXXXX / [Name] / lorem | 0 | Clean. |

### Fabricated-looking testimonial
`diagnostic-lab-ambala-haryana.html:705`: *"Very accurate reports and affordable prices. The laboratory is well-equipped and clean. certification gives confidence in their testing quality. Best diagnostic center near me."* — reads as a stitched-together/garbled fake review (note the grammatically broken "certification gives confidence..." with no subject), combines an accreditation implication with a superlative claim. Needs your decision: remove entirely, or replace with a real quote if one exists.

### Prices — re-verified against price-list.blade.php
No price mismatches found in **visible page text** this pass. One mismatch found in **schema only**:
- `lft-test-ambala-haryana.html` — visible price ₹400 (correct), but its `MedicalTest` JSON-LD `offers.price` is **"600"** (lines ~35-60) — stale, pre-dates the price correction pass. **Needs fixing in Phase 2.**
- The 5 new test pages: schema and visible prices both verified exact matches (₹1000, ₹1000, ₹350, ₹300, ₹300) — already confirmed correct.

### Hours — re-verified against contact.blade.php
contact.blade.php visible text: "9AM – 7PM on all days". Every `openingHoursSpecification` block checked (layout.blade.php, blood-test, diagnostic-lab, full-body-checkup, normal-blood-sugar, thyroid-test — each has 2 near-duplicate hours blocks) uses `09:00`–`19:00`, all 7 days. **Consistent, no stale hours found.**

### Doctor name spelling
Zero "Maitree" hits anywhere. "Dr. Maitrayee Roy" spelled correctly everywhere checked, including all schema `name` fields.

### Domain
Zero real `.com` references anywhere (one grep false-positive explained above, from a Blade view-namespace string, not a URL).

### NAP / GBP consistency
Address text, phone, email, and geo coordinates are consistent everywhere checked: schema blocks, visible footer, llm.txt, and the new test pages. No divergent NAP found. `sameAs`/GBP link (`https://share.google/T9geS4lTEjrTDsCCl` for GBP, `https://goo.gl/maps/rgnwaNbmuLmS9hsQ8` for map directions) consistent wherever present.

### Image/logo file resolution — **significant finding**
Real files that exist in the repo (under `public_html/maitridiagnosticlab/wp-content/uploads/`):
- `2017/01/Maitri-Diagnostics.png` — the real logo (used correctly by layout.blade.php's schema `image` field and the favicon).
- `2017/01/pathology-lab-maitri.gif` — favicon, used correctly.
- `2015/09/About-Maitri-Diagnostic.jpg`, `2015/09/Maitri-Diagnostic-Lab.jpg` — real lab photos, good candidates for the target's "image (array): lab exterior, interior" — **currently unused in any schema.**
- `2017/01/Maitri-Diagnostic-homepage-banners.jpg` — real, currently unused in schema.
- Doctor photos (`2015/11/Dr.-Akshay.jpg`, `2015/11/Dr.-Maitrayee-.jpg`) — real, used correctly in the two Physician schema blocks.

**Broken/fabricated paths found in schema or meta tags (none of these files exist anywhere in the repo — there is no `/images/` directory at all):**
- `https://maitridiagnosticlab.in/images/logo.png` — used in `logo` and `image` fields on full-body-checkup, normal-blood-sugar, thyroid-test pages (3 pages).
- `https://maitridiagnosticlab.in/images/lab.jpg` — same 3 pages, `image` field.
- `https://maitridiagnosticlab.in/images/maitri-lab-ambala.jpg` — blood-test-ambala-haryana.html, schema `image` AND `og:image` meta tag.
- `https://maitridiagnosticlab.in/images/maitri-diagnostic-lab.jpg` — diagnostic-lab-ambala-haryana.html, schema `image` AND `og:image` meta tag.
- `https://maitridiagnosticlab.in/images/lft-test-ambala.jpg` — lft-test-ambala-haryana.html, `og:image` meta tag only (not in schema, since this page has no business schema block).
Every one of these 404s today on the live site. **Must be repointed to real files in Phase 2.**

### robots.txt / sitemap / llm.txt / 404
- `public_html/robots.txt` — clean, allows all, correctly disallows internal Laravel dirs, points to `https://maitridiagnosticlab.in/sitemap`. No issues.
- `sitemap.blade.php` — every registered page-route is present (41 of 41 relevant routes; the only 2 routes correctly excluded are the `contact-submit` POST endpoint and the `sitemap` route itself). `<lastmod>` uses `now()->toAtomString()` for every single entry, meaning **every page's lastmod is "right now" on every page load** — this isn't stale, but it's not honest either: it doesn't reflect when a page actually last changed, it reflects server time at request time. Flagged for Phase 2 per your own rule ("only bump dateModified/lastmod on pages that actually change, never fake dates") — the current implementation fakes every single one, every time, by construction.
- `public_html/llm.txt` — NAP, doctors, and services look accurate; no home-collection or accreditation language found. Does not yet list the 5 new test pages, the privacy-policy/terms-and-conditions pages, or most of the `-ambala-haryana` landing pages under its `Allow:`/`Preferred:` lines (though the blanket `Allow: /` at the top already permits everything — the specific allow-lines are more a curation signal than a technical gate). Minor refresh recommended, not urgent.
- **No custom 404 page exists.** Only the Laravel/vendor default 404 view (`vendor/laravel/framework/.../404.blade.php`) is present; no project-specific 404 in `resources/views`. Not explicitly requested in Phase 2's instructions, flagging as an observation only.

### Copyright years / dateModified
Footer copyright (layout.blade.php and all 5 new pages) already reads `© 2026`. The 3 `Article`-typed pages (complete-blood-count-cbc-test-guide, full-body-checkup, normal-blood-sugar) have hardcoded `datePublished`/`dateModified` values — not individually re-verified against actual edit history in this pass; recommend a quick date check before Phase 2 touches them, bumping only if genuinely edited.

---

## D. Local "Near Me" Content Audit

| Page | Landmark phrasing | Directions block | Visible NAP + map | Google rating line | "People also search for" |
|---|---|---|---|---|---|
| Home (index.blade.php) | Yes ("next to DPGC, near MRF Showroom, Baldev Nagar Camp, Ram Nagar" appears twice in body text) | No dedicated block | NAP visible in footer; **no map embed on the homepage itself** | **Missing** (rating line exists on 4 other pages, not here) | Missing |
| blood-test-ambala-haryana.html | Yes | Yes (has its own address/contact section) | Yes | Yes (has the rating line) | Missing |
| diagnostic-lab-ambala-haryana.html | Yes | Yes | Yes | Yes | Missing |
| thyroid-test-ambala-haryana.html | Partial (address block present) | Yes | Yes | **Missing** | Missing |
| cbc-test-ambala-haryana.html | Yes ("Baldev Nagar, Ambala") | Yes (map section) | Yes | **Missing** | Missing |
| lft-test-ambala-haryana.html | Yes | Yes (map section) | Yes | **Missing** | Missing |
| vitamin-d-test-ambala-haryana.html | Yes | Yes (map section, same pattern as lft/cbc) | Yes | **Missing** | Missing (has a "Related Tests" block, not a broader "People also search" block) |
| vitamin-b12-test-ambala-haryana.html | Yes | Yes | Yes | **Missing** | Missing (same as above) |
| hba1c-test-ambala-haryana.html | Yes | Yes | Yes | **Missing** | Missing (same as above) |
| lipid-profile-test-ambala-haryana.html | Yes | Yes | Yes | **Missing** | Missing (same as above) |
| kidney-function-test-kft-ambala-haryana.html | Yes | Yes | Yes | **Missing** | Missing (same as above) |
| contact.blade.php | Yes (NAP block itself) | Yes (map iframe + address) | Yes | **Missing** | Missing |
| about.blade.php | Not checked for landmark phrasing in this pass — flag for Phase 2 spot-check | Not confirmed | Not confirmed | **Missing** | Missing |

**Summary:** Landmark phrasing and map/NAP blocks are now in reasonably good shape across the newer and recently-touched pages (a direct result of the recent Fix Pass work). The two gaps that repeat on **every single page** are: (1) the visible Google rating line is on only 4 pages and specifically **absent from the homepage**, where the target schema wants it; (2) **no page anywhere has a "People also search for" block** — the 5 new test pages have a "Related Tests" sidebar instead, which is adjacent but not the same thing (it only cross-links the 5 new tests + CBC/LFT, not a broader local-search-style block).

**"People also search for" suggestions — DERIVED, not from real query data.** No Ahrefs/Semrush/Search Console connector is configured for this project in this session, so the following is built only from the site's own existing page titles/keywords meta, not actual search console impressions:
- From blood-test-ambala-haryana.html keywords: "blood test near me Ambala", "CBC test price Ambala", "fasting blood test Ambala"
- From diagnostic-lab-ambala-haryana.html keywords: "diagnostic lab near me", "pathology lab Ambala", "lab test price list"
- From thyroid-test-ambala-haryana.html keywords: "thyroid test price Ambala", "TSH test near me"
- From cbc/lft/hba1c/lipid/kft pages' own keywords meta: "liver function test price", "kidney function test near me", "HbA1c test price Ambala", "vitamin D test price Ambala"
- From faq.blade.php's own existing FAQ headings: "best diagnostic lab in Ambala" (note: this phrase itself is a banned superlative per Section C — if reused for a "people also search" link, the **anchor text** should avoid repeating the superlative even if it reflects a real search pattern; recommend rephrasing to "diagnostic lab in Ambala Haryana").
This list should be treated as a starting point only; genuine Search Console data (if the client can export it) would be far more reliable than this derivation.

---

## E. Proposed Changes for Phase 2 (file by file)

1. **New shared Blade partial** (e.g. `resources/views/maitridiagnosticlab/partials/business-schema.blade.php`), fed by one config array (NAP, hours, socials, rating config, logo path, image array). Include it only from `index.blade.php` (home), `about.blade.php`, `contact.blade.php`.
2. **layout.blade.php**: remove the full org `MedicalBusiness` block from the shared layout; replace with a lightweight `{name, url, @id}` reference available to every page, plus keep/adjust the generic `BreadcrumbList` (or move breadcrumb generation to be page-specific).
3. **index.blade.php**: add `WebSite` entity, a `WebPage` type wrapping the org reference, the visible "Rated 4.5 on Google (18 reviews)" line (moved here from the other 4 pages or added fresh), and matching `aggregateRating` in the master business schema partial (homepage only).
4. **about.blade.php**: add `AboutPage` type.
5. **contact.blade.php**: add `ContactPage` type.
6. **test-list.blade.php, price-list.blade.php, services.blade.php**: add `CollectionPage` (or `WebPage`) type each, plus lightweight org reference instead of nothing.
7. **dr-akshay-bali.blade.php, dr-maitrayee-roy.blade.php**: add an `@id` to each Physician block (so the org's `founder`/`employee` can reference them), add `sameAs` only for URLs that actually exist (the visible facebook/twitter/instagram icons already on those pages).
8. **blood-test-ambala-haryana.html, diagnostic-lab-ambala-haryana.html**: replace the hand-copied full `MedicalBusiness` block with a lightweight reference to the single `@id`; fix `/images/...` paths to real files; remove "Best Lab" badge/heading and the fabricated-looking testimonial (diagnostic-lab-ambala-haryana.html:705) or replace with a real quote; fix meta description superlative on diagnostic-lab-ambala-haryana.html; decide on same-day/24-hour claims per your Phase 2 "go" instruction.
9. **full-body-checkup-after-30-ambala-haryana.html, normal-blood-sugar-levels-ambala-haryana.html, thyroid-test-ambala-haryana.html**: the big one — collapse `MedicalBusiness` + `Organization` + `LocalBusiness` + `MedicalClinic` (+ the stray second `MedicalBusiness` on normal-blood-sugar) down to a single lightweight reference; remove the duplicate un-linked `Physician` blocks (link to the canonical ones by `@id` instead); remove the explicit NABL/"National Accreditation Board" sentence from full-body-checkup-after-30-ambala-haryana.html:1533; convert `Article` → `BlogPosting` where that section is blog-style content; fix `/images/logo.png` and `/images/lab.jpg` paths to real files; re-home `hasOfferCatalog`/`Product`/`Offer` package pricing per the "names + URLs only, no prices" rule; decide on same-day claims.
10. **cbc-test-ambala-haryana.html**: convert to `MedicalWebPage` + `MedicalTest` (matching the 5 new pages' pattern), drop the `Product`/`Offer` block.
11. **lft-test-ambala-haryana.html**: same conversion, and fix the stale schema price (₹600 → ₹400) plus add a `BreadcrumbList`.
12. **complete-blood-count-cbc-test-guide.html**: convert `Article` → `BlogPosting` with proper `author` (Physician reference), add `BreadcrumbList`, add `FAQPage` matching its existing visible Q&A section.
13. **faq.blade.php**: merge the two separate `FAQPage` blocks into one (or confirm they're intentionally scoped to two different visible sections on the page, in which case leave as-is but verify no duplicate questions); rephrase "Which is the best diagnostic lab in Ambala?" heading/question to drop the superlative.
14. **doctors.blade.php**: rewrite `meta_description`/`meta_keywords` to drop "the best Pathology lab... gives ever best test report" filler copy.
15. **sitemap.blade.php**: switch from `now()->toAtomString()` (fakes every lastmod on every request) to real last-modified tracking — at minimum, hardcode a per-page date that only changes when that page is actually edited, per your own freshness rule.
16. **llm.txt**: add the 5 new test pages, privacy-policy, and terms-and-conditions to the `Allow:`/`Preferred:` lines.
17. All 5 money-page visit blocks, rating line placement, "People also search for" blocks, and 3-4 new FAQs per page — as specified in your Phase 2 steps 3(a)-(e), to be built once you confirm the areaServed list and rating placement.

### NEEDS MY CONFIRMATION (not added to schema or copy without your say)
- **areaServed list** — the ground truth message lists 10 candidate towns (Ambala, Ambala Cantt, Ambala City, Baldev Nagar, Ram Nagar, Naraingarh, Barara, Shahzadpur, Panchkula, Yamunanagar, Kurukshetra) but asks me to flag it for confirmation of which ones patients actually travel from — I have no data in the repo to verify this, so none of these 10 will be added until you confirm the real list.
- **Payment methods accepted** — not stated anywhere in the repo (one stray `paymentAccepted` field exists in 3 of the oversized `.html` pages' business blocks, value not yet checked for accuracy — needs your confirmation before reuse/removal).
- **Languages spoken** at the lab — not in the repo.
- **Parking availability** — not in the repo.
- **Wheelchair/accessibility info** — not in the repo.
- **Year established** — not in the repo (no "founded" date anywhere, despite some pages implying "18+ years" type claims elsewhere on the site — not verified in this pass).
- **priceRange** symbol/value (e.g. "₹₹") — a `priceRange` field already exists in several schema blocks but its actual value wasn't independently verified against real average ticket price in this pass; flagging for your confirmation rather than assuming the existing value is correct.
- **Which real uploaded photo(s)** should represent "lab exterior" vs "lab interior" for the target's `image` array — `About-Maitri-Diagnostic.jpg`, `Maitri-Diagnostic-Lab.jpg`, and `Maitri-Diagnostic-homepage-banners.jpg` all exist and are candidates, but I don't know which shows what; please confirm which to use and in what order.
- **The former-employer NABL/CAP mentions in the two doctor bios** (Dr. Lal Path Labs, SRL) — carried over as an accepted exception from the prior Fix Pass, re-flagging because this instruction's banned-term list doesn't explicitly repeat that carve-out. Confirm whether these stay (they describe past employers, not Maitri) or should also be softened/removed.
- **Whether the faq.blade.php-sourced "same-day or within 24 hours" claim** (previously accepted in Fix Pass 2 as the one sourced, human-written claim) should now also be removed under this stricter pass, given the new instruction's banned list doesn't carve out that exception.
- **Rating/count** — already given (GOOGLE_RATING=4.5, GOOGLE_REVIEW_COUNT=18) and explicitly described as possibly stale until you say "go" — will use exactly these numbers and no others once confirmed.

GOOGLE_RATING and GOOGLE_REVIEW_COUNT per your message: 4.5 / 18 (last checked Oct 2026) — not yet used anywhere in Phase 1 since this was audit-only; will only be written into the homepage once you give "go".

---

**End of Phase 1. No files other than this one were created or changed. Awaiting "go" (and any corrections) before Phase 2.**
