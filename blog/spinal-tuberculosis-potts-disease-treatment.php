<?php
$postSlug = 'spinal-tuberculosis-potts-disease-treatment';
$pageTitle = 'Spinal Tuberculosis (Pott’s Disease): Medicines vs Surgery | Dr. Arun Saroha';
$pageDesc = 'Patient Q&A with Dr. Arun Saroha on Spinal Tuberculosis (Pott’s disease): how long ATT medicines take, GeneXpert biopsy testing, and when spine surgery is needed.';
$postCategory = 'Spine & Back Pain';
$postHeroTitle = 'Spinal Tuberculosis (Pott’s Disease): How Long Do Medicines Take & When Is Surgery Needed?';
$postTagline = 'Defeating Spine Infection While Protecting Spinal Cord Stability';
$postImage = 'assets/images/tuberculosis_hero.png';
$postImageAlt = 'Spinal Tuberculosis Treatment and Vertebral Stabilization';
$postReadTime = '5 min read';
$postDate = '2026-12-03';
$postQuestion = 'Doctor, my MRI shows Spinal TB (Pott’s disease). Can antibiotics cure it completely, or will I need spinal rods and screws?';

$postIntro = [
    '<strong>Spinal Tuberculosis (Pott\'s Disease)</strong> remains one of the most common infectious spine conditions we treat across India. Because it slowly softens vertebral bone and can form pus collections ("cold abscesses") right next to the spinal cord, accurate early treatment is vital.',
    'The encouraging news is that <strong>over 85–90% of early Spinal TB cases heal completely with disciplined Antitubercular Therapy (ATT) medicines alone</strong>—without needing surgery.'
];

$postSections = [
    [
        'heading' => 'Why Tissue Confirmation (Biopsy & GeneXpert) Matters',
        'paragraphs' => [
            'Before starting a 9–18 month course of TB medicines blindly, getting a simple CT-guided needle biopsy is crucial whenever safe. It confirms the diagnosis (ruling out look-alike infections or tumors) and runs a rapid <strong>GeneXpert test</strong> to verify the strain is not drug-resistant (MDR-TB).'
        ]
    ],
    [
        'heading' => 'When Surgery Becomes Essential in Spinal TB',
        'paragraphs' => [
            'We recommend surgical abscess drainage and titanium stabilization only when specific mechanical or neurological risks appear:'
        ],
        'bullets' => [
            '<strong>Leg Weakness or Numbness:</strong> Pus or bone debris is compressing the spinal cord or nerves.',
            '<strong>Spinal Instability or Collapse:</strong> Severe bone destruction threatens sudden collapse or an increasing hunchback ("gibbus") deformity.',
            '<strong>Large Painful Abscess / Non-Response to ATT:</strong> Symptoms continue progressing despite verified proper antibiotic intake.'
        ]
    ]
];

$postTakeaways = [
    '90% of uncomplicated early Spinal TB cases cure fully with properly monitored ATT medicines (typically 12–18 months).',
    'A quick CT-guided biopsy + GeneXpert test ensures you receive the right targeted antibiotics from day one.',
    'Timely decompression and stabilization protect walking power when bone collapse or nerve weakness occurs.'
];

$postFaqs = [
    [
        'q' => 'Is Spinal Tuberculosis contagious to family members at home?',
        'a' => 'A bone infection inside the spine itself does not spread through coughing. Only active lung tuberculosis (if present simultaneously) is airborne contagious.'
    ],
    [
        'q' => 'Can I walk while taking medicines for Spinal TB?',
        'a' => 'In mild stable cases, gentle indoor walking with a supportive spinal brace is permitted once cleared by your doctor; unstable spines need strict immobilization until stabilized.'
    ],
    [
        'q' => 'Why is Spinal TB treatment longer than lung TB?',
        'a' => 'Because antibiotics penetrate dense bone and disc tissue more slowly than soft lung tissue, spine TB courses commonly last 12–18 months with periodic blood and MRI checks.'
    ],
    [
        'q' => 'Can Dr. Saroha guide my Spinal TB follow-up online?',
        'a' => 'Yes. Share your MRI and biopsy reports via online video consultation (+91 98187 78811) from home, or visit Max Hospital, Gurgaon or Max Hospital, Dwarka.'
    ]
];

include __DIR__ . '/../includes/blog-post-template.php';
