<?php
$pageTitle = "Consultation Request Received | Dr. Arun Saroha – Max Hospital Gurgaon & Dwarka";
$pageDesc = "Thank you for contacting Dr. Arun Saroha's neurosurgery & spine coordination desk. Share your MRI reports on WhatsApp for faster pre-consultation triage.";
$metaRobots = "noindex, follow";
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/whatsapp-helper.php';
?>

<section class="hero secondary-hero">
  <div class="container text-center">
    <h1 class="fade-in-up">Thank You — <span class="text-gradient">Request Received</span></h1>
    <p class="hero-tagline fade-in-up">Dr. Arun Saroha's Patient Coordination Team Will Connect With You Shortly</p>
  </div>
</section>

<section class="py-8">
  <div class="container" style="max-width: 820px;">
    <div class="clinic-clarity-card featured-clarity text-center" style="padding: 40px 32px;">
      <span class="consult-tag consult-tag-online">Speed Up Your Evaluation</span>
      <h2 style="margin: 12px 0;">Have Your MRI or CT Report Handy?</h2>
      <p style="max-width: 640px; margin: 0 auto 24px;">If you already have an MRI/CT scan PDF or film photos, sending them now via WhatsApp helps our clinical team prepare your <strong>Online Video Consultation</strong> or <strong>Max Hospital Gurgaon / Dwarka</strong> visit much faster.</p>
      <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
        <a href="<?php echo getWhatsAppConsultUrl('Submitted Form — Sharing MRI Report Now'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-large">Send MRI on WhatsApp (+91 98187 78811)</a>
        <a href="tel:+919818778811" class="btn btn-outline btn-large">Urgent Call: +91 98187 78811</a>
      </div>
    </div>

    <div class="clinic-clarity-grid mt-5" style="grid-template-columns: repeat(2, 1fr);">
      <div class="clinic-clarity-card">
        <h3>Max Hospital, Gurgaon</h3>
        <p>B Block, Sushant Lok 1, Near Huda City Centre, Gurugram - 122001</p>
      </div>
      <div class="clinic-clarity-card">
        <h3>Max Hospital, Dwarka</h3>
        <p>Opp. Sector 10 Metro Station, Dwarka, New Delhi - 110075</p>
      </div>
    </div>

    <div class="text-center mt-5">
      <a href="blog.php" class="btn btn-secondary">Read 33 Patient Q&amp;A Guides While You Wait</a>
      <a href="index.php" class="btn btn-outline">Return Home</a>
    </div>
  </div>
</section>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
