<?php
include_once __DIR__ . '/location-context.php';
$locCtx = getLocationConsultContext($area ?? 'India', $state ?? 'India');
$safeArea = $locCtx['safeArea'];
?>
<div class="hero-location-note fade-in-up delay-2">
  <span class="hero-location-pill">Online Appointment Available in <?php echo $safeArea; ?></span>
  <p>
    <?php if ($locCtx['isNcr']): ?>
      Consult Dr. Arun Saroha via <strong>Online Appointment (Video / Tele-Consultation)</strong> or visit in person at <strong>Max Hospital, Gurgaon (Gurugram)</strong> or <strong>Max Hospital, Dwarka (New Delhi)</strong>.
    <?php else: ?>
      <strong>Online appointment is available for <?php echo $safeArea; ?> patients</strong> — consult from home via video call, or visit in person at <strong>Max Hospital, Gurgaon (Gurugram)</strong> or <strong>Max Hospital, Dwarka (New Delhi)</strong>.
    <?php endif; ?>
  </p>
</div>
