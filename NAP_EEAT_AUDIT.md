# NAP, E-E-A-T and Entity Audit: Maitri Diagnostic Lab

**Date:** 29 Nov 2026 | **Scope:** read-only | **Code state audited:** commit `d3e08c9` (dev = prod), plus one uncommitted edit (contact-page building photo hidden)
**Method:** grep of all views, partials, mailables, `llm.txt`, `robots.txt`, JSON-LD; parsed every Google Maps embed; fetched map/GBP short links; web search plus direct fetches for off-site listings.
**Not verifiable from here (stated plainly):** `goo.gl` (connection timed out), Facebook (HTTP 400), Practo (403), Justdial (blocked, 14-byte reply), Instagram (returns a generic JS shell for any handle, so existence of `/maitrilab` could not be confirmed). Bing Places and Apple Maps were not checked. No site file was edited for this audit. The registration number shown by a third-party directory is deliberately left out of this file because the repo is public.

---

## 1. Executive summary: top 10 issues (by impact on local pack + entity trust)

| # | Issue | Evidence | Side to fix |
|---|---|---|---|
| 1 | **Opening hours disagree in four places.** Site says 9AM-7PM every day; GBP says Mon-Sat 9AM-6PM, Sunday closed; Practo shows Mon-Sat with a midday break and Sunday 9:00-13:30; Justdial says open until 8:30 PM. Report-timing pages say 8AM-5PM. | `contact.blade.php:186`, `partials/business-schema.blade.php:19-20,98-103`, 5 new test pages, `diagnostic-lab...html:114,743,804`, `blood-test...html:1553`, `lft...html:476`, `cytopathology.blade.php:62`, `hematology.blade.php:74` | Owner decides the true hours, then GBP, site, schema and directories all change to match |
| 2 | **GBP advertises free home sample collection "all over Haryana"; the site (and ground truth) says visit-only.** GBP description also promises "free consultations". | GBP data block vs `vitamin-d-test...html:207` ("There is no home sample collection"), `routes/web.php:53` (301 to appointment page) | **Change GBP** (description + "Home collection" service) |
| 3 | **Facebook page lists the old domain `maitridiagnosticlab.com`**, which `AUDIT.md` records as lost and redirecting to a stranger's site. | Search result for facebook.com/maitrilab (page itself returned HTTP 400 to a direct fetch, so re-check manually) | Owner edits the Facebook page |
| 4 | **Practo lists a wrong phone and a wrong role.** Phone shown is a Chennai (044) number; Dr. Akshay Bali is listed as a "general physician" though he is an MD (Pathology). | Practo listing, via search snippet (page blocked, 403) | Owner claims or edits the Practo listing |
| 5 | **Legacy "Bali Clinic / Barnala Road / Muthoot" address is still the public address on directories and on two of our own pages.** Justdial: "Bali Clinic, Next to Muthoot Showroom, Barnala Road, Baldev Nagar, Ambala-134007"; a second Justdial listing shows PIN 134003. MyUpchar and DocIndia: "Barnala Road ... Delhi-Chandigarh Highway ... Besides Muthoot Finance". Our site: `index.blade.php:478`, `faq.blade.php:88` and `:271`. | see Part A and D | Site: fix 3 lines. Directories: owner |
| 6 | **Brand-name drift.** Logo reads "maitri diagnostics"; footer says "Maitri Diagnostic"; X bio says "Maitri Diagnostic"; X display name is "Maitri DiagnosticLab"; "Maitri Lab" is used 11 times; "Maitri Diagnostics" once; GBP photos carry "Best Diagnostic Lab in Ambala". | Part A table | Site copy fixes plus a logo decision |
| 7 | **Unverifiable trust claims remain on site and in GBP.** "FDA approved" equipment (`layout.blade.php:278`, copied from the X bio), "personally involved in every critical step of testing" (`about.blade.php`), "We constantly invest in high-end equipment" (`about.blade.php`), "accurate within ±2 mg/dL" (`normal-blood-sugar...html:712`), "meets international standards" (`pathology-services...html:319`). GBP: "exceptional", "1 hour reporting". | file:line above | Remove or substantiate |
| 8 | **`lastReviewed: 2026-11-28` is asserted in schema on 5 pages that no doctor has reviewed.** `REVIEW_NEEDED.md` says review is still pending. | `vitamin-d...html:75`, `hba1c...:63`, `kidney...:64`, `lipid...:64`, `vitamin-b12...:63` | Remove until a doctor actually reviews |
| 9 | **Doctor entities are thin.** `Physician.sameAs` points to the lab's own social accounts, not the doctors' profiles. No registration numbers anywhere. Dr. Akshay Bali is absent from the people-directories found (Practo lists him wrongly). Test pages carry `meta author = "Maitri Diagnostic Lab"` only, with no named byline. | `dr-akshay-bali.blade.php:25-30`, 13 pages with `<meta name="author">` | Owner/doctor input needed |
| 10 | **GBP categories and services overclaim, and contact details have two bugs.** GBP adds "Medical imaging centre" (X-Ray, Ultrasound, MRI), "Diagnostic centre", DNA and blood-type testing, none offered on site. A second number (+91 82954 18389) appears in service descriptions but nowhere on site. On site: broken link `tel:9187089 20805` (`appointment-booking.blade.php:245`) and invalid "(+91) 087089 20805" (`contact.blade.php:145`). | as stated | GBP: owner. Site: two one-line fixes |

