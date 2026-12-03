<?php
include_once __DIR__ . '/location-context.php';
$locCtx = getLocationConsultContext($area ?? 'India', $state ?? 'India');
$safeArea = $locCtx['safeArea'];
?>
<p class="contact-availability-note">
  <?php if ($locCtx['isNcr']): ?>
    <strong><?php echo $safeArea; ?> Patients:</strong> Online appointment (video / tele-consultation) is available from <?php echo $safeArea; ?>, or visit <strong>Max Hospital, Gurgaon (Gurugram)</strong> or <strong>Max Hospital, Dwarka (New Delhi)</strong> in person.
  <?php else: ?>
    <strong><?php echo $safeArea; ?> Patients:</strong> Online appointment (video / tele-consultation) is available from <?php echo $safeArea; ?>. Otherwise, please visit <strong>Max Hospital, Gurgaon (Gurugram)</strong> or <strong>Max Hospital, Dwarka (New Delhi)</strong> in person.
  <?php endif; ?>
</p>
