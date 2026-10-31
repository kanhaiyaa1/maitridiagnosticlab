# Price Mismatches — Fix Pass 2, Item 6

Source of truth: `maitridiagnosticlab/resources/views/maitridiagnosticlab/price-list.blade.php`

| Page | What the page said | What the price list says | Action taken |
|---|---|---|---|
| `blood-test-ambala-haryana.html` | CBC "Starting ₹250" | CBC = ₹250 | Match — no change |
| `blood-test-ambala-haryana.html` | Thyroid Profile Test "Starting ₹450" | TFT (TSH+T3+T4 combined) = ₹400 | Corrected to ₹400 |
| `blood-test-ambala-haryana.html` | Diabetes Blood Test "Starting ₹200" | FBS/PPBS/RBS = ₹80 each | Corrected to ₹80 |
| `blood-test-ambala-haryana.html` | Lipid Profile Test "Starting ₹500" | Lipid profile (complete, all inclusive) = ₹300 | Corrected to ₹300 |
| `blood-test-ambala-haryana.html` | Liver Function Test (LFT) "Starting ₹600" | LFT (complete) = ₹400 | Corrected to ₹400 |
| `blood-test-ambala-haryana.html` | Kidney Function Test (KFT) "Starting ₹550" | RFT (complete, all inclusive) = ₹300 | Corrected to ₹300 |
| `blood-test-ambala-haryana.html` | Vitamin D & B12 Test "Starting ₹800" | Vit D = ₹1,000, Vit B12 = ₹1,000 (no bundled price listed) | Corrected to ₹1,000 |
| `blood-test-ambala-haryana.html` | "Full Body Health Checkup — Starting ₹1,999" service card | No package/checkup pricing exists in price list at all | Card removed |
| `blood-test-ambala-haryana.html` | "Popular Blood Test Packages" section — Basic ₹999, Comprehensive ₹1,999, Premium ₹3,499 (3 full cards with feature lists) | No package pricing exists in price list | Entire section removed (supplementary/upsell content, not the page's core topic) |
| `blood-test-ambala-haryana.html` | Body paragraph: "...from ₹200 (blood sugar) to ₹800 (vitamin)...packages range from ₹999...to ₹3,499..." | Individual-test floor is ₹50 (ESR), ceiling ₹1,000 (vitamins); no package pricing exists | Rewritten to correct individual figures and remove all package-price claims; added a link to the real price-list page |
| `cbc-test-ambala-haryana.html` | CBC ₹250 (title, meta x4, badges, table, body text — 9 occurrences) | CBC = ₹250 | All match — no change |
| `complete-blood-count-cbc-test-guide.html` | CBC ₹250 (2 occurrences) | CBC = ₹250 | Match — no change |
| `diagnostic-lab-ambala-haryana.html` | "Blood Tests" category card "From ₹200" | Cheapest blood/hematology-category test (ESR) = ₹50 | Corrected to ₹50 |
| `diagnostic-lab-ambala-haryana.html` | "Pathology Tests" category card "From ₹500" | Cheapest pathology-category test (AFB sputum) = ₹200 | Corrected to ₹200 |
| `diagnostic-lab-ambala-haryana.html` | "Clinical Chemistry" category card "From ₹400" | Cheapest clinical-chemistry test (several at ₹80: FBS, Alb, SGOT, SGPT, BUN, Creat) = ₹80 | Corrected to ₹80 |
| `diagnostic-lab-ambala-haryana.html` | "Hematology" category card "From ₹300" | Cheapest hematology test (ESR) = ₹50 | Corrected to ₹50 |
| `diagnostic-lab-ambala-haryana.html` | "Hormone Tests" category card "From ₹600" | Cheapest hormone-category test (T3/T4) = ₹150 | Corrected to ₹150 |
| `diagnostic-lab-ambala-haryana.html` | "Infectious Disease" category card "From ₹450" | Cheapest infectious-disease test (MP/Typhi-dot) = ₹200 | Corrected to ₹200 |
| `diagnostic-lab-ambala-haryana.html` | "Immunofluorescence" category card "From ₹1,200" | Cheapest IF test (IgG/IgA/IgM/C3, each) = ₹700 | Corrected to ₹700 |
| `diagnostic-lab-ambala-haryana.html` | "Health Checkups" category card "From ₹999" | No package/checkup pricing exists in price list | Card removed |
| `diagnostic-lab-ambala-haryana.html` | "Popular Diagnostic Packages" section — Basic ₹999, Comprehensive ₹1,999, Premium ₹3,499 (3 full cards, identical to the ones on blood-test page) | No package pricing exists in price list | Entire section removed |
| `diagnostic-lab-ambala-haryana.html` | Body paragraph: "...packages range from ₹999...to ₹3,499..." | No package pricing exists | Rewritten to remove the package-price claim, kept the correct ₹50 floor |
| `lft-test-ambala-haryana.html` | LFT "Starting ₹600" (title, 2 meta tags, badge, price display, body text — 6 occurrences) | LFT (complete) = ₹400 | All corrected to ₹400 |

## Skipped / flagged (not fixed — needs your decision)

**`full-body-checkup-after-30-ambala-haryana.html` — its own package tiers:**
- Basic: ₹979 onwards
- Comprehensive: ₹1,500 – ₹2,500
- Premium: ₹3,000 onwards

`price-list.blade.php` has **zero package/bundle pricing** — it only lists individual tests. Strictly applying "remove any package or price with no match" would mean deleting this page's entire pricing section — but this page's sole purpose is selling these three checkup tiers; removing them would gut the page's core content and its only conversion mechanism, not just fix a stray number.

This is also the same `₹979` figure that Fix Pass 2 item 8 explicitly instructed adding as the Product schema's `lowPrice` — so the schema and the visible page content are at least internally consistent with each other, just not sourced against price-list.blade.php.

**I did not delete this content.** The three numbers (979 / 1,500–2,500 / 3,000+) remain exactly as they were. If these are real package prices the lab actually charges, the fix is to add them to `price-list.blade.php` as the source of truth, not to delete them from this page. If they're placeholder numbers, they need real figures from the client — I won't invent some.

Also worth noting: three different pages have historically shown three *different* sets of numbers for what was presented as the same "Basic/Comprehensive/Premium" concept (979 vs. 999, 1,500–2,500 vs. 1,999, 3,000+ vs. 3,499). The duplicate package sections on `blood-test-ambala-haryana.html` and `diagnostic-lab-ambala-haryana.html` are now removed (see table above), so this page's numbers are the only package pricing left on the site — but they're still unverified against any source file.