---

## 2. Part A: NAP consistency

### 2.1 Variant table (scope: views, static html, partials, app/, routes, `llm.txt`, `robots.txt`)

| Field | Variant | Count (files) | Where | Canonical? | Action |
|---|---|---|---|---|---|
| Name | **Maitri Diagnostic Lab** | majority | everywhere | **Yes** | keep |
| Name | Maitri Lab | 11 (3) | `blood-test...html:1345,1695`; `complete-blood-count...html:224,560`; `diagnostic-lab...html:103,106,488,785,790,813,996` | No | Replace with full name (FAQ schema text and visible text must change together) |
| Name | Maitri Diagnostics (plural) | 1 | `request-a-call-back.blade.php:31` | No | Replace |
| Name | Maitri Diagnostic (truncated) | 1 | `layout.blade.php:278` (footer, site-wide) | No | Replace |
| Name | "Maitri Diagnostic Lab - Pathology & Diagnostic Center" | 1 | `diagnostic-lab...html:279` | Descriptor, fine | optional |
| Name | alternateName "Maitri Diagnostic Lab Ambala" | 1 | `partials/business-schema.blade.php:6` | Acceptable | keep |
| Name | Logo file text "maitri diagnostics" | file | `uploads/2017/01/Maitri-Diagnostics.png` (viewed; reads "maitri" / "diagnostics"), used `layout.blade.php:184`, `404.blade.php`, schema `logoUrl` | Mismatch | Owner decision: new logo lockup reading "Maitri Diagnostic Lab", or accept |
| Name | Dissimilar "Maitri Diagnostic Centre/Center" | 0 | none as the lab's name (only generic "Diagnostic Center" phrases) | n/a | none |
| Address | `<address>`: "Next to DPGC, Near MRF Showroom, Baldev Nagar Camp, Ram Nagar, Ambala, Haryana 134007" | | `contact.blade.php:153-158` | **Yes** (matches ground truth) | keep |
| Address | Footer line "Maitri Diagnostic Lab, next to DPGC, near MRF SHOWROOM, Baldev Nagar Camp, Ram Nagar, Ambala, Haryana 134007" | 1 (all Blade pages) | `layout.blade.php:297` | Same content, different capitalisation | Align capitalisation |
| Address | "MRF SHOWROOM" (caps) | 12 (5) | `cbc...:591,693`, `full-body...:886,947`, others | Case only | Normalise |
| Address | **"Bali Clinic, Baldev Nagar, Ambala City, Ambala, Haryana 134007"** (no DPGC/MRF landmark) | 3 | `index.blade.php:478` (visible), `faq.blade.php:88` (visible) and `:271` (FAQPage schema) | **Legacy, inconsistent** | Replace with the canonical address; update FAQ visible and schema together |
| Address | PIN 134007 | 48 (21) | all | Yes; no other PIN found | keep |
| Address | Barnala Road / NH344 / Dayal Bagh / Model Town | 0 | not present in source | n/a | good (but directories still use it, Part D) |
| Phone | `+918708920805` | 87 (19) | meta, schema, tel/wa links | Yes (machine format) | keep |
| Phone | `+91-8708920805` | 58 (10) | test pages, schema | Acceptable | keep |
| Phone | `918708920805` (tel: and wa.me) | 55 (20) | e.g. `layout.blade.php:173,281`, `appointment-booking.blade.php:39` | tel: without `+` works but not E.164 | optional: use `tel:+918708920805` (the new mobile bar already does) |
| Phone | `+91 87089 20805` | 20 (7) | visible text | Yes (display) | keep |
| Phone | `(+91) 087089 20805` (visible text, `:145`) and bare `087089 20805` (title/anchor text, `:211,:226`) | 3 | `contact.blade.php:145,211,226` | `:145` is **not valid** (extra 0 after +91); `:211,:226` are the GBP-style local format | Change `:145` to `(+91) 87089 20805`; the other two are acceptable |
| Phone | `tel:9187089 20805` (space inside URI) | 1 | `appointment-booking.blade.php:245` | **Broken link** | Change to `tel:+918708920805` |
| Phone | any other lab number | 0 | none found (`1139838100` in `medical-excellence.blade.php:117-138` is an image/publication identifier, not a phone) | n/a | GBP uses +91 82954 18389 in service descriptions; not on site (see 3) |
| Email | `aks23bali@gmail.com` | 63 (17) | all | Yes; no other lab email | keep |
| Domain | `maitridiagnosticlab.com`, `maitrilab.in`, other | 0 in source | (the grep hit at `routes/web.php:58` was the route name `...complete-blood-count...`, a false positive) | Good | note: server `.htaccess` still carries a `.com` redirect block |
| Hours | "9AM – 7PM on all days" | many | see issue 1 | Matches site ground truth, **not GBP** | see 3 |
| Hours | "8AM–5PM" for same-day reports | 2 | `cytopathology.blade.php:62`, `hematology.blade.php:74` | Separate owner decision | open decision |
| WhatsApp | `wa.me/918708920805` | 55 incl. tel | blood-test, appointment, new mobile bar | Yes | keep |

