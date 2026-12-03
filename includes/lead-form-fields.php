<?php
/**
 * Shared Consultation Mode & Lead Source Form Fields
 * Ensures consistent high-intent lead capture across root landing pages.
 */

$formLeadSource = isset($leadSource) ? htmlspecialchars($leadSource, ENT_QUOTES, 'UTF-8') : 'Website Consultation Form';
$formSelectId = isset($consultSelectId) ? htmlspecialchars($consultSelectId, ENT_QUOTES, 'UTF-8') : 'consultation_mode';
$isIntl = !empty($isInternationalForm);
$formPageUrl = isset($currentPath) ? htmlspecialchars($currentPath, ENT_QUOTES, 'UTF-8') : 'https://drarunsaroha.com/';
?>
<input type="hidden" name="lead_source" value="<?php echo $formLeadSource; ?>">
<input type="hidden" name="page_url" value="<?php echo $formPageUrl; ?>">
<div class="form-group">
  <label for="<?php echo $formSelectId; ?>">Preferred Consultation Mode</label>
  <select id="<?php echo $formSelectId; ?>" name="consultation_mode" required>
    <?php if ($isIntl): ?>
      <option value="Online Video / Remote MRI Review (International Desk)" selected>Online Video / Remote MRI Review (International Desk)</option>
      <option value="Max Hospital, Gurgaon (Haryana)">In-Person Visit — Max Hospital, Gurgaon (Haryana)</option>
      <option value="Max Hospital, Dwarka (New Delhi)">In-Person Visit — Max Hospital, Dwarka (New Delhi)</option>
    <?php else: ?>
      <option value="Online Appointment (Video / Tele-Consultation)">Online Appointment (Video / Tele-Consultation)</option>
      <option value="Max Hospital, Gurgaon (Haryana)">In-Person Visit — Max Hospital, Gurgaon (Haryana)</option>
      <option value="Max Hospital, Dwarka (New Delhi)">In-Person Visit — Max Hospital, Dwarka (New Delhi)</option>
    <?php endif; ?>
  </select>
</div>
