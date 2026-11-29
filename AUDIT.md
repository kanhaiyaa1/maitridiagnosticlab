# Maitri Diagnostic Lab — Full Site Audit

**Audit date:** 30 October 2026
**Scope:** Read-only. No files were edited, deleted, or created except this report.
**Codebase root:** `C:\lance\maitri` (Laravel app in `maitridiagnosticlab/`, static assets in `public_html/`)

---

## ⚠️ Ground-truth conflict found before anything else

The audit brief states the canonical domain is `https://maitridiagnosticlab.com`. **That is no longer true.** A live fetch today confirms:

| URL | Result |
|---|---|
| `https://maitridiagnosticlab.com/` | **301 → `https://www.shibaniair.com/`** (an unrelated third-party site, apparently an air-charter company) |
| `https://maitridiagnosticlab.com/sitemap` | 404 |
| `https://maitridiagnosticlab.com/cbc-test-ambala-haryana` | 404 |
| `https://maitridiagnosticlab.in/` | 200, real working site |
| `https://maitridiagnosticlab.in/sitemap` | 200, real sitemap, ~40 URLs |
| `https://maitridiagnosticlab.in/robots.txt` | 200, real robots.txt |

**`.com` has been lost and is now redirecting to a stranger's website.** This is not a stale premise — it is a live, active problem: every canonical tag, schema `url`/`@id`, and internal link in this codebase that points to `.com` (and there are **463 occurrences across 21 files**) is currently sending users and search engines to `www.shibaniair.com` instead of your site. `.in` is the only domain that actually works right now.

Everything below is written against **reality** (`.in` is live, `.com` is dead) rather than the brief's stated ground truth. This is flagged again in §8 "Needs your confirmation" — you may want to either re-acquire `.com` or formally retire every reference to it; right now the site is bleeding link equity and traffic to an unrelated business on every page that links to `.com`.

---

## 1. Executive summary — top 10 issues by impact