### 2.2 Footer vs contact page
Not character-identical: footer (`layout.blade.php:297`) is one lowercase-landmark line prefixed by the lab name; contact page uses a multi-line `<address>` with Title-Case landmarks. Phone text also differs: footer `(+91) 87089 20805` (`layout.blade.php:281`), header `+91-87089 20805` (`:173`), contact page `(+91) 087089 20805` (`contact.blade.php:145`).

### 2.3 Brand string
`<title>` and og:title use per-page strings; `og:site_name` = "Maitri Diagnostic Lab" on layout and every standalone page (`layout.blade.php:32`, `blood-test...:35`, others). Schema `name` = "Maitri Diagnostic Lab". WebSite entity at `index.blade.php:14`. So the on-site brand string is consistent where it is machine-readable; the drift is in body copy, footer, logo, X bio/display name and GBP photo text.

### 2.4 Google Maps embeds and links
All **13** iframes resolve to the **same place**: `0x390fc868c8fafa4d:0x78c166d5b90782af` (CID 8701349023174853295), which is the same place ID as the GBP embed you supplied. Only the viewport centre differs (the marker is tied to the place, so it still lands on the lab):

| Embed | Files | Centre vs GBP pin |
|---|---|---|
| `d=3441.9932` | cbc, diagnostic-lab, full-body, lft, normal-blood-sugar, thyroid | about 251 m |
| `d=3441.9707` (the older "3441.97" embed) | contact (`contact.blade.php:29`), hba1c, kft, lipid, b12, vitamin-d | about 282 m |
| `d=45166` (zoomed out) | blood-test (`:1557`) | about 3.2 km, large area shown |

Recommendation (P3): replace all with the GBP embed you supplied (`d=3441.993097...`) so every page centres on the pin.

