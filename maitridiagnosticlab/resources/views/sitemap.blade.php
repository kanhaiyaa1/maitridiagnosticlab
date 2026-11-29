<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Main Pages -->
    <url>
        <loc>{{ route('home') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('about') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('specialities') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>

    <!-- Service Pages -->
    <url>
        <loc>{{ route('services.histopathology') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services.immunohistochemistry') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services.cytopathology') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services.immunofluorescence') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services.hematology') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services.clinical-chemistry') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services.hormones-and-cancer-markers') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services.clinical-pathology') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services.infectious-disease-serology') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>

    <!-- Team Pages -->
    <url>
        <loc>{{ route('doctors') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('profile.dr-akshay-bali') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('profile.dr-maitrayee-roy') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>

    <!-- Info Pages -->
    <url>
        <loc>{{ route('medical-excellence') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('test-list') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('price-list') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('faq') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>

    <!-- Special Services -->
    <url>
        <loc>{{ route('bone-marrow') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('personalized-health-check') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>

    <!-- Conversion Pages -->
    <url>
        <loc>{{ route('appointment-booking') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('contact') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('request-a-call-back') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>

    <!-- Location-Specific Pages (Ambala, Haryana) -->
    <url>
        <loc>{{ route('blood-test-ambala-haryana') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('diagnostic-lab-ambala-haryana') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('thyroid-test-ambala-haryana') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('full-body-checkup-after-30-ambala-haryana') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('normal-blood-sugar-levels-ambala-haryana') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    <url>
        <loc>{{ route('cbc-test-ambala-haryana') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('lft-test-ambala-haryana') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('pathology-services-ambala') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('vitamin-d-test-ambala-haryana') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('vitamin-b12-test-ambala-haryana') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('hba1c-test-ambala-haryana') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('lipid-profile-test-ambala-haryana') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <url>
        <loc>{{ route('kidney-function-test-kft-ambala-haryana') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>

    <!-- Educational Content -->
    <url>
        <loc>{{ route('complete-blood-count-cbc-test-guide') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>

    <!-- Legal Pages -->
    <url>
        <loc>{{ route('privacy-policy') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.3</priority>
    </url>
    <url>
        <loc>{{ route('terms-and-conditions') }}</loc>
        <lastmod>2026-11-28</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.3</priority>
    </url>
</urlset>