| # | Issue | Impact |
|---|---|---|
| 1 | **`.com` domain lost, now redirects to `www.shibaniair.com`.** 463 references to `.com` across 21 files (canonicals, schema URLs, internal links, meta descriptions) all send users/crawlers to a stranger's site. | Critical — active traffic/link-equity leak, brand confusion |
| 2 | **Site's own primary `LocalBusiness` schema contains another client's business data.** `layout.blade.php` lines 72-104: `"email": "connect@kanvtech.com"`, address `"B-810, 8th Floor, Northern Supremus, Bharucha Road, Off S.V. Road, Dahisar (East)"`, postcode `400068` — all belong to an unrelated Mumbai IT company (Kanvtech Solutions), not Maitri Diagnostic Lab. | Critical — wrong contact info served to Google and any caller/emailer who trusts the schema |
| 3 | **`public_html/llm.txt` has the same contamination**: `Contact: connect@kanvtech.com` and the Mumbai address, not Maitri's. | Critical — same root cause as #2 |
| 4 | **NABL/ISO/"accredited"/"certified" claims across 6+ pages**, contradicting the stated fact that the lab is not accredited. Many are broken sentence fragments (" Accredited", "-accredited", "Government-certified laboratory") suggesting a prior find-replace of the word "NABL" was done incorrectly, leaving the false claim intact with a grammar error on top. | Critical — false claim, legal/trust risk, plus visibly broken English |
| 5 | **Fabricated `aggregateRating`/`reviewCount` schema** (4.8★, 250–550 "reviews") in 5 files, plus fake-author `Review` blocks (`"name": "Satisfied Patient"`) in 2 files. | Critical — violates Google structured-data policy, risk of manual action penalty on the whole site |
| 6 | **Facebook Pixel fires broken on every page.** `layout.blade.php` lines 278–283 call `fbq('track', ...)` live, but the `fbq` base-snippet definition (lines 192–201) is wrapped in an HTML comment. This is the exact client-reported console error (`fbq is not defined`). | High — JS error on every page load, broken ad tracking/conversions |
| 7 | **Doctor name spelled two different ways sitewide**: "Dr. Maitrayee Roy" (older pages — `doctors.blade.php`, `index.blade.php`, `medical-excellence.blade.php`, and the profile page's own route slug `profile.dr-maitrayee-roy`) vs. "Dr. Maitree Roy" (all 7 newer landing pages, matching the brief's stated correct spelling). | High — E-E-A-T/trust inconsistency, confuses which name is real |
| 8 | **`dr-akshay-bali.blade.php`'s own meta description and keywords are copy-pasted from Dr. Maitrayee Roy's page** (`@section('meta_description','Dr. Maitrayee Roy is a pathologist...')` on Dr. Akshay Bali's page). | High — wrong doctor's bio shown in search snippets for his own page |
| 9 | **Two conflicting business schema blocks in `layout.blade.php`**: one `@type: LocalBusiness` with `@id` on `.in` and the Kanvtech address (see #2), one `@type: MedicalBusiness` with `@id` on `.com` and the *correct* Ambala address — different `@id`, different domain, different geo precision (`30.3752,76.7821` vs. the brief's `30.379753,76.794900`). | High — schema entity confusion, likely suppresses rich results |
| 10 | **Wayback Machine (archive.org) contamination is live on the production site.** The homepage and several templates pull images/CSS/JS through `web.archive.org` snapshot URLs, and the cached CSS/JS files in `wp-content/cache/minify/` literally contain Wayback Machine's injected `wombat` JavaScript and 2018-dated archive.org image URLs. Confirmed present on the *live* `.in` homepage today. | High — fragile (breaks entirely if archive.org blocks hotlinking), unprofessional if a visitor inspects source |

---

## 2. Critical fixes (legal / trust / broken)

### 2.1 — False accreditation claims (must remove — ground truth: lab is NOT accredited)

| File | Line(s) | Snippet | Fix |
|---|---|---|---|
| `blood-test-ambala-haryana.html` | 1521 | `Government-certified laboratory meeting international quality standards. All our testing procedures are validated and regularly audited for accuracy` | Remove sentence or replace with a true, verifiable claim (e.g. "equipped with modern diagnostic instruments") |
| `diagnostic-lab-ambala-haryana.html` | 327 | `Maitri Diagnostic Lab -  Accredited Pathology & Diagnostic Center` | Remove " Accredited" (note double space — remnant of a bad find/replace) |
| `diagnostic-lab-ambala-haryana.html` | 363 | `Accredited` (standalone heading) | Remove or replace heading entirely |
| `diagnostic-lab-ambala-haryana.html` | 461 | `we are a <strong class="text-danger">-accredited diagnostic center</strong>` | Remove fragment; the leading `-` confirms a word (likely "NABL") was deleted but "accredited" left behind |
| `diagnostic-lab-ambala-haryana.html` | 710–711 | `<h5>Accredited</h5> <p>Government-certified lab meeting international quality standards</p>` | Remove whole card/claim |
| `diagnostic-lab-ambala-haryana.html` | 1278 | `Accredited | ISO Certified | Trusted Diagnostic Center in Haryana` | Remove both false claims from this trust-bar line |
| `full-body-checkup-after-30-ambala-haryana.html` | 7, 18, 1002, 1231, 1443, 1809, 1836 | Multiple: meta description/og:description/H2/body text, all with the same " accredited" / "-accredited" fragment pattern | Strip every instance |
| `home-sample-collection-haryana.html` | 10, 31, 223, 244, 687, 775, 912, 1157–1158, 1381 | Same fragment pattern, 9 occurrences in one file, including JSON-LD FAQ answer text (lines 223, 687) and a schema `description` field (line 244) | Strip every instance, including inside the JSON-LD blocks — these are indexed as structured data, not just visible text |
| `normal-blood-sugar-levels-ambala-haryana.html` | 453, 943, 991, 1051, 1398, 1643, 1670 | Same pattern, including inside a JSON-LD `HowTo`/FAQ `text` field (line 453) | Strip every instance |
| `thyroid-test-ambala-haryana.html` | 7, 8, 18, 746, 1032, 1143, 1268, 1310 | Same pattern, including the page's own `<meta name="keywords">` (line 8: `"...accredited lab Ambala"`) | Strip every instance |
| `pathology-services-ambala.html` | 492, 580 | Educational copy: `Look for recognized certifications like NABL, CAP, ISO 15189...` with an outbound link to `nabl-india.org` | Lower severity — this is *advice to readers about what to look for*, not a claim about Maitri itself. Still worth rewording so it can't be skimmed as self-referential; consider removing the direct NABL link since the brand explicitly isn't NABL-accredited and it looks odd to link out to the accreditation body on an unaccredited lab's own page. |
| `dr-maitrayee-roy.blade.php` | 53 | `...she joined the reference laboratory of a reputed diagnostic chain, SRL Clinical Reference Lab (NABL &amp; CAP accredited) in Gurgaon...` | **Not a false claim about Maitri** — this describes a *previous employer* (SRL), correctly, as part of her bio. Leave as-is; it's about SRL's accreditation, not Maitri's. Flagging only so you can confirm I read it correctly. |

**Total real (non-framework-boilerplate) accreditation-claim occurrences: ~30, across 8 files.** (The grep also matched 103 unrelated hits — composer/JS files containing the word "enable[d]" and license headers — those are noise, already excluded above.)

### 2.2 — Cross-client data contamination (Kanvtech Solutions data inside Maitri's own schema)

| File | Line(s) | Snippet | Fix |
|---|---|---|---|
| `layout.blade.php` | 79 | `"email": "connect@kanvtech.com"` | Replace with `aks23bali@gmail.com` |
| `layout.blade.php` | 82–86 | `"streetAddress": "B-810, 8th Floor, Northern Supremus, Bharucha Road, Off S.V. Road, Dahisar (East)"`, `"postalCode": "400068"` | Replace entire address block with: `"streetAddress": "Next to DPGC, Near MRF Showroom, Baldev Nagar Camp, Ram Nagar"`, `"postalCode": "134007"` (matches the correct block already present lower in the same file at lines 232-238) |
| `layout.blade.php` | 90–91 | `"latitude": "30.3752", "longitude": "76.7821"` | Replace with precise `30.379753` / `76.794900` to match the brief and the rest of the site |
| `public_html/llm.txt` | 42–43 | `Contact: connect@kanvtech.com` / `Address: B-810, 8th Floor, Northern Supremus...Mumbai – 400068` | Replace with Maitri's real phone/email/address |

### 2.3 — Fabricated ratings and reviews

| File | Line(s) | Snippet |
|---|---|---|
| `blood-test-ambala-haryana.html` | 86–89 | `aggregateRating`: `"ratingValue": "4.8", "reviewCount": "250"` |
| `diagnostic-lab-ambala-haryana.html` | 90–93 | `aggregateRating`: `4.8 / 250` |
| `full-body-checkup-after-30-ambala-haryana.html` | 584–587 | `aggregateRating`: `4.8 / 500` |
| `full-body-checkup-after-30-ambala-haryana.html` | 822–825 | **A second, separate** `aggregateRating`: `4.8 / 350` (inconsistent with the one 240 lines above in the same file) |
| `full-body-checkup-after-30-ambala-haryana.html` | 895–910 | `"@type": "Review"`, author `"name": "Satisfied Patient"` — not a real name |
| `home-sample-collection-haryana.html` | 119–122 | `aggregateRating`: `4.8 / 250` |
| `home-sample-collection-haryana.html` | 298–311 | A `Review` block with a 5-star rating (author needs checking — same pattern as above) |
| `normal-blood-sugar-levels-ambala-haryana.html` | 573–576 | `aggregateRating`: `4.8 / 550` |

Visible-page stat counters that echo the same fabricated numbers: `blood-test-ambala-haryana.html:1242` ("250+"), `diagnostic-lab-ambala-haryana.html:348` ("250+"), `full-body-checkup-after-30-ambala-haryana.html:1472` ("10,000+").

**Recommendation:** remove all `aggregateRating`/`Review` JSON-LD blocks and the matching on-page stat numbers unless you can supply real Google Review data (rating + count from your actual Google Business Profile) to replace them with.

### 2.4 — Broken contact form (per the audit brief — verified against current code)

**This is already fixed in the current codebase, not currently broken.** Documenting what's there now:

- **Handler:** `app/Http/Controllers/ContactController.php` — uses Laravel's `Mail::to()->send()` (not raw `mail()`), wrapped in try/catch.
- **Recipient:** hardcoded `aks23bali@gmail.com` (`ContactController.php:21`).
- **Success message:** genuinely tied to a server response — `Mail::to(...)->send(...)` is called, and only on success does it `redirect()->back()->with(['message_type' => 'success'])` (`ContactController.php:23-30`). On exception it logs the error and returns a different, error-flagged redirect (`ContactController.php:32-41`). This is **not** a client-side-only success message.
- **CSRF:** present — `contact.blade.php:61` has `@csrf` inside the form, and Laravel's default `VerifyCsrfToken` middleware is active.
- **Header injection:** low risk — the email `subject` is a static string (`ContactFormMail.php:26`, `'Form Submission On maitridiagnosticlab.in'`), not built from request input, so header injection via a crafted name/email field isn't possible through the subject line.
- **Gaps that *are* real, worth fixing:**
  - **No honeypot, no reCAPTCHA, no rate limiting** on `contact-submit` — the route is wide open to automated spam submissions, which would currently all land in `aks23bali@gmail.com`'s inbox and consume mail-sending quota.
  - **No `replyTo` set** in `ContactFormMail`'s envelope — staff can't hit "Reply" to respond directly to the person who submitted the form; they'd have to manually copy the email address out of the message body.
  - Input isn't explicitly validated (no `$request->validate()` call) before being logged and emailed — a malformed or malicious submission would still get logged and mailed. Low risk given it's only emailed to an internal address and the email view presumably escapes with `{{ }}`, but worth a `$request->validate([...])` pass for data quality.

---

## 3. High-impact SEO fixes

1. **Fix or formally retire every `.com` reference** (463 occurrences, 21 files) — see §1. Minimal fix: global find/replace `maitridiagnosticlab.com` → `maitridiagnosticlab.in` across all 10 static `.html` landing pages' `<link rel="canonical">`, `og:url`, JSON-LD `url`/`@id` fields, and inline body links; and in `faq.blade.php` (2 hardcoded `.com` links).
2. **Canonical mismatch — blade pages vs. static HTML pages use different strategies.** `layout.blade.php:40` sets `<link rel="canonical" href="{{ url()->current() }}">` (dynamic, resolves to whichever domain served the request — currently `.in`). All 10 static `.html` landing pages hardcode `rel="canonical"` to `.com` (dead domain, see above). These two approaches will never agree with each other even after the domain is fixed — standardize on one method, ideally a hardcoded correct absolute URL per page.
3. **Self-canonical 404:** `complete-blood-count-cbc-test-guide.html:16` canonicals to `https://maitridiagnosticlab.com/blog/complete-blood-count-cbc-test-guide` — but the actual registered Laravel route (`routes/web.php:58`) is `complete-blood-count-cbc-test-guide` with **no `/blog/` prefix**. Even after fixing the domain, this canonical would point to a URL that 404s. Fix to `https://maitridiagnosticlab.in/complete-blood-count-cbc-test-guide`.
4. **Duplicate `<title>`:** `request-a-call-back.blade.php:4` and `personalized-health-check.blade.php:4` both use the identical title `"Pathology Lab in Ambala City, Best Diagnostic Centre - Maitri Diagnostic Lab"`. Give each a distinct, page-specific title.
5. **Thin content:** `cbc-test-ambala-haryana.html` is **577 words** — thinnest of the 10 new landing pages (next-lowest is `lft-test-ambala-haryana.html` at 1,160). Worth expanding given it's a money page (also the one with the Merchant-listing Product-schema error fixed earlier this session).
6. **Dual/conflicting business schema** in `layout.blade.php` — see §2.2/§1 item 9. Pick one canonical `@id` and one schema type (recommend `MedicalBusiness`, since it carries `medicalSpecialty`) and remove the duplicate.
7. **`sameAs` social links don't match the brief.** `layout.blade.php:100-103` and `:246-249` list Instagram as `instagram.com/maitri_diagnostic_lab`; the brief states `instagram.com/maitrilab`. Confirm which is the real, current account (see §8) and make it consistent everywhere — code currently repeats the *same* (possibly wrong) handle in both schema blocks, so at least it's internally consistent, just possibly wrong against the real account.
8. **`robots.txt` and `llm.txt` both declare `Sitemap: https://maitridiagnosticlab.in/sitemap`** — correct for the live domain, consistent with reality, no fix needed there (just flagging that this is further proof `.in` is the operative domain, contradicting the brief's `.com` assumption).

---

## 4. Quick wins (<30 min each)

| Fix | File/line | Effort |
|---|---|---|
| Replace `© 2024` with current year | `blood-test-ambala-haryana.html:1902` | 2 min |
| Remove dead `nologin`-style `NABL` outbound link if not wanted | `pathology-services-ambala.html:580` | 2 min |
| Fix `dr-akshay-bali.blade.php` meta description (currently describes Dr. Maitrayee Roy) | `dr-akshay-bali.blade.php:6-7` | 5 min |
| Uncomment (and correctly configure) the Facebook Pixel base snippet, or delete the orphaned `fbq('track', ...)` calls that fire without it | `layout.blade.php:192-201` vs `278-283` | 10 min + decision on whether FB Pixel is even wanted |
| Give `request-a-call-back.blade.php` its own unique `<title>` | `request-a-call-back.blade.php:4` | 5 min |
| Fix self-canonical 404 on the blog guide page | `complete-blood-count-cbc-test-guide.html:16` | 2 min |
| Swap the homepage's archive.org-sourced bone-marrow image for the local asset | `index.blade.php:389` | 5 min |
| Add the missing `image` field to Product schema issues on other landing pages following the same pattern already fixed on the CBC page (see `full-body-checkup-after-30-ambala-haryana.html:805-828`) | multiple | 15 min |

---

## 5. Per-page inventory and issues table

*Word counts are body-text-only estimates (scripts/styles stripped) for the 10 static `.html` pages; blade pages aren't separately word-counted since several share partials (sidebar) that vary per request.*

| URL (route) | File | Title | H1 match? | Canonical | Schema present | Word count | Key issues |
|---|---|---|---|---|---|---|---|
| `/` | `index.blade.php` | Maitri Diagnostic Lab in Ambala \| Trusted Pathology & Blood Tests | — | dynamic (`url()->current()`) | via layout (LocalBusiness/MedicalBusiness + Breadcrumb) | — | Archive.org-sourced image (389); inherits layout's contaminated schema |
| `/about-us` | `about.blade.php` | About Maitri Diagnostic Lab \| Trusted Pathology Lab in Ambala | — | dynamic | via layout | — | Inherits layout schema issues |
| `/specialities` | `specialities.blade.php` | Histopathology and Bone Marrow Specialist lab in Ambala - Maitri | — | dynamic | via layout | — | — |
| `/services` | `services.blade.php` | Services - Maitri Diagnostic Lab: Best Pathology Lab in Ambala City, Nearby | — | dynamic | via layout | — | — |
| `/services/histopathology` | `histopathology.blade.php` | Histopathology Laboratory Tests Ambala \| Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/services/immunohistochemistry` | `immunohistochemistry.blade.php` | Immunohistochemistry Laboratory Tests \| Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/services/cytopathology` | `cytopathology.blade.php` | Cytopathology Laboratory Tests \| Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/services/immunofluorescence` | `immunofluorescence.blade.php` | Immunofluorescence Laboratory Tests \| Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/services/hematology` | `hematology.blade.php` | Hematology Laboratory Tests \| Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/services/clinical-chemistry` | `clinical-chemistry.blade.php` | Clinical Chemistry Laboratory Tests \| Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/services/hormones-and-cancer-markers` | `hormones-and-cancer-markers.blade.php` | — | — | dynamic | via layout | — | Title not independently confirmed — file not opened for `@section('title')` this pass |
| `/services/clinical-pathology` | `clinical-pathology.blade.php` | Clinical Pathology Laboratory Tests \| Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/services/infectious-disease-serology` | `infectious-disease-serology.blade.php` | Infectious Disease Serology Laboratory Tests \| Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/doctors` | `doctors.blade.php` | Pathology Doctors in Ambala, GOLD Medalist Pathology Lab - Maitri | — | dynamic | via layout | — | Uses "Dr. Maitrayee Roy" spelling (§1 #7) |
| `/medical-excellence` | `medical-excellence.blade.php` | Medical Excellence, Awards and publications of Dr. Maitrayee Roy and Dr. Akshay Bali | — | dynamic | via layout | — | "Maitrayee" spelling in title itself |
| `/contact-us` | `contact.blade.php` | Contact Maitri Diagnostic Lab in Ambala \| Address, Phone & Directions | — | dynamic | via layout | — | Google Maps embed present and matches real listing coordinates |
| `/appointment-booking` | `appointment-booking.blade.php` | Online Appointment for Blood Test in Ambala, Maitri Diagnostic Lab | — | dynamic | via layout | — | Form posts to shared `contact-submit` route (same handler as contact form) |
| `/faq` | `faq.blade.php` | Diagnostic Lab FAQs in Ambala \| Blood Tests, Reports & Home Collection | — | dynamic | FAQPage ✓ | — | Contains 2 hardcoded `.com` outbound links (line 95 + 1 more) |
| `/test-list` | `test-list.blade.php` | Blood Test List in Ambala \| Complete Diagnostic Test List – Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/price-list` | `price-list.blade.php` | Blood Test Price List in Ambala \| Diagnostic Test Costs – Maitri Diagnostic Lab | — | dynamic | via layout | — | — |
| `/profile/dr-akshay-bali` | `dr-akshay-bali.blade.php` | Dr. Akshay Bali - Maitri | — | dynamic | via layout | — | **meta_description and meta_keywords are Dr. Maitrayee Roy's, copy-paste error** (§2.4 above, lines 6-7) |
| `/profile/dr-maitrayee-roy` | `dr-maitrayee-roy.blade.php` | Dr. Maitrayee Roy - Maitri | — | dynamic | via layout | — | Route slug itself and all copy use "Maitrayee" spelling, contradicting brief's "Maitree" |
| `/bone-marrow` | `bone-marrow.blade.php` | BONE MARROW - Maitri | — | dynamic | via layout | — | Title not descriptive/brand-weak, ALL CAPS |
| `/personalized-health-check` | `personalized-health-check.blade.php` | Pathology Lab in Ambala City, Best Diagnostic Centre - Maitri Diagnostic Lab | — | dynamic | via layout | — | **Duplicate title** with request-a-call-back |
| `/request-a-call-back` | `request-a-call-back.blade.php` | Pathology Lab in Ambala City, Best Diagnostic Centre - Maitri Diagnostic Lab | — | dynamic | via layout | — | **Duplicate title** with personalized-health-check |
| `/blood-test-ambala-haryana` | `blood-test-ambala-haryana.html` | Blood Test Near Me in Ambala, Haryana \| Maitri Diagnostic Lab | ✓ matches title theme | hardcoded `.com` (dead) | LocalBusiness + aggregateRating(fake) + FAQPage | 1,633 | NABL claim, `© 2024`, fake rating, archive.org social links (line 468) |
| `/diagnostic-lab-ambala-haryana` | `diagnostic-lab-ambala-haryana.html` | Diagnostic Lab Near Me in Ambala, Haryana \| Maitri Diagnostic Lab | ✓ | hardcoded `.com` (dead) | MedicalBusiness + aggregateRating(fake) + FAQPage | 1,392 | Multiple NABL claim fragments, fake rating |
| `/thyroid-test-ambala-haryana` | `thyroid-test-ambala-haryana.html` | When Should You Get a Thyroid Test in Ambala, Haryana? \| Maitri Diagnostic Lab | ✓ | hardcoded `.com` (dead) | MedicalTest + Physician(s) | 1,180 | NABL claim in meta keywords itself, "Maitree" spelling used correctly |
| `/full-body-checkup-after-30-ambala-haryana` | `full-body-checkup-after-30-ambala-haryana.html` | Full Body Checkup After 30 in Ambala, Haryana - Doctor Recommended \| Maitri Diagnostic Lab | ✓ | hardcoded `.com` (dead) | Product + **2 separate aggregateRatings** + fake Review + Event (see below) | 1,868 | Heaviest concentration of issues: NABL ×7, fake reviews ×2, missing image (fixed this session), expired/miscategorized Event schema with dead-domain image |
| `/home-sample-collection-haryana` | `home-sample-collection-haryana.html` | Home Sample Collection Near Me \| Free Home Collection Service in Haryana \| Maitri Diagnostic Lab | ✓ | hardcoded `.com` (dead) | MedicalBusiness + aggregateRating(fake) + Review(fake) + FAQPage | 1,447 | NABL claim ×9 including inside JSON-LD, "all 22 districts" unverified claim |
| `/normal-blood-sugar-levels-ambala-haryana` | `normal-blood-sugar-levels-ambala-haryana.html` | Normal Blood Sugar Levels Explained Simply in Ambala, Haryana \| Maitri Diagnostic Lab | ✓ | hardcoded `.com` (dead) | MedicalWebPage + aggregateRating(fake) + Physician | 1,734 | NABL claim ×7, fake rating 4.8/550 |
| `/cbc-test-ambala-haryana` | `cbc-test-ambala-haryana.html` | CBC Test in Ambala, Haryana - Starting ₹250 \| Maitri Diagnostic Lab | ✓ | hardcoded `.com` (dead) | MedicalTest + Product (image fixed this session) | **577 — thinnest page** | Canonical still points to dead `.com`; `image` field was already fixed live and locally this session |
| `/lft-test-ambala-haryana` | `lft-test-ambala-haryana.html` | LFT Test in Ambala \| Liver Function Test Near Me \| Starting ₹600 \| Maitri Diagnostic Lab | ✓ | hardcoded `.com` (dead) | — not fully audited this pass | 1,160 | Canonical to dead domain |
| `/pathology-services-ambala` | `pathology-services-ambala.html` | Best Diagnostic Lab in Ambala \| Pathology Services & Blood Tests \| Maitri Diagnostic Lab | ✓ | hardcoded `.com` (dead) | — not fully audited this pass | 1,777 | Contains generic (not Maitri-specific) NABL/ISO educational advice + outbound NABL link |
| `/complete-blood-count-cbc-test-guide` | `complete-blood-count-cbc-test-guide.html` | Complete Blood Count (CBC) Test: Everything You Need to Know \| Maitri Diagnostic Lab Blog | ✓ | **`/blog/...` path that doesn't exist** (self-canonical 404) | Article | 2,045 | Broken canonical, otherwise longest/most complete page on the site |
| `/sitemap` | `sitemap.blade.php` | (XML, no title) | n/a | n/a | n/a | n/a | Lists 35 of the 36 real pages (missing: nothing obvious, looks complete against `routes/web.php`) |
| (template, not a route) | `sidebar.blade.php` | n/a | n/a | n/a | n/a | n/a | Partial include, not independently crawlable |
| (template, not a route) | `resources/views/emails/contact-form.blade.php` | n/a | n/a | n/a | n/a | n/a | Email template, not a public page |

**Orphan pages:** none obviously orphaned — every route in `routes/web.php` appears either in the sitemap or reachable via the nav/footer (not independently verified link-by-link in this pass; flagging that a full click-path crawl wasn't performed).

**Dead/broken links found:**
- `complete-blood-count-cbc-test-guide.html` canonical → `/blog/...` (404, see above)
- All `.com` links sitewide → now a 301 to an unrelated airline charter site (not a 404, arguably worse — looks like a hijacked/sold domain if a user notices)

---

## 6. Schema issues table

| File | Schema type | Issue |
|---|---|---|
| `layout.blade.php:72-104` | LocalBusiness | Wrong email (`connect@kanvtech.com`), wrong address (Kanvtech Mumbai office), imprecise geo, `@id`/`url` on `.in` |
| `layout.blade.php:225-259` | MedicalBusiness | Correct address, but `@id`/`url` on dead `.com`; conflicts with the LocalBusiness block above (two entities for one business) |
| `blood-test-ambala-haryana.html:86-89` | AggregateRating | Fabricated 4.8★/250 reviews, no real source |
| `diagnostic-lab-ambala-haryana.html:90-93` | AggregateRating | Fabricated 4.8★/250 reviews |
| `full-body-checkup-after-30-ambala-haryana.html:584-587` | AggregateRating | Fabricated 4.8★/500 reviews |
| `full-body-checkup-after-30-ambala-haryana.html:822-825` | AggregateRating | **Second, conflicting** fabricated 4.8★/350 reviews in the same file |
| `full-body-checkup-after-30-ambala-haryana.html:895-910` | Review | Fake author `"Satisfied Patient"` |
| `full-body-checkup-after-30-ambala-haryana.html:913-949` | Event | Misuses `Event` type for an ongoing walk-in service; `startDate`/`endDate` span `2025-01-01`–`2025-12-31`, **already expired 10 months ago**; `offers.url` and `image` point to dead `.com` and a non-existent `health-checkup.jpg` |
| `home-sample-collection-haryana.html:119-122` | AggregateRating | Fabricated 4.8★/250 reviews |
| `home-sample-collection-haryana.html:298-311` | Review | Fake/unverified review author |
| `normal-blood-sugar-levels-ambala-haryana.html:573-576` | AggregateRating | Fabricated 4.8★/550 reviews |
| `full-body-checkup-after-30-ambala-haryana.html:816-820` | AggregateOffer | Missing `lowPrice` (required by Google for AggregateOffer); page text shows real tiered pricing (₹979 / ₹1,500–2,500 / ₹3,000+) that could supply a real `lowPrice: 979` |
| `cbc-test-ambala-haryana.html:272` | Product | `image` field **already fixed** this session (local + live) |
| All 10 static `.html` landing pages | Various | `url`/`@id`/`canonical` fields hardcoded to dead `.com` domain |

**Physician entries:** both doctors have `Physician` schema on at least some landing pages (`full-body-checkup-after-30-ambala-haryana.html`, `normal-blood-sugar-levels-ambala-haryana.html`, `thyroid-test-ambala-haryana.html` all reference `"name": "Dr. Maitree Roy"`), but **no** `Physician` schema was found for either doctor on their own dedicated profile pages (`dr-akshay-bali.blade.php`, `dr-maitrayee-roy.blade.php`) — a missed opportunity given those are the canonical pages for each doctor.

**FAQPage coverage:** present on 8 pages (good) — `thyroid-test`, `normal-blood-sugar-levels`, `full-body-checkup`, `home-sample-collection`, `blood-test`, `diagnostic-lab`, `index.blade.php`, `faq.blade.php`. Not independently verified in this pass whether every FAQ answer's schema `text` matches the visible on-page answer word-for-word (flagging as unverified — would need a page-by-page diff).

---

## 7. Local SEO

- **NAP consistency:** The correct NAP (phone `+91 87089 20805`, address "Next to DPGC, Near MRF Showroom, Baldev Nagar Camp, Ram Nagar, Ambala, Haryana 134007") appears correctly and consistently in the **visible page content** of every landing page checked. The **schema-level** NAP is where it breaks — see §6, `layout.blade.php`'s LocalBusiness block.
- **Google Maps embeds:** all iframes across all pages point to the same Place ID (`0x390fc868c8fafa4d:0x78c166d5b90782af`) and the same coordinates — consistent, matches the ground-truth coordinates in the brief.
- **Service-area coverage:** Ambala (city/cantt not distinguished) and "all 22 districts of Haryana" claimed broadly (`home-sample-collection-haryana.html`) — this is a sweeping, unverified claim (see §8). No individual neighborhood pages (Baldev Nagar, Ram Nagar, Ambala Cantt, etc.) exist yet — opportunity, see §Roadmap, but also a doorway-page risk if built as near-duplicate pages per neighborhood without genuine unique content/service differences.
- **Keyword mapping (money pages vs. target query):**

  | Page | Apparent target query |
  |---|---|
  | `blood-test-ambala-haryana` | "blood test near me Ambala" |
  | `diagnostic-lab-ambala-haryana` | "diagnostic lab near me Ambala" |
  | `thyroid-test-ambala-haryana` | "thyroid test Ambala" |
  | `cbc-test-ambala-haryana` | "CBC test Ambala" |
  | `lft-test-ambala-haryana` | "LFT test Ambala" |
  | `home-sample-collection-haryana` | "home sample collection Haryana" |
  | `full-body-checkup-after-30-ambala-haryana` | "full body checkup after 30 Ambala" |
  | `normal-blood-sugar-levels-ambala-haryana` | "normal blood sugar levels" / "diabetes test Ambala" |
  | `pathology-services-ambala` | "pathology services Ambala" (broad, overlaps with `diagnostic-lab-ambala-haryana`) |
  | `complete-blood-count-cbc-test-guide` | "what is CBC test" (educational) |

  **Keyword cannibalization risk:** `diagnostic-lab-ambala-haryana` and `pathology-services-ambala` target very similar broad intent ("diagnostic lab" vs "pathology services" in Ambala) with overlapping content — worth either differentiating their angles more sharply or consolidating.

- **E-E-A-T gaps:** Doctor bios exist (`dr-akshay-bali.blade.php`, `dr-maitrayee-roy.blade.php`) but no visible "medically reviewed by" byline or review date on the educational content pages (`complete-blood-count-cbc-test-guide.html`, `normal-blood-sugar-levels-ambala-haryana.html`) despite them being health-advice content — would strengthen E-E-A-T for YMYL (your-money-your-life) medical content. Privacy/Terms pages were not found in the route list (`routes/web.php`) — **no privacy policy, terms of service, or refund/cancellation page exists** as a route.
- **Content thinness:** only `cbc-test-ambala-haryana.html` (577 words) is under the 500-800 word "thin" risk zone noted in the brief; everything else checked is 1,100+ words.

---

## 8. Needs my confirmation

Things I could not verify from code and am not guessing at:

1. **Domain strategy** — `.com` now redirects to an unrelated airline site. Do you still own it / can it be recovered, or should every reference sitewide be permanently switched to `.in`? This affects ~463 lines of code.
2. **Real Instagram handle** — code consistently uses `instagram.com/maitri_diagnostic_lab`; your brief says `instagram.com/maitrilab`. Which is correct/currently active?
3. **Every price shown**: ₹250 (CBC), ₹600 (LFT), ₹979/₹1,500–2,500/₹3,000+ (full body checkup tiers) — are these current and accurate?
4. **Every turnaround-time claim**: "same-day," "6-24 hours," "12-24 hours," "4-6 hours," "24-48 hours" — varies by page and even within a page; is there one true, consistent SLA to state everywhere?
5. **"24/7" availability claims** (home collection, booking, "24/7 emergency diagnostic services," "24/7 support") — repeated heavily on 5+ pages. Is the lab genuinely staffed/reachable 24/7, or is this aspirational copy that should be scoped down (e.g., "online booking available anytime, lab hours 7 AM–8 PM")?
6. **"FREE home sample collection in all 22 districts of Haryana"** (`home-sample-collection-haryana.html`) — is this genuinely serviced across the entire state, or limited to Ambala and nearby districts? This is the single biggest unverified geographic claim on the site.
7. **"10,000+" patients served, "250+" happy patients/monthly, 4.8★ rating with 250-550 reviews** — all fabricated placeholder numbers per §2.3. Do you have real numbers (from Google Business Profile, patient records) to replace them with, or should these be removed entirely?
8. **Doctor credentials as currently stated** — MBBS from Manipal College of Medical Sciences (2009), MD Pathology from JNMC Belgaum (2013), prior role at SRL Clinical Reference Lab, AIIMS senior residency for Dr. Bali — all taken from existing bio copy, not independently verified against any external record.
9. **Correct spelling: "Dr. Maitree Roy" vs "Dr. Maitrayee Roy"** — your brief says "Maitree"; roughly 60% of the codebase (the older, original pages) says "Maitrayee," including her own profile page's URL slug. Confirming before a sitewide rename, since the URL slug change would need a 301 redirect to avoid breaking any existing backlinks/bookmarks to `/profile/dr-maitrayee-roy`.
10. **Google Business Profile short link** found in `layout.blade.php:249` (`https://share.google/T9geS4lTEjrTDsCCl`) — not in your brief's list of socials; is this the correct, current GBP link?

---

## 9. New pages roadmap (P1/P2/P3)

### P1 — highest priority

| Slug | Target keyword | Intent | Why needed | Est. words | Internal links | Schema |
|---|---|---|---|---|---|---|
| `/privacy-policy` | n/a (trust page) | n/a | **Currently missing entirely** — no route exists. Required for AdSense/Google Ads eligibility, app-store-style trust, and basic legal compliance for a healthcare business collecting form data | 600+ | Footer sitewide | WebPage |
| `/terms-and-conditions` | n/a | n/a | Same — missing, needed alongside privacy policy | 500+ | Footer sitewide | WebPage |
| `/vitamin-d-test-ambala` | "vitamin D test Ambala" | transactional | High-search-volume individual test not yet covered | 1,200+ | Link to price-list, home-sample-collection, relevant doctor | MedicalTest + FAQPage |
| `/vitamin-b12-test-ambala` | "vitamin B12 test Ambala" | transactional | Same pattern, very commonly searched alongside Vitamin D | 1,200+ | Same | MedicalTest + FAQPage |
| `/hba1c-test-ambala` | "HbA1c test Ambala" | transactional | Diabetes-adjacent, complements existing blood-sugar page but currently has no dedicated test page | 1,200+ | Link to `normal-blood-sugar-levels-ambala-haryana` | MedicalTest + FAQPage |
| `/lipid-profile-test-ambala` | "lipid profile test Ambala" | transactional | Common standalone test, high intent | 1,200+ | — | MedicalTest + FAQPage |
| `/kft-test-ambala` (Kidney Function Test) | "KFT test Ambala" | transactional | Complements existing LFT page; natural pairing | 1,200+ | Link to `lft-test-ambala-haryana` | MedicalTest + FAQPage |

### P2 — strongly recommended

| Slug | Target keyword | Intent | Why needed | Est. words | Internal links | Schema |
|---|---|---|---|---|---|---|
| `/dengue-test-ambala` | "dengue test Ambala" | transactional, seasonal | Seasonal high-volume local search (monsoon season) | 1,000+ | — | MedicalTest |
| `/typhoid-widal-test-ambala` | "typhoid test Ambala" / "Widal test" | transactional | Common local test, not yet covered | 1,000+ | — | MedicalTest |
| `/urine-routine-test-ambala` | "urine test Ambala" | transactional | Very commonly ordered, currently no dedicated page | 800+ | — | MedicalTest |
| `/women-health-checkup-package-ambala` | "women's health checkup Ambala" | transactional | Package page gap — no gender/life-stage packages exist yet | 1,200+ | Link to `full-body-checkup-after-30-ambala-haryana` | Product + FAQPage |
| `/senior-citizen-health-checkup-ambala` | "senior citizen health checkup Ambala" | transactional | Same gap, different segment | 1,200+ | Same | Product + FAQPage |
| `/pre-employment-health-checkup-ambala` | "pre-employment medical test Ambala" | transactional | B2B/HR-driven demand, currently unaddressed | 1,000+ | — | Product |
| `/doctors/dr-maitree-roy` or fix existing slug | n/a | navigational | Resolve the spelling inconsistency (§8 item 9) with a clean, correctly-spelled canonical URL + 301 from the old slug | — | — | Physician |
| `/sample-collection-instructions` | "fasting before blood test" | informational | Supports every "fasting required" FAQ answer currently scattered across pages with no single reference page to link to | 800+ | Link from every test page's FAQ | HowTo |
| `/test-preparation-guide` | "how to prepare for blood test" | informational | Same gap, broader | 800+ | Same | HowTo |
| custom `/404` page | n/a | n/a | Not confirmed to exist — Laravel's default error page is currently being served for 404s (seen when testing `/wp-admin` and the dead `/blog/...` canonical) | — | Link back to home, test-list, contact | — |
| `/thank-you` (post-booking) | n/a | n/a | No dedicated thank-you/confirmation page after form submit — currently just redirects back to the same form page with a flash message | — | — | — |

### P3 — enhancement, longer-term

| Slug | Target keyword | Intent | Why needed | Est. words |
|---|---|---|---|---|
| `/blog/when-to-get-cbc-test` | "when should I get a CBC test" | informational | Blog hub topic #1 | 1,000+ |
| `/blog/fasting-before-blood-test` | "do I need to fast before blood test" | informational | Blog hub topic #2 |
| `/blog/thyroid-symptoms-when-to-test` | "thyroid symptoms test" | informational | Blog hub topic #3 |
| `/blog/normal-cholesterol-levels` | "normal cholesterol levels India" | informational | Blog hub topic #4 |
| `/blog/kidney-function-test-explained` | "KFT test explained" | informational | Blog hub topic #5 |
| `/blog/liver-function-test-explained` | "LFT test explained" | informational | Blog hub topic #6 |
| `/blog/vitamin-d-deficiency-symptoms` | "vitamin D deficiency symptoms" | informational | Blog hub topic #7 |
| `/blog/anemia-symptoms-when-to-get-cbc` | "anemia symptoms test" | informational | Blog hub topic #8 |
| `/blog/pre-marital-health-checkup-guide` | "pre-marital health checkup" | informational | Blog hub topic #9 |
| `/blog/diabetes-warning-signs` | "early diabetes symptoms" | informational | Blog hub topic #10 |
| `/blog/uric-acid-test-gout` | "uric acid test" | informational | Blog hub topic #11 |
| `/blog/crp-test-inflammation` | "CRP test meaning" | informational | Blog hub topic #12 |
| `/blog/psa-test-men-health` | "PSA test" | informational | Blog hub topic #13 |
| `/blog/iron-studies-explained` | "iron deficiency test" | informational | Blog hub topic #14 |
| `/blog/calcium-test-bone-health` | "calcium blood test" | informational | Blog hub topic #15 |
| Neighborhood pages: Ambala Cantt, Baldev Nagar, Ram Nagar | "[area] + diagnostic lab" | local | **Only pursue if genuinely differentiated** (different service radius, different real testimonials) — ground rule: do not template-spam identical content with the area name swapped, this is a well-documented doorway-page pattern Google penalizes |
| Nearby-city pages: Panchkula, Yamunanagar, Kurukshetra, Zirakpur, Chandigarh | "[city] + diagnostic lab" | local | **Only build for cities you genuinely service** (confirm with ground truth first — brief doesn't list a service-area list); same doorway-page warning applies, more acutely since these are different cities, not neighborhoods |
| `/report-download` | "download blood test report" | transactional/utility | Patient portal/report download page — not present; worth checking if there's backend capability to support this before building the page |

---

## 10. Suggested 30-day execution plan

**Week 1 — stop the bleeding (critical/legal):**
- Fix `layout.blade.php`'s contaminated LocalBusiness schema (email, address, geo) — §2.2
- Fix `llm.txt` contamination — §2.2
- Remove all NABL/ISO/"accredited"/"certified" claims — §2.1
- Remove all fabricated `aggregateRating`/`Review` schema — §2.3
- Decide on `.com` domain strategy (recover vs. retire) and get an answer to confirm #1 in §8

**Week 2 — domain and schema cleanup:**
- Once domain decision is made, global-replace the 463 `.com` references across 21 files
- Fix the self-canonical 404 on the blog guide page
- Consolidate the two conflicting business schema blocks into one
- Fix `dr-akshay-bali.blade.php`'s wrong meta description/keywords
- Fix the broken Facebook Pixel (either properly re-enable or remove the orphaned `fbq('track', ...)` calls)

**Week 3 — content and quick wins:**
- Resolve "Maitree" vs "Maitrayee" spelling sitewide (pending your confirmation, §8 #9) with a proper 301 if the URL slug changes
- Expand the thin CBC page (577 → 1,000+ words)
- Add privacy policy, terms of service pages (currently entirely missing)
- Add honeypot + basic rate limiting to the contact form
- Fix duplicate titles on `request-a-call-back` / `personalized-health-check`

**Week 4 — growth, P1 roadmap pages:**
- Build the 6 P1 individual test pages (Vitamin D, B12, HbA1c, Lipid Profile, KFT, plus confirm which others are highest-search-volume for your area)
- Add `Physician` schema to both doctors' own profile pages
- Replace fabricated stats with real numbers once supplied (§8 #7), or remove them

---

*End of audit. No site files were modified in the course of producing this report.*
