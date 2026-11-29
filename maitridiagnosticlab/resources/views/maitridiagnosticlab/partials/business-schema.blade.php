@php
    // Single source of truth for the master business entity.
    // Included ONLY on home (index.blade.php), about.blade.php and contact.blade.php.
    $biz = [
        'name' => 'Maitri Diagnostic Lab',
        'alternateName' => 'Maitri Diagnostic Lab Ambala',
        'url' => 'https://maitridiagnosticlab.in/',
        'description' => 'Pathology and diagnostic testing lab in Ambala, Haryana, offering blood tests, histopathology, cytopathology, hematology and clinical chemistry services. Samples are collected at the lab; patients visit in person or book a slot online.',
        'telephone' => '+91-8708920805',
        'email' => 'aks23bali@gmail.com',
        'streetAddress' => 'Next to DPGC, Near MRF Showroom, Baldev Nagar Camp, Ram Nagar',
        'addressLocality' => 'Ambala',
        'addressRegion' => 'Haryana',
        'postalCode' => '134007',
        'addressCountry' => 'IN',
        'latitude' => 30.379753,
        'longitude' => 76.794900,
        'hasMap' => 'https://www.google.com/maps?cid=8701349023174853295',
        'opens' => '09:00',
        'closes' => '19:00',
        'sameAs' => [
            'https://www.facebook.com/maitrilab/',
            'https://twitter.com/maitriambala',
            'https://www.instagram.com/maitrilab',
            'https://share.google/T9geS4lTEjrTDsCCl',
        ],
        'gbpUrl' => 'https://share.google/T9geS4lTEjrTDsCCl',
        'ratingValue' => 4.5,
        'reviewCount' => 18,
        'medicalSpecialty' => ['Pathology', 'Hematology', 'Clinical Chemistry', 'Immunohistochemistry', 'Histopathology'],
        'areaServed' => ['Ambala', 'Ambala Cantt', 'Ambala City', 'Baldev Nagar', 'Ram Nagar'],
        'knowsAbout' => [
            'Blood tests', 'Thyroid tests', 'Liver function test (LFT)', 'Kidney function test (KFT)',
            'HbA1c', 'Lipid profile', 'Vitamin D', 'Vitamin B12', 'Histopathology',
            'Cytopathology', 'Hematology', 'Clinical chemistry',
        ],
        'logoUrl' => 'https://maitridiagnosticlab.in/maitridiagnosticlab/wp-content/uploads/2017/01/Maitri-Diagnostics.png',
        'logoWidth' => 329,
        'logoHeight' => 193,
        'images' => [
            'https://maitridiagnosticlab.in/maitridiagnosticlab/wp-content/uploads/2026/11/maitri-diagnostic-lab-exterior.jpg',
            'https://maitridiagnosticlab.in/maitridiagnosticlab/wp-content/uploads/2015/09/Maitri-Diagnostic-Lab.jpg',
            'https://maitridiagnosticlab.in/maitridiagnosticlab/wp-content/uploads/2015/09/About-Maitri-Diagnostic.jpg',
        ],
        'offerCatalog' => [
            ['name' => 'CBC Test', 'url' => 'https://maitridiagnosticlab.in/cbc-test-ambala-haryana'],
            ['name' => 'LFT Test', 'url' => 'https://maitridiagnosticlab.in/lft-test-ambala-haryana'],
            ['name' => 'Thyroid Test', 'url' => 'https://maitridiagnosticlab.in/thyroid-test-ambala-haryana'],
            ['name' => 'Blood Sugar Test', 'url' => 'https://maitridiagnosticlab.in/normal-blood-sugar-levels-ambala-haryana'],
            ['name' => 'Vitamin D Test', 'url' => 'https://maitridiagnosticlab.in/vitamin-d-test-ambala-haryana'],
            ['name' => 'Vitamin B12 Test', 'url' => 'https://maitridiagnosticlab.in/vitamin-b12-test-ambala-haryana'],
            ['name' => 'HbA1c Test', 'url' => 'https://maitridiagnosticlab.in/hba1c-test-ambala-haryana'],
            ['name' => 'Lipid Profile Test', 'url' => 'https://maitridiagnosticlab.in/lipid-profile-test-ambala-haryana'],
            ['name' => 'Kidney Function Test (KFT)', 'url' => 'https://maitridiagnosticlab.in/kidney-function-test-kft-ambala-haryana'],
        ],
        'employees' => [
            ['@id' => 'https://maitridiagnosticlab.in/profile/dr-akshay-bali#physician'],
            ['@id' => 'https://maitridiagnosticlab.in/profile/dr-maitrayee-roy#physician'],
        ],
    ];
