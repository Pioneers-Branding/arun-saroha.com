<?php
/**
 * Structured JSON-LD Schema for Location & Condition Pages
 * Outputs BreadcrumbList, MedicalWebPage, and FAQPage schemas.
 */

if (!defined('LOCATION_SCHEMA_RENDERED')) {
    define('LOCATION_SCHEMA_RENDERED', true);

    include_once __DIR__ . '/treatment-map.php';
    include_once __DIR__ . '/location-context.php';

    $activeTreatment = getActiveTreatmentFromRequest();
    $schemaSlug = $activeTreatment['slug'];
    $schemaCondition = $activeTreatment['name'];
    $uriParts = $activeTreatment['parts'];

    $rawArea = trim((string)($area ?? 'India'));
    $rawState = trim((string)($state ?? 'India'));
    $baseDomain = "https://drarunsaroha.com";
    $pageUrl = isset($currentPath) ? $currentPath : ($baseDomain . '/' . implode('/', $uriParts) . (empty($uriParts) ? '' : '/'));

    // Build BreadcrumbList strictly from actual folder hierarchy
    $breadcrumbs = [
        [
            "@type" => "ListItem",
            "position" => 1,
            "name" => "Home",
            "item" => $baseDomain . "/"
        ]
    ];

    $pos = 2;
    if ($schemaSlug !== 'neurosurgeon' && count($uriParts) >= 1) {
        $breadcrumbs[] = [
            "@type" => "ListItem",
            "position" => $pos++,
            "name" => $schemaCondition,
            "item" => $baseDomain . "/" . $uriParts[0] . "/"
        ];
    }

    if (count($uriParts) >= 3) {
        // Hub -> State -> Area
        $breadcrumbs[] = [
            "@type" => "ListItem",
            "position" => $pos++,
            "name" => $schemaCondition . " in " . $rawState,
            "item" => $baseDomain . "/" . $uriParts[0] . "/" . $uriParts[1] . "/"
        ];
        $breadcrumbs[] = [
            "@type" => "ListItem",
            "position" => $pos++,
            "name" => $rawArea,
            "item" => $pageUrl
        ];
    } elseif (count($uriParts) === 2) {
        $breadcrumbs[] = [
            "@type" => "ListItem",
            "position" => $pos++,
            "name" => $schemaCondition . " in " . $rawArea,
            "item" => $pageUrl
        ];
    }

    $schemaGraph = [
        "@context" => "https://schema.org",
        "@graph" => [
            [
                "@type" => "BreadcrumbList",
                "itemListElement" => $breadcrumbs
            ],
            [
                "@type" => "MedicalWebPage",
                "@id" => $pageUrl . "#webpage",
                "url" => $pageUrl,
                "name" => isset($pageTitle) ? $pageTitle : ($schemaCondition . " in " . $rawArea . " – Dr. Arun Saroha"),
                "description" => isset($pageDesc) ? $pageDesc : ("Online consultation for " . $rawArea . " patients or in-person care at Max Hospital Gurgaon and Dwarka with Dr. Arun Saroha."),
                "about" => [
                    "@type" => "MedicalCondition",
                    "name" => $schemaCondition
                ],
                "author" => [
                    "@id" => $baseDomain . "/#physician"
                ],
                "reviewedBy" => [
                    "@id" => $baseDomain . "/#physician"
                ]
            ],
            [
                "@type" => "FAQPage",
                "mainEntity" => [
                    [
                        "@type" => "Question",
                        "name" => "Can patients in " . $rawArea . " book an online appointment with Dr. Arun Saroha for " . $schemaCondition . "?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "Yes. Online appointment (video or tele-consultation) is available for patients in " . $rawArea . ". You can share MRI or CT scan reports on WhatsApp (+91 98187 78811) or email (query@drarunsaroha.com) for evaluation before travelling."
                        ]
                    ],
                    [
                        "@type" => "Question",
                        "name" => "Where can " . $rawArea . " patients visit Dr. Arun Saroha in person if needed?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "For in-person OPD consultations or surgery, patients from " . $rawArea . " can visit Dr. Arun Saroha at Max Hospital, Gurgaon (B Block, Sushant Lok 1, Gurugram - 122001) or Max Hospital, Dwarka (Plot No. 1, Sector 10, Dwarka, New Delhi - 110075)."
                        ]
                    ],
                    [
                        "@type" => "Question",
                        "name" => "Why consult Dr. Arun Saroha for " . $schemaCondition . " in " . $rawArea . "?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "Dr. Arun Saroha (M.Ch Neurosurgery, PGIMER Chandigarh) brings 25+ years of surgical experience and 8,000+ successful brain and spine surgeries as Principal Director & Unit Head at Max Hospital."
                        ]
                    ]
                ]
            ]
        ]
    ];
?>
<script type="application/ld+json">
<?php echo json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
</script>
<?php
}
?>
