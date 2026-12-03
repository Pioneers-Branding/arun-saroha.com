<?php
include_once __DIR__ . '/location-context.php';
$locCtx = getLocationConsultContext($area ?? 'India', $state ?? 'India');
?>
<input type="hidden" name="patient_location" value="<?php echo $locCtx['safeLocationLabel']; ?>">
<div class="form-group">
  <label for="consultation_mode">Consultation Preference (<?php echo $locCtx['safeArea']; ?>)</label>
  <select id="consultation_mode" name="consultation_mode" required>
    <option value="Online Appointment (Video / Tele-Consultation)">Online Appointment from <?php echo $locCtx['safeArea']; ?> (Video / Tele-Consultation)</option>
    <option value="In-Person Visit - Max Hospital, Gurgaon (Gurugram)">In-Person Visit — Max Hospital, Gurgaon (Gurugram)</option>
    <option value="In-Person Visit - Max Hospital, Dwarka (New Delhi)">In-Person Visit — Max Hospital, Dwarka (New Delhi)</option>
  </select>
</div>
