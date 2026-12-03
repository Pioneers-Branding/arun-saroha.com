<?php
$pageTitle = "Spine & Brain Surgery Second Opinion & Online MRI Review | Dr. Arun Saroha";
$pageDesc = "Advised spine or brain surgery elsewhere? Get an honest second opinion and slice-by-slice MRI review online from Dr. Arun Saroha, or visit Max Hospital Gurgaon & Dwarka.";
$pageKeywords = "spine surgery second opinion India, brain tumor second opinion Gurgaon, online MRI review neurosurgeon Delhi, Dr. Arun Saroha second opinion";
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/whatsapp-helper.php';

$secondOpFaqs = [
    [
        'q' => 'How does an online MRI second opinion with Dr. Arun Saroha work?',
        'a' => 'Share your MRI/CT report PDF or clear images of scan films plus a short symptom summary on WhatsApp (+91 98187 78811) or through the form below. Our coordination desk schedules an online video review before you decide on surgery or travel.'
    ],
    [
        'q' => 'Can a second opinion help me avoid open spine fusion or surgery?',
        'a' => 'Yes. Many back and neck cases can be treated safely with structured physiotherapy or ultra-minimally invasive (8–15mm) keyhole decompression rather than major open fusion, depending on your MRI findings and neurological exam.'
    ],
    [
        'q' => 'What documents should I share for a brain or spine second opinion?',
        'a' => 'Please keep your recent MRI/CT radiology report, scan images/DICOM CD, any previous surgical discharge notes, and current medication list ready.'
    ],
    [
        'q' => 'Where can I visit in person after my online second opinion?',
        'a' => 'If surgery or clinical physical examination is needed, Dr. Arun Saroha sees patients at Max Hospital, Gurgaon (B Block, Sushant Lok 1) and Max Super Speciality Hospital, Dwarka (New Delhi).'
    ]
];

