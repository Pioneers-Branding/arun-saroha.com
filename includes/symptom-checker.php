<?php
/**
 * Interactive 4-Step Spine & Brain Symptom Checker + Second-Opinion Pre-Fill Widget
 */

if (!defined('SYMPTOM_CHECKER_RENDERED')) {
    define('SYMPTOM_CHECKER_RENDERED', true);
    include_once __DIR__ . '/whatsapp-helper.php';
    $checkerContextArea = isset($area) && trim((string)$area) !== '' ? trim((string)$area) : 'India';
    $checkerRoot = isset($root) ? $root : './';
?>
<section id="symptom-checker" class="checker-section py-8">
  <div class="container">
    <div class="checker-shell" id="symptomCheckerWidget" data-area="<?php echo htmlspecialchars($checkerContextArea, ENT_QUOTES, 'UTF-8'); ?>">
      <div class="checker-header">
        <div>
          <span class="badge">20-Second Pre-Consult Check</span>
          <h2>Do I Need Spine or Brain Surgery? Quick Triage &amp; Second Opinion Guide</h2>
          <p>Select your symptoms below to understand typical care pathways and pre-fill your consultation request or WhatsApp MRI review for Dr. Arun Saroha's desk.</p>
        </div>
        <a href="<?php echo $checkerRoot; ?>second-opinion.php" class="btn btn-outline">Dedicated Second Opinion Desk &rarr;</a>
      </div>

      <div class="checker-grid">
        <div class="checker-controls">
          <div class="checker-step-group">
            <label for="chkPrimaryConcern">1. Primary Symptom / Concern</label>
            <select id="chkPrimaryConcern" class="checker-input">
              <option value="Lower Back / Sciatica Pain">Lower Back Pain or Sciatica (Leg Radiating Pain)</option>
              <option value="Neck / Cervical Arm Pain">Neck Pain / Stiffness or Arm Tingling (Cervical)</option>
              <option value="Brain Tumor / MRI Lesion">Brain Tumor / Anomaly Seen on MRI or CT</option>
              <option value="Headache / Facial Pain / Nerve Issue">Severe Headache, Trigeminal Neuralgia, or Nerve Weakness</option>
            </select>
          </div>

          <div class="checker-step-group">
            <label for="chkDuration">2. How Long Have Symptoms Lasted?</label>
            <select id="chkDuration" class="checker-input">
              <option value="Under 6 Weeks">Less than 6 Weeks</option>
              <option value="6 Weeks to 6 Months">6 Weeks to 6 Months (No Relief with Therapy)</option>
              <option value="Over 6 Months / Progressive">Over 6 Months or Worsening</option>
            </select>
          </div>

          <div class="checker-step-group">
            <label for="chkRedFlags">3. Any Nerve Warning Signs?</label>
            <select id="chkRedFlags" class="checker-input">
              <option value="Pain Only (No Numbness or Weakness)">Pain Only — No Limb Numbness or Weakness</option>
              <option value="Numbness / Tingling in Arm or Leg">Persistent Numbness or Pins-and-Needles</option>
              <option value="Limb Weakness / Balance / Grip Loss">Progressive Weakness, Foot Drop, or Balance Difficulty</option>
            </select>
          </div>

          <div class="checker-step-group">
            <label for="chkScanStatus">4. MRI / Previous Doctor Advice</label>
            <select id="chkScanStatus" class="checker-input">
              <option value="Have Recent MRI / CT Scan Ready">Have Recent MRI / CT Scan Ready</option>
              <option value="Surgery Advised Elsewhere — Seeking Second Opinion">Surgery Advised Elsewhere — Want Second Opinion</option>
              <option value="No MRI Scan Yet">No MRI Scan Done Yet</option>
            </select>
          </div>

          <button type="button" id="chkEvaluateBtn" class="btn btn-secondary btn-large checker-submit-btn">
            View Evaluation Guidance &rarr;
          </button>
        </div>

        <div class="checker-result-card" id="chkResultCard" aria-live="polite">
          <div class="checker-result-badge" id="chkResultBadge">Educational Pre-Consult Guidance</div>
          <h3 id="chkResultTitle">Start With an Online MRI Review or Conservative Evaluation</h3>
          <p id="chkResultSummary">Approximately 85%–90% of back and neck pain cases settle without surgery through structured physiotherapy and posture correction. Where nerve compression persists, Dr. Arun Saroha evaluates whether keyhole (8–15mm) MISS or conservative care fits best.</p>
          <ul class="checker-result-points" id="chkResultPoints">
            <li><strong>Recommended First Step:</strong> Online Video Appointment or OPD Visit at Max Gurgaon / Max Dwarka</li>
            <li><strong>What to Keep Ready:</strong> Any recent MRI / CT scan images or radiology PDF</li>
          </ul>
          <p class="checker-disclaimer"><em>Note: This tool provides general patient education, not a medical diagnosis. Seek urgent hospital emergency care (+91 98187 78811) for sudden bowel/bladder loss, paralysis, or acute stroke signs.</em></p>
          <div class="checker-result-actions">
            <button type="button" id="chkPrefillFormBtn" class="btn btn-primary">Pre-Fill Consultation Form ↓</button>
            <a href="<?php echo getWhatsAppConsultUrl('Symptom Triage / MRI Review', $checkerContextArea); ?>" id="chkWhatsappLink" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">Send Summary on WhatsApp</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var widget = document.getElementById('symptomCheckerWidget');
  if (!widget) return;

  var concernEl = document.getElementById('chkPrimaryConcern');
  var durationEl = document.getElementById('chkDuration');
  var flagsEl = document.getElementById('chkRedFlags');
  var scanEl = document.getElementById('chkScanStatus');
  var evalBtn = document.getElementById('chkEvaluateBtn');
  var prefillBtn = document.getElementById('chkPrefillFormBtn');
  var waLink = document.getElementById('chkWhatsappLink');

  var badgeEl = document.getElementById('chkResultBadge');
  var titleEl = document.getElementById('chkResultTitle');
  var summaryEl = document.getElementById('chkResultSummary');
  var pointsEl = document.getElementById('chkResultPoints');

  function computeGuidance() {
    var concern = concernEl.value;
    var duration = durationEl.value;
    var flags = flagsEl.value;
    var scan = scanEl.value;
    var area = widget.getAttribute('data-area') || 'India';

    var urgent = flags.indexOf('Weakness') !== -1 || concern.indexOf('Brain Tumor') !== -1;
    var secondOp = scan.indexOf('Second Opinion') !== -1;

    var badge = 'Conservative & MRI Review Pathway';
    var title = 'Likely Eligible for Non-Surgical or Online MRI Review First';
    var summary = 'When pain occurs without weakness, structured conservative care and targeted MRI evaluation come before any surgical decision. Share your scan online before travelling from ' + area + '.';
    var step = 'Book Online Video / MRI Review (or OPD at Max Gurgaon / Dwarka)';

    if (urgent) {
      badge = 'Priority Neurosurgical Assessment Recommended';
      title = 'Prompt Specialist Review Strongly Advised';
      summary = 'Neurological weakness, balance loss, or brain MRI lesions should be evaluated promptly by a senior neurosurgeon to protect nerve function using neuronavigation or minimally invasive techniques.';
      step = 'Priority Tele-Consult / Same-Day MRI WhatsApp Triage (+91 98187 78811)';
    } else if (secondOp || duration !== 'Under 6 Weeks') {
      badge = secondOp ? 'Second-Opinion & MISS Evaluation' : 'Persistent Symptom Review';
      title = 'Review Non-Surgical vs Minimally Invasive Keyhole Options';
      summary = 'Before agreeing to open spine surgery, have Dr. Arun Saroha review your actual MRI slices. Many selected cases qualify for continued conservative therapy or keyhole (8–15mm) MISS preservation.';
      step = 'Online Second-Opinion Video Review or Max Gurgaon / Dwarka OPD';
    }

    badgeEl.textContent = badge;
    titleEl.textContent = title;
    summaryEl.textContent = summary;
    pointsEl.innerHTML =
      '<li><strong>Next Step:</strong> ' + step + '</li>' +
      '<li><strong>Triage Profile:</strong> ' + concern + ' &bull; ' + duration + ' &bull; ' + scan + '</li>';

    var waMsg =
      "Hello Dr. Arun Saroha's team, I completed the symptom check (from " + area + "). " +
      "Concern: " + concern + " | Duration: " + duration + " | Nerve signs: " + flags + " | Scan: " + scan +
      ". Looking for Online Consultation / MRI review guidance.";
    waLink.setAttribute('href', 'https://wa.me/919818778811?text=' + encodeURIComponent(waMsg));

    return {
      concern: concern,
      duration: duration,
      flags: flags,
      scan: scan,
      summaryMsg: 'Symptom Check Summary — Concern: ' + concern + '; Duration: ' + duration + '; Symptoms: ' + flags + '; Scan Status: ' + scan + '.'
    };
  }

  evalBtn.addEventListener('click', function () {
    var result = computeGuidance();
    try {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        event: 'symptom_checker_complete',
        concern: result.concern,
        scan_status: result.scan
      });
    } catch (e) {}
  });

  [concernEl, durationEl, flagsEl, scanEl].forEach(function (el) {
    el.addEventListener('change', computeGuidance);
  });

  prefillBtn.addEventListener('click', function () {
    var result = computeGuidance();
    var contact = document.getElementById('contact');
    var targetForm = contact ? contact.querySelector('form') : document.querySelector('form.contact-form');

    if (!targetForm) {
      window.location.href = '<?php echo $checkerRoot; ?>contact.php#contact';
      return;
    }

    var msgField = targetForm.querySelector('textarea[name="message"]');
    if (msgField) {
      msgField.value = result.summaryMsg;
    }
    var condSelect = targetForm.querySelector('select[name="condition"]');
    if (condSelect) {
      if (result.scan.indexOf('Second Opinion') !== -1 && condSelect.querySelector('option[value="second-opinion"]')) {
        condSelect.value = 'second-opinion';
      } else if (result.concern.indexOf('Brain Tumor') !== -1 && condSelect.querySelector('option[value="brain-tumor"]')) {
        condSelect.value = 'brain-tumor';
      } else if ((result.concern.indexOf('Back') !== -1 || result.concern.indexOf('Neck') !== -1) && condSelect.querySelector('option[value="spine-surgery"]')) {
        condSelect.value = 'spine-surgery';
      }
    }

    if (contact) {
      contact.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    if (msgField) {
      msgField.focus();
    }
  });

  computeGuidance();
});
</script>
<?php
}
?>
