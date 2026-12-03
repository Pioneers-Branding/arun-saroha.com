<?php
include_once __DIR__ . '/location-context.php';
$locCtx = getLocationConsultContext($area ?? 'India', $state ?? 'India');
$safeArea = $locCtx['safeArea'];
?>
<div class="faq-item faq-location-consult">
  <h3>Can I book an online appointment from <?php echo $safeArea; ?>, or which hospital should I visit?</h3>
  <p>Yes, <strong>online appointment (video / tele-consultation) is available for patients in <?php echo $safeArea; ?></strong>. You can consult Dr. Arun Saroha online from home and share your MRI or CT scan reports via WhatsApp (+91 98187 78811) or email. Otherwise, for an in-person consultation or surgical care, you can visit <strong>Max Hospital, Gurgaon (Gurugram)</strong> or <strong>Max Hospital, Dwarka (New Delhi)</strong>.</p>
</div>