$secondOpSchema = [
    "@context" => "https://schema.org",
    "@graph" => [
        [
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                ["@type" => "ListItem", "position" => 1, "name" => "Home", "item" => "https://drarunsaroha.com/"],
                ["@type" => "ListItem", "position" => 2, "name" => "Second Opinion & MRI Review", "item" => "https://drarunsaroha.com/second-opinion"]
            ]
        ],
        [
            "@type" => "MedicalWebPage",
            "url" => "https://drarunsaroha.com/second-opinion",
            "name" => $pageTitle,
            "description" => $pageDesc,
            "author" => ["@id" => "https://drarunsaroha.com/#physician"],
            "reviewedBy" => ["@id" => "https://drarunsaroha.com/#physician"]
        ],
        [
            "@type" => "FAQPage",
            "mainEntity" => array_map(function ($item) {
                return [
                    "@type" => "Question",
                    "name" => $item['q'],
                    "acceptedAnswer" => ["@type" => "Answer", "text" => $item['a']]
                ];
            }, $secondOpFaqs)
        ]
    ]
];
?>
<script type="application/ld+json">
<?php echo json_encode($secondOpSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
</script>

<section class="hero secondary-hero">
  <div class="container text-center">
    <h1 class="fade-in-up">Second Opinion &amp; <span class="text-gradient">Online MRI Review</span></h1>
    <p class="hero-tagline fade-in-up">Verify If You Truly Need Spine or Brain Surgery — Before Travelling or Undergoing an Operation</p>
    <div class="hero-buttons fade-in-up delay-1" style="justify-content: center;">
      <a href="#contact" class="btn btn-primary btn-large">Submit Second Opinion Request</a>
      <a href="<?php echo getWhatsAppConsultUrl('Second Opinion / MRI Report Evaluation'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-large">Send MRI on WhatsApp</a>
    </div>
  </div>
</section>

<section class="py-8">
  <div class="container">
    <div class="section-title text-center">
      <span class="badge">Why Patients Seek Dr. Saroha</span>
      <h2>Conservative Care First. Minimal Access Precision When Needed.</h2>
      <p>With 25+ years and 8,000+ successful surgeries, Dr. Arun Saroha evaluates your actual MRI slices alongside your symptoms — never treating a scan report alone.</p>
    </div>

    <div class="why-grid mt-4">
      <div class="why-card">
        <div class="why-number">01</div>
        <h3>Surgery vs Non-Surgical Clarity</h3>
        <p>Find out whether targeted physiotherapy, epidural management, or waiting safely is an option before choosing spine surgery.</p>
      </div>
      <div class="why-card">
        <div class="why-number">02</div>
        <h3>Open Fusion vs MISS / ADR Check</h3>
        <p>Check whether a recommended open fusion can instead be treated through 8–15mm keyhole MISS or motion-preserving disc replacement.</p>
      </div>
      <div class="why-card">
        <div class="why-number">03</div>
        <h3>No Travel Needed to Start</h3>
        <p>Complete your initial MRI evaluation online from anywhere in India or abroad; visit Max Hospital Gurgaon or Dwarka only if required.</p>
      </div>
    </div>
  </div>
</section>

<?php include_once __DIR__ . '/includes/symptom-checker.php'; ?>
<?php include_once __DIR__ . '/includes/hospital-visit-estimator.php'; ?>

<section id="contact" class="contact-section">
  <div class="container">
    <div class="section-title text-center">
      <span class="badge">Priority MRI Desk</span>
      <h2>Request Your Second Opinion Consultation</h2>
      <p>Submit your details below and share MRI scan images on WhatsApp (+91 98187 78811) for faster review.</p>
    </div>
    <div class="contact-wrapper">
      <div class="contact-info-box">
        <div class="clinic-clarity-card featured-clarity">
          <span class="consult-tag consult-tag-online">Direct Clinical Desk</span>
          <h3>3-Step Second Opinion Process</h3>
          <ul class="features-list" style="margin-top: 12px;">
            <li><strong>Step 1:</strong> Submit this form or tap <em>Send MRI on WhatsApp</em> with your report PDF / films.</li>
            <li><strong>Step 2:</strong> Schedule an Online Video Consultation (or OPD visit at Max Gurgaon / Dwarka).</li>
            <li><strong>Step 3:</strong> Receive a clear written &amp; verbal surgical vs non-surgical plan with stay/cost guidance.</li>
          </ul>
          <div style="margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="<?php echo getWhatsAppConsultUrl('Second Opinion MRI Submission'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">WhatsApp MRI Reports</a>
            <a href="tel:+919818778811" class="btn btn-outline">Call +91 98187 78811</a>
          </div>
        </div>
      </div>

      <div class="contact-form-wrapper">
        <form class="contact-form" accept-charset="UTF-8" action="https://app.formester.com/forms/8b968eed-e587-4ac1-9b4a-0c508b75c1cc/submissions" method="POST">
          <div class="form-row">
            <div class="form-group">
              <label for="so_name">Full Name</label>
              <input type="text" id="so_name" name="name" required placeholder="Patient full name">
            </div>
            <div class="form-group">
              <label for="so_phone">Phone / WhatsApp Number</label>
              <input type="tel" id="so_phone" name="phone" required placeholder="+91 XXXXX XXXXX">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="so_email">Email Address</label>
              <input type="email" id="so_email" name="email" placeholder="you@example.com">
            </div>
            <div class="form-group">
              <label for="so_condition">Condition / Report Type</label>
              <select id="so_condition" name="condition">
                <option value="second-opinion" selected>Second Opinion (Surgery Advised Elsewhere)</option>
                <option value="spine-surgery">Slip Disc / Sciatica / Spine MRI Review</option>
                <option value="brain-tumor">Brain Tumor / Lesion MRI Review</option>
                <option value="neurological">Cervical / Nerve / Headache Evaluation</option>
                <option value="other">Other Neurosurgical Query</option>
              </select>
            </div>
          </div>
          <?php
            $leadSource = 'Second Opinion MRI Review Page';
            $consultSelectId = 'second_op_consultation_mode';
            include __DIR__ . '/includes/lead-form-fields.php';
          ?>
          <div class="form-group">
            <label for="so_message">Previous Doctor's Advice &amp; Current Symptoms</label>
            <textarea id="so_message" name="message" rows="4" placeholder="E.g. Advised L4-L5 fusion / meningioma resection; numbness in right leg for 3 months..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-large">Request Second Opinion Review</button>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="faq-section py-8">
  <div class="container">
    <div class="section-title text-center">
      <span class="badge">Second Opinion FAQs</span>
      <h2>Frequently Asked Questions</h2>
    </div>
    <div class="faq-grid mt-4">
      <?php foreach ($secondOpFaqs as $item): ?>
        <div class="faq-item">
          <h3><?php echo htmlspecialchars($item['q'], ENT_QUOTES, 'UTF-8'); ?></h3>
          <p><?php echo htmlspecialchars($item['a'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