@endphp
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": ["DiagnosticLab", "MedicalBusiness"],
    "@id": "https://maitridiagnosticlab.in/#organization",
    "name": "{{ $biz['name'] }}",
    "alternateName": "{{ $biz['alternateName'] }}",
    "url": "{{ $biz['url'] }}",
    "description": "{{ $biz['description'] }}",
    "telephone": "{{ $biz['telephone'] }}",
    "email": "{{ $biz['email'] }}",
    "image": [
        @foreach ($biz['images'] as $img)
        "{{ $img }}"{{ !$loop->last ? ',' : '' }}
        @endforeach
    ],
    "logo": {
        "@type": "ImageObject",
        "url": "{{ $biz['logoUrl'] }}",
        "width": {{ $biz['logoWidth'] }},
        "height": {{ $biz['logoHeight'] }}
    },
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "{{ $biz['streetAddress'] }}",
        "addressLocality": "{{ $biz['addressLocality'] }}",
        "addressRegion": "{{ $biz['addressRegion'] }}",
        "postalCode": "{{ $biz['postalCode'] }}",
        "addressCountry": "{{ $biz['addressCountry'] }}"
    },
    "geo": {
        "@type": "GeoCoordinates",
        "latitude": {{ $biz['latitude'] }},
        "longitude": {{ $biz['longitude'] }}
    },
    "hasMap": "{{ $biz['hasMap'] }}",
    "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
        "opens": "{{ $biz['opens'] }}",
        "closes": "{{ $biz['closes'] }}"
    },
    "medicalSpecialty": [
        @foreach ($biz['medicalSpecialty'] as $spec)
        "{{ $spec }}"{{ !$loop->last ? ',' : '' }}
        @endforeach
    ],
    "areaServed": [
        @foreach ($biz['areaServed'] as $area)
        "{{ $area }}"{{ !$loop->last ? ',' : '' }}
        @endforeach
    ],
    "knowsAbout": [
        @foreach ($biz['knowsAbout'] as $topic)
        "{{ $topic }}"{{ !$loop->last ? ',' : '' }}
        @endforeach
    ],
    "sameAs": [
        @foreach ($biz['sameAs'] as $url)
        "{{ $url }}"{{ !$loop->last ? ',' : '' }}
        @endforeach
    ],
    "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "{{ $biz['telephone'] }}",
        "email": "{{ $biz['email'] }}",
        "contactType": "customer service"
    },
    "potentialAction": {
        "@type": "ReserveAction",
        "target": {
            "@type": "EntryPoint",
            "urlTemplate": "https://maitridiagnosticlab.in/appointment-booking",
            "actionPlatform": ["http://schema.org/DesktopWebPlatform", "http://schema.org/MobileWebPlatform"]
        }
    },
    "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Diagnostic Tests",
        "itemListElement": [
            @foreach ($biz['offerCatalog'] as $item)
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "MedicalTest",
                    "name": "{{ $item['name'] }}",
                    "url": "{{ $item['url'] }}"
                }
            }{{ !$loop->last ? ',' : '' }}
            @endforeach
        ]
    },
    "employee": [
        @foreach ($biz['employees'] as $emp)
        { "@id": "{{ $emp['@id'] }}" }{{ !$loop->last ? ',' : '' }}
        @endforeach
    ]
    @if ($showRating ?? false)
    ,
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": {{ $biz['ratingValue'] }},
        "reviewCount": {{ $biz['reviewCount'] }}
    }
    @endif
}
</script>