Links:
- `https://goo.gl/maps/rgnwaNbmuLmS9hsQ8` (schema `hasMap`, footer `layout.blade.php:292,305,310`, contact `:163`): **could not fetch** (connection to goo.gl timed out). Google retired `goo.gl/maps` short links in 2025, so these may already redirect to a generic page. Treat as at risk.
- `https://goo.gl/maps/u5TTV7MZWhPGMfhJ8` (`faq.blade.php:92`): **a different short link** from the footer; also could not fetch. Two different map links on one site is itself an inconsistency.
- `https://share.google/T9geS4lTEjrTDsCCl` (sameAs, GBP rating link, 12 uses): **resolves** to Google Search for "Maitri Diagnostic Lab" with knowledge-graph ID `kgmid=/g/11c485j87v`. Good: this confirms Google has an entity for the lab.
- `https://maps.app.goo.gl/31nkj3LCxGpx59T18` (supplied as the GBP Maps URL): **resolves, but to a coordinate search** (`/maps/search/30.379781, 76.794878`), not to the business listing. It is not a good `hasMap` target.
- Suggested `hasMap`: the place URL built from the CID, `https://www.google.com/maps?cid=8701349023174853295` (derived from the embed's place ID; open it once to confirm it lands on the listing before using).
- Schema geo `30.379753, 76.794900` vs GBP pin `30.379679, 76.794857`: about 9 m apart, acceptable.

### 2.5 Site vs GBP mismatch table

| Field | Site value | GBP value | Side to change |
|---|---|---|---|
| Name | Maitri Diagnostic Lab | Maitri Diagnostic Lab | match |
| Address | Next to DPGC, Near MRF Showroom, Baldev Nagar Camp, Ram Nagar, Ambala, Haryana 134007 | next to DPGC, near MRF SHOWROOM, Baldev Nagar Camp, Ram Nagar, Ambala, Haryana 134007 | match (case only) |
| Phone | +91 87089 20805 (contact page shows a malformed variant) | 087089 20805 | match; fix `contact.blade.php:145` |
| Website / appointment URL | `https://maitridiagnosticlab.in/`, `/appointment-booking` | same | match |
| **Hours** | 9AM-7PM, all 7 days (also in schema) | Mon-Sat 9AM-6PM, Sunday closed | **Owner decides** (see issue 1) |
| **Home collection** | "No home collection", visit-only | "Home collection: Free, available all over Haryana" in services; description says "convenient home sample collection" | **GBP** |
| Description | No "exceptional", no "free consultations" | "exceptional diagnostic services", "free consultations" | **GBP** (remove claims the site does not make) |
| Report timing | "Report timing depends on the test" (thyroid FAQ etc.) | "Thyroid Profile ... Reports in 1 Hour" and "maximum 1 hour" for serology | **GBP** unless the owner confirms and the site is updated |
| Categories | Pathology / diagnostic lab schema (`DiagnosticLab`, `MedicalBusiness`) | Medical laboratory (primary) plus Medical imaging centre (X-Ray, Ultrasound, MRI), Diagnostic centre, Blood testing service (blood type, DNA) | **GBP**: remove imaging, DNA, blood type unless offered (site mentions only a "Chest X-Ray" line inside a checkup list, `full-body...html:1080`) |
| Second phone | none | "+91 82954 18389" in about 10 service descriptions | **Owner decides**: add as a published secondary number or remove from GBP |
| Rating | 4.5 / 18 (home rating line and schema) | 4.5 / 18 | match |
| Social links | facebook.com/maitrilab, instagram.com/maitrilab, twitter.com/maitriambala | same three | match; but see Part D (Instagram unverified, X inactive since 2017) |
| Maps | `goo.gl/maps/...` (unverifiable) | maps.app.goo.gl pin + CID embed | **Site**: use CID-based URL |
| Photo/post text | n/a | "Best Diagnostic Lab in Ambala" variant | **GBP**: remove superlative |
| Prices | not touched (hard rule) | listed in GBP services (CBC ₹500, thyroid ₹450, etc.) | **Owner decision only; no change made or proposed here** |

---

## 3. Part B: E-E-A-T scorecard (YMYL medical)

### Experience: RISKY (real material exists, thin, one weak image)
- FOUND: real lab photo (doctor at microscope, `uploads/2015/09/Maitri-Diagnostic-Lab.jpg`), doctor portraits, real award/quiz photos on `medical-excellence.blade.php:117-138`. Invented testimonials: **none remain** (4 removed on 29 Nov; rating line links to GBP).
- MISSING: photos of the reception, sample-collection room, analysers, staff, report hand-over; any first-hand process walkthrough.
- RISKY: the exterior photo is a Street View-style capture (reuse restrictions); it is now schema-only. `about.blade.php`: "We constantly invest in high-end equipment" and footer `layout.blade.php:278` "state-of-the-art (FDA approved) equipments" are unverifiable, and the FDA phrase is copied from the X bio.

### Expertise: FOUND but unsupported at the credential level
- FOUND: standalone bio pages `dr-akshay-bali.blade.php` and `dr-maitrayee-roy.blade.php` with Physician JSON-LD (`jobTitle: "MD (Pathology)"`, `medicalSpecialty`, `worksFor`, `image`, `url`). Printed on the pages: Dr. Roy MBBS Manipal College of Medical Sciences 2009, MD Pathology JNMC Belgaum 2013 (gold medal), AIIMS senior residency, SRL Gurgaon, "19 publications"; Dr. Bali MBBS Vinayaka Mission's 2009, MD Pathology JNMC, Dr Lal PathLabs chief of lab, start-up labs in Jind and Rohtak.
- MISSING: **medical registration numbers (NMC / Haryana Medical Council) are printed nowhere on the site.** A third-party directory (Eka Care) lists a registration for Dr. Roy; it must be confirmed by the doctor before use. Nothing found for Dr. Bali.
- RISKY: `Physician.sameAs` lists the **lab's** Twitter/Facebook/Instagram, not the doctor's own profiles. No `alumniOf`/`hasCredential`, though the qualifications are printed on the page, so they could be added (only what is printed).
- Bylines/dates (table below). 13 pages carry `<meta name="author" content="Maitri Diagnostic Lab">` (organisation, not a person). Only the CBC guide names the doctors (`complete-blood-count...html:13` and schema author at `:52`).
- Third-party inconsistency: directories give 8, 13 and 15 years of experience for Dr. Roy, and "MBBS University of Kathmandu" (consistent with Manipal College of Medical Sciences being affiliated to Kathmandu University, but verify). Practo lists Dr. Bali as a "general physician". No people-directory entry for Dr. Bali was found by search.

### Authoritativeness: MISSING
- Outbound authority links exist on **one** page: `pathology-services-ambala.html:571-572` links to the **home pages** of icmr.gov.in and who.int under the labels "ICMR Laboratory Guidelines" and "WHO Laboratory Standards" (root links, so the labels overstate what the destination shows). No ICMR/WHO/NIH/MedlinePlus citations on any test or explainer page.
- No links from the site to the doctors' external profiles (Practo, Justdial, Eka Care, MyUpchar, DocIndia pages exist; no personal sites found). No inbound links from those profiles to the lab website could be confirmed (pages not fetchable or not checked).
- `sameAs` on the organisation: Facebook, X, Instagram, GBP share link (Part C).
- Awards/press: `medical-excellence.blade.php` has real photos and a publications list; nothing independently verifiable was cross-checked.

### Trustworthiness: mostly FOUND, with gaps
- FOUND: phone/email/address in header and footer on all Blade pages; about page; privacy policy (`privacy-policy.blade.php`, report confidentiality at `:75`); terms (`terms-and-conditions.blade.php:55,65` informational-use and "reports support, not replace, your doctor"); FAQ confidentiality (`faq.blade.php:185`); HTTPS on the live site; contact form validation and honeypot (`ContactController.php`; end-to-end delivery **not tested** in this audit).
- MISSING: complaint/feedback channel (no page mentions complaint or grievance); owner/proprietor statement and "established in" year on the about page; Clinical Establishments Act registration or lab licence is **not printed anywhere**: **owner to confirm if applicable**.
- RISKY: stale WordPress `http://` head links (`layout.blade.php:84-92`, not resources, so no mixed-content block, but they advertise a dead WP API on http); unverifiable claims listed in issue 7; accreditation/"best"/same-day/home-collection claims are clean in source except the approved exceptions (former-employer NABL/CAP on bio pages, same-day lines in `faq`, `cytopathology`, `hematology`).

### YMYL content quality per page

| Page | Named byline | Date | Sources | Disclaimer | Gap |
|---|---|---|---|---|---|
| blood-test-ambala-haryana | org only (`meta author`) | none | none | **N** | no disclaimer, no sources |
| cbc-test-ambala-haryana | org only | none | none | **N** | same |
| complete-blood-count-cbc-test-guide | **Dr. Bali and Dr. Roy** (`:13`, schema `:52`) | datePublished 2024-01-15, dateModified 2026-11-28 | none | **N** | 2024 publish date unverifiable; no sources; no disclaimer |
| diagnostic-lab-ambala-haryana | org only | none | none | N | no disclaimer |
| full-body-checkup-after-30 | org only | none | none | N | lists tests; no disclaimer; text names "leading physicians" (`:1054`) |
| lft-test-ambala-haryana | org only | none | none | N | "Reports in 24 Hours" (`:173`) |
| normal-blood-sugar-levels | org only | none | none | N | gives diagnostic ranges and "accurate within ±2 mg/dL" (`:712`) with no disclaimer or source |
| thyroid-test-ambala-haryana | org only | none | none | N | no disclaimer |
| hba1c / kft / lipid / vitamin-b12 / vitamin-d | org only | **`lastReviewed` 2026-11-28 (not backed by a real review)** | none | **Y** ("general information, not medical advice") | remove `lastReviewed` until reviewed; add sources |
| pathology-services-ambala | none | none | ICMR/WHO root links | **Y** (`:577`) | generic links; "international standards" claim (`:319`) |
| test-list / price-list / faq / hematology etc. | none | none | none | none | informational; faq holds the same-day line |

---

## 4. Part C: entity / knowledge-graph signals

| Signal | Status | Detail |
|---|---|---|
| Master entity | OK | One `DiagnosticLab`/`MedicalBusiness` block, `@id https://maitridiagnosticlab.in/#organization`, from `partials/business-schema.blade.php`; included only on home, about and contact. No duplicate full definitions elsewhere. |
| name / alternateName | OK | "Maitri Diagnostic Lab" / "Maitri Diagnostic Lab Ambala" |
| logo / image | OK, one concern | logo 329×193 PNG reading "maitri diagnostics"; `image` list starts with the exterior photo (Street View-like) |
| sameAs | **Check** | Facebook, X, Instagram, `share.google` (GBP). The `share.google` link resolves and shows `kgmid /g/11c485j87v`. X exists (35 posts, last post March 2017, bio "Maitri Diagnostic is a pathology laboratory ..."). Instagram profile **could not be verified** and did not appear in search. |
| hasMap | **Weak** | `goo.gl/maps/...` unverifiable, possibly retired. Use the CID place URL. |
| contactPoint | OK | telephone, email, `customer service` |
| areaServed | OK | Ambala, Ambala Cantt, Ambala City, Baldev Nagar, Ram Nagar. All plain text, no visible-page contradiction. |
| openingHoursSpecification | **Conflict** | all 7 days 09:00-19:00 vs GBP Mon-Sat 09:00-18:00. |
| employee to Physician @ids | OK | both `#physician` @ids point at the real profile routes |
| ReserveAction | OK | target `/appointment-booking` |
| aggregateRating | **P3 risk** | 4.5 / 18 on the home page only, with a visible matching line. Google treats self-served LocalBusiness review markup as ineligible for rich results, so no benefit and some risk; consider removing. |
| hasOfferCatalog | OK | test names and URLs, **no prices** (consistent with the pricing rule) |
| Declared but not visible | none found | schema description ("Samples are collected at the lab; patients visit in person or book a slot online") matches visible copy |
| Physician entities | **Thin** | `sameAs` are the lab's socials; no registration; matching bio text is on the page; add `alumniOf` only from printed text |
| About page entity statement | **Weak** | `about.blade.php` has what/where/approach, but no "since year", no owner/proprietor line, and includes unverifiable process claims ("personally involved in every critical step") |
| Brand disambiguation | **Needs work** | Same-name businesses found: **Maitri Diagnostics Pvt Ltd** (Facebook), **Maitri Diagnostics** (Panvel, Bangalore), **Maitri Labs** (a separate Facebook page, `facebook.com/maitrilabs`, a Trinidad business), **Maitri Diagnostic Centre**, Siliguri (Justdial), **Matri X-Ray Center**. Our site uses "Ambala" in titles and the full address in the footer, which differentiates well. The X profile says "Ambala City" and the Facebook page gives Baldev Nagar. The logo ("maitri diagnostics") and "Maitri Lab" copy make us look like those other entities. |
| Wikidata / Wikipedia / Crunchbase | none found | not searched beyond general web search; nothing returned |

---

## 5. Part D: off-site citations

Source column notes how the data was obtained. "Search snippet" means the page itself could not be fetched.

| Source | URL | Name shown | Address shown | Phone shown | Website shown | Hours | Doctors | Match? / action |
|---|---|---|---|---|---|---|---|---|
| Google (share link) | `share.google/T9geS4lTEjrTDsCCl` (fetched) | Maitri Diagnostic Lab | n/a (search page) | n/a | n/a | n/a | n/a | resolves; `kgmid /g/11c485j87v`. OK |
| Facebook | facebook.com/maitrilab (search snippet; direct fetch 400) | Maitri Diagnostic Lab | Baldev Nagar, Ambala | listed | **maitridiagnosticlab.com (old domain)** | not seen | n/a | **Mismatch: website field.** Owner edits page |
| X / Twitter | x.com/maitriambala (fetched) | "Maitri DiagnosticLab" | "Ambala, India" | none | none | n/a | n/a | Name variant; bio says "Maitri Diagnostic" and repeats "FDA approved"; last post Mar 2017. Update bio and website or retire |
| Instagram | instagram.com/maitrilab | not verified | | | | | | **Could not verify**; not found in search. Confirm the account exists before keeping it in sameAs |
| Practo (clinic) | `practo.com/ambala/clinic/maitri-diagnostic-lab-ambala-city` (blocked 403; search snippet) | Maitri Diagnostic Lab | Ambala City | **+91 44 4813 2958 (Chennai code, looks wrong)** | not seen | Mon-Sat with midday break; Sunday 9:00-13:30 | Dr. Roy (pathologist, fee ₹150), **Dr. Akshay Bali as "general physician"** | **Mismatch** on phone, hours, Dr. Bali's role. Claim and edit |
| Practo (doctor) | `practo.com/ambala/doctor/maitrayee-roy-pathologist` (search only) | Dr. Maitrayee Roy | Ambala City | | | | | review for NAP |
| Justdial (lab) | `justdial.com/Ambala/Maitri-Diagnostic-Lab-Next-To-Muthoot-Showroom-Baldev-Nagar/...` (blocked; snippet) | Maitri Diagnostic Lab | **"Bali Clinic, Next to Muthoot Showroom, Barnala Road, Baldev Nagar, Ambala-134007"** | not seen | not seen | "open until 8:30 pm" | | **Mismatch**: legacy landmark; rating 4.4 / 20 (GBP 4.5 / 18) |
| Justdial (doctor) | `justdial.com/Ambala/Dr-Maitrayee-Roy-Maitri-Diagnostic-Lab-Besides-Muthoot-Finance-Ambala-City/...` (snippet) | Dr. Maitrayee Roy (Maitri Diagnostic Lab) | Besides Muthoot Finance, Ambala City; one listing shows PIN **134003** | | | | | **Mismatch**: PIN and landmark |
| MyUpchar | `myupchar.com/en/doctors/ambala/ambala-city/pathology/dr-maitrayee-roy-71056` (fetched) | Maitri Diagnostic Lab | **"Barnala Road, Baldev Nagar, Delhi-Chandigarh Highway, Landmark: Besides Muthoot Finance"** | none | none | **Tue/Wed 10:30 PM-2:00 AM (clearly wrong)** | Dr. Roy | **Mismatch**: address, hours |
| DocIndia | `docindia.org/doctors/ambala/dr-maitrayee-roy-pathology` (fetched) | Maitri Diagnostic Lab | "Barnala Road, Baldev Nagar, Delhi-Chandigarh Highway" | none | none | | Dr. Roy, "consultant histopathologist and proprietor", years 2016-2017; experience shown as 13 years | **Mismatch**: address; dated career entry |
| Eka Care | `eka.care/doctor/dr-maitrayee-roy-1` (fetched) | Dr. Maitrayee Roy | not extracted | | | | Dr. Roy, shows "15 years" experience and a registration number | experience differs from other directories; registration needs the doctor's confirmation |
| Quikr | `quikr.com/services/amp/diagnostic-labs-in-baldev-nagar-ambala-evaluate` (fetched) | no Maitri mention found on the fetched page | | | | | | not a listing for the lab |
| Sulekha, IndiaMART, Lybrate, Credihealth, 1mg/Tata1mg, Healthians-type aggregators | targeted search with domain filter | **no listing found** | | | | | | not proof of absence; check manually |
| GenexEHR | | not searched | | | | | | check manually |
| Bing Places, Apple Maps | | not checked | | | | | | owner to claim/check |
| Similarly named businesses | `facebook.com/maitrilabs` (Maitri Labs, Trinidad), `facebook.com/people/Maitri-Diagnostics-Pvt-Ltd/...`, Maitri Diagnostics (Panvel/Bangalore), `Maitri Diagnostic Centre` (Siliguri, Justdial), `facebook.com/MatriLab` | different businesses | | | | | | do not merge or link; keep "Ambala" in all names |

---

## 6. Fix list

### (a) Site code fixes
| Pri | File:line | Exact fix |
|---|---|---|
| P1 | `index.blade.php:478` | Replace "Bali Clinic, Baldev Nagar, Ambala City, Ambala, Haryana 134007" with "Next to DPGC, Near MRF Showroom, Baldev Nagar Camp, Ram Nagar, Ambala, Haryana 134007" |
| P1 | `faq.blade.php:88` and `:271` | Same replacement in the visible answer **and** the FAQPage schema text together ("situated in Bali Clinic, Baldev Nagar, Ambala City" is the legacy address) |
| P1 | `appointment-booking.blade.php:245` | `href="tel:9187089 20805"` to `href="tel:+918708920805"` |
| P1 | `contact.blade.php:145` | "(+91) 087089 20805" to "(+91) 87089 20805" |
| P1 | After the owner confirms hours: `contact.blade.php:186`, `partials/business-schema.blade.php:19-20,98-103` (use per-day specs if Sunday is closed), 5 new test pages, `diagnostic-lab...html:114,743,804`, `blood-test...html:1553`, `lft...html:476` | Update to the confirmed hours everywhere in one pass |
| P1 | `layout.blade.php:278` | Name to "Maitri Diagnostic Lab"; drop "(FDA approved)" and "state-of-the-art" unless documented |
| P1 | `about.blade.php` ("personally involved in every critical step", "constantly invest in high-end equipment") | Remove or state only facts printed on the bio pages |
| P1 | 5 new test pages (`vitamin-d...:75`, `hba1c...:63`, `kidney...:64`, `lipid...:64`, `vitamin-b12...:63`) | Remove `"lastReviewed"` until a doctor has actually reviewed that page |
| P2 | `request-a-call-back.blade.php:31` | "Maitri Diagnostics ," to "Maitri Diagnostic Lab," |
| P2 | `blood-test...html:1345,1695`; `complete-blood-count...html:224,560`; `diagnostic-lab...html:103,106,488,785,790,813,996` | "Maitri Lab" to "Maitri Diagnostic Lab" (visible and FAQ schema text together on diagnostic-lab) |
| P2 | `faq.blade.php:92` | Use the same map link as the footer (after replacing both with the CID-based URL) |
| P2 | `partials/business-schema.blade.php` `hasMap` and footer `layout.blade.php:292,305,310`, contact `:163` | Replace `goo.gl/maps/...` with `https://www.google.com/maps?cid=8701349023174853295` (verify it opens the listing first) |
| P2 | `dr-akshay-bali.blade.php:25-30`, `dr-maitrayee-roy.blade.php` | Replace the lab's socials in `Physician.sameAs` with the doctors' own profile URLs once supplied; add `alumniOf` only from text already on the page |
| P2 | `normal-blood-sugar...html:712`, `pathology-services...html:319` | Remove "accurate within ±2 mg/dL" and "meets international standards" unless substantiated |
| P2 | Disclaimer block on blood-test, cbc, cbc guide, diagnostic-lab, full-body, lft, normal-blood-sugar, thyroid | Add the same "general information, not medical advice" paragraph used on the 5 new pages |
| P3 | Standalone-page embeds (see 2.4) | Swap to the GBP embed so every map centres on the pin |
| P3 | `layout.blade.php:84-92` | Remove stale WordPress `http://` head links |
| P3 | `business-schema.blade.php:161` aggregateRating | Consider removing self-served rating markup |
| P3 | `pathology-services...html:571-572` | Point to specific ICMR/WHO documents or drop the labels |
| P3 | 13 pages `<meta name="author">` | Set to a named doctor only when that doctor has actually reviewed the page |

### (b) GBP fixes (owner, in the dashboard)
| Pri | Fix |
|---|---|
| P1 | Remove "home sample collection" from the description and delete the "Home collection (Free, all over Haryana)" service |
| P1 | Align hours with reality (Mon-Sat 9-6 with Sunday closed, or the site's 9-7 every day) and make the site match |
| P1 | Remove "Medical imaging centre" (X-Ray, Ultrasound, MRI) and DNA/blood-type services unless offered |
| P1 | Remove "exceptional", "free consultations" and "1 hour reporting" claims; avoid "Best Diagnostic Lab in Ambala" in photo or post text |
| P2 | Decide on the second number +91 82954 18389: publish it on site or remove it from service descriptions |
| P2 | Keep the address spelling identical to the site (same capitalisation) |
| P2 | Add real photos: exterior (own photo), reception, collection room, equipment |

### (c) Off-site citation fixes
| Pri | Directory | Fix |
|---|---|---|
| P1 | Facebook | Replace website `maitridiagnosticlab.com` with `https://maitridiagnosticlab.in/` |
| P1 | Practo | Correct phone to +91 87089 20805, hours, address; correct Dr. Akshay Bali's specialty (MD Pathology) |
| P1 | Justdial (lab and doctor) | Update address (drop "Bali Clinic"; use the DPGC/MRF landmarks), PIN 134007 (one listing shows 134003), hours, website |
| P2 | MyUpchar, DocIndia | Update the address text; remove the wrong Tue/Wed late-night timings and the 2016-2017 "proprietor" career line |
| P2 | X | Update bio (name, website), remove "FDA approved", or retire the account and drop it from sameAs |
| P2 | Instagram | Confirm the account exists and matches; otherwise remove from sameAs |
| P3 | Bing Places, Apple Maps, Sulekha, Lybrate, Credihealth | Check for existing listings and claim |

### (d) Needs owner or doctor input
| Pri | Item |
|---|---|
| P1 | True opening hours (and whether Sunday is open) |
| P1 | Whether home collection is, or will be, offered (currently: not) |
| P1 | Doctor review before any "reviewed by" or `lastReviewed` markup returns; the two doctors still need to read `REVIEW_NEEDED.md` |
| P2 | NMC / Haryana Medical Council registration numbers for both doctors (a third-party directory lists one for Dr. Roy; she should confirm it) |
| P2 | Doctors' own profile links (Practo, Eka Care, personal sites) for `sameAs` and outbound links |
| P2 | Clinical Establishments registration or lab licence details, if applicable |
| P2 | A real exterior photo and real lab-interior/equipment photos |
| P2 | Logo wording: "maitri diagnostics" vs "Maitri Diagnostic Lab" |
| P3 | A complaint/feedback address or form; "established in" year for the about page |
| P3 | Real review text, with the reviewer's permission, if any is to be shown |

---

## 7. Needs GBP data
No `<<FILL>>` fields were left in the supplied GBP block. Items that are supplied but unusable or incomplete:
- **Place ID (`ChIJ...`) was not supplied.** The CID (decimal 8701349023174853295) was derived from the embed's place token `0x390fc868c8fafa4d:0x78c166d5b90782af`.
- The supplied "Maps URL" resolves to a **coordinate pin**, not the listing.
- GBP services list prices; per the standing pricing rule none were compared, changed or proposed.
- GBP hours show "Closed today" without stating whether today (Sunday) is the regular weekly closure; Sunday: Closed is taken as the regular schedule.
