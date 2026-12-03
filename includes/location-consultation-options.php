<?php
include_once __DIR__ . '/location-context.php';
include_once __DIR__ . '/location-schema.php';
include_once __DIR__ . '/whatsapp-helper.php';
include_once __DIR__ . '/treatment-map.php';
$locCtx = getLocationConsultContext($area ?? 'India', $state ?? 'India');
$safeArea = $locCtx['safeArea'];
$locTreatment = getActiveTreatmentFromRequest();
$locWaUrl = getWhatsAppConsultUrl($locTreatment['name'], $locCtx['area']);
$locRoot = isset($root) ? $root : '../../../';
?>
<section id="consultation-options" class="consultation-options-section">
  <div class="container">
    <div class="section-title text-center">
      <span class="badge">Consultation Options for <?php echo $safeArea; ?></span>
      <h2>How Patients from <?php echo $safeArea; ?> Can Consult Dr. Arun Saroha</h2>
      <p class="consult-options-subtitle">
        <?php if ($locCtx['isNcr']): ?>
          Patients in <strong><?php echo $safeArea; ?></strong> can book an <strong>online appointment (video / tele-consultation)</strong> from home, or visit Dr. Arun Saroha in person at <strong>Max Hospital, Gurgaon (Gurugram)</strong> or <strong>Max Hospital, Dwarka (New Delhi)</strong>.
        <?php else: ?>
          <strong>Online appointment is available for <?php echo $safeArea; ?></strong> — you can consult Dr. Arun Saroha online from home without travelling. Otherwise, for an in-person consultation or surgery, please visit <strong>Max Hospital, Gurgaon (Gurugram)</strong> or <strong>Max Hospital, Dwarka (New Delhi)</strong>.
        <?php endif; ?>
      </p>
    </div>

    <div class="consult-options-grid">
      <!-- Option 1: Online Appointment -->
      <div class="consult-option-card featured">
        <div class="consult-option-top">
          <span class="consult-tag consult-tag-online">Available for <?php echo $safeArea; ?></span>
          <div class="consult-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
          </div>
        </div>
        <h3>Online Appointment (Video / Tele-Consultation)</h3>
        <p>Patients in <strong><?php echo $safeArea; ?></strong> can consult Dr. Arun Saroha online via video or phone call. Share your MRI/CT scan reports on WhatsApp (<a href="tel:+919818778811">+91 98187 78811</a>) or email for a complete evaluation and second opinion.</p>
        <div class="consult-card-btn-row">
          <a href="#contact" class="btn btn-primary consult-select-btn" data-consult-mode="Online Appointment (Video / Tele-Consultation)">Book Online Appointment</a>
          <a href="<?php echo htmlspecialchars($locWaUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">WhatsApp MRI Review</a>
          <a href="<?php echo $locRoot; ?>second-opinion.php" class="consult-second-op-link">Need a Second Opinion / Symptom Check? &rarr;</a>
        </div>
      </div>

      <!-- Option 2: Max Hospital Gurgaon -->
      <div class="consult-option-card">
        <div class="consult-option-top">
          <span class="consult-tag">In-Person Hospital Visit</span>
          <div class="consult-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
        </div>
        <h3>Max Hospital, Gurgaon (Gurugram)</h3>
        <p>Visit in person for comprehensive OPD evaluation, advanced neuro-diagnostics, and brain &amp; spine surgery.<br><small><strong>Address:</strong> B Block, Sushant Lok 1, Near Huda City Centre, Gurugram - 122001</small></p>
        <a href="#contact" class="btn btn-outline consult-select-btn" data-consult-mode="In-Person Visit - Max Hospital, Gurgaon (Gurugram)">Visit Max Hospital Gurgaon</a>
      </div>

      <!-- Option 3: Max Hospital Dwarka -->
      <div class="consult-option-card">
        <div class="consult-option-top">
          <span class="consult-tag">In-Person Hospital Visit</span>
          <div class="consult-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
        </div>
        <h3>Max Hospital, Dwarka (New Delhi)</h3>
        <p>Visit in person for specialist OPD consultations, minimally invasive spine procedures, and 24/7 neuro care.<br><small><strong>Address:</strong> Opp. Sector 10 Metro Station, Dwarka, New Delhi - 110075</small></p>
        <a href="#contact" class="btn btn-outline consult-select-btn" data-consult-mode="In-Person Visit - Max Hospital, Dwarka (New Delhi)">Visit Max Hospital Dwarka</a>
      </div>
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var buttons = document.querySelectorAll('.consult-select-btn');
  var select = document.getElementById('consultation_mode');
  if (!select || !buttons.length) return;
  buttons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var mode = btn.getAttribute('data-consult-mode');
      if (mode) {
        select.value = mode;
      }
    });
  });
});
</script>
