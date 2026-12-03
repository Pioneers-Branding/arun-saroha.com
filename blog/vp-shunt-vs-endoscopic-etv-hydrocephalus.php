<?php
$postSlug = 'vp-shunt-vs-endoscopic-etv-hydrocephalus';
$pageTitle = 'VP Shunt vs Endoscopic ETV for Hydrocephalus | Dr. Arun Saroha';
$pageDesc = 'Dr. Arun Saroha explains the difference between VP shunt surgery and Endoscopic Third Ventriculostomy (ETV) for children and adults with hydrocephalus.';
$postCategory = 'Brain & Tumor';
$postHeroTitle = 'Is VP Shunt or Endoscopic ETV Better for Pediatric and Adult Hydrocephalus?';
$postTagline = 'Choosing Between Shunt Hardware and Hardware-Free Endoscopic Drainage';
$postImage = 'assets/images/brain_hero.png';
$postImageAlt = 'Hydrocephalus Surgical Care - VP Shunt vs Endoscopic ETV';
$postReadTime = '5 min read';
$postDate = '2026-12-03';
$postQuestion = 'Doctor, my child (or adult family member) has hydrocephalus. Can it be treated endoscopically without putting a permanent shunt tube inside the body?';

$postIntro = [
    'Parents and families facing a hydrocephalus diagnosis naturally hope to avoid lifelong shunt tubing if possible. The good news is that in selected patients, <strong>Endoscopic Third Ventriculostomy (ETV)</strong> offers a completely hardware-free alternative.',
    'However, ETV works only for specific types of hydrocephalus—while a <strong>Ventriculoperitoneal (VP) Shunt</strong> remains the safest, most reliable lifelong solution for others.'
];

$postSections = [
    [
        'heading' => 'How Endoscopic Third Ventriculostomy (ETV) Works',
        'paragraphs' => [
            'During ETV, a tiny high-definition neuro-endoscope is guided into the brain\'s fluid spaces through a dime-sized opening. We create a microscopic natural bypass opening in the floor of the third ventricle so trapped cerebrospinal fluid flows directly into normal absorption pathways around the brain.',
            '<strong>Ideal for:</strong> Obstructive (non-communicating) hydrocephalus—such as aqueductal stenosis, tectal tumors, or posterior fossa blockages—where fluid absorption itself works normally once the blockage is bypassed.'
        ]
    ],
    [
        'heading' => 'When a VP Shunt Is the Better Choice',
        'paragraphs' => [
            'In <strong>communicating hydrocephalus</strong> (including post-meningitis, post-hemorrhage, and Normal Pressure Hydrocephalus in adults), the pathways are open, but the brain\'s natural drainage filters cannot absorb fluid fast enough. Creating an internal bypass (ETV) does not solve absorption failure.',
            'In those patients, a modern VP shunt gently diverts excess CSF through a thin, hidden silicone tube under the skin into the abdominal cavity, where the body absorbs it effortlessly.'
        ]
    ]
];

$postTakeaways = [
    'ETV avoids permanent shunt tubing and works best in obstructive hydrocephalus (like aqueductal stenosis).',
    'VP shunt surgery is the gold standard when CSF absorption itself is impaired (communicating hydrocephalus or NPH).',
    'High-resolution MRI CSF flow studies determine which procedure has the highest long-term success.'
];

$postFaqs = [
    [
        'q' => 'Can infants under 6 months undergo ETV?',
        'a' => 'In very young infants, ETV alone has a lower success rate, though combining ETV with Choroid Plexus Cauterization (CPC) or placing a pediatric VP shunt can be tailored depending on the MRI cause.'
    ],
    [
        'q' => 'Can a child with a VP shunt attend school and play sports normally?',
        'a' => 'Yes. Once healed, children with well-functioning shunts attend regular school, swim, and lead full active lives, avoiding only high-impact head trauma sports.'
    ],
    [
        'q' => 'What are signs of a shunt blockage that need prompt review?',
        'a' => 'Return of severe headaches, vomiting, unusual drowsiness, or irritability (in children) should be evaluated promptly.'
    ],
    [
        'q' => 'Can I discuss ETV vs VP shunt eligibility online with Dr. Saroha?',
        'a' => 'Yes. Share your MRI scans via online appointment (+91 98187 78811) or visit Max Hospital, Gurgaon or Max Hospital, Dwarka for a full consultation.'
    ]
];

include __DIR__ . '/../includes/blog-post-template.php';
