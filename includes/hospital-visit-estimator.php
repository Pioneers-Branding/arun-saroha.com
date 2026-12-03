<?php
/**
 * Interactive Hospital Stay, Recovery & Max Hospital Gurgaon / Dwarka Visit Planner
 * Surface realistic procedure expectations, OPD coordination desk info, and insurance guidance.
 */

if (!defined('VISIT_ESTIMATOR_RENDERED')) {
    define('VISIT_ESTIMATOR_RENDERED', true);
    include_once __DIR__ . '/whatsapp-helper.php';
    $estRoot = isset($root) ? $root : './';
?>
<section id="visit-planner" class="estimator-section bg-light py-8">
  <div class="container">
    <div class="section-title text-center">
      <span class="badge">Transparent Treatment Planning</span>
      <h2>Hospital Stay, Recovery &amp; Max Hospital Visit Planner</h2>
      <p>Plan your consultation mode, typical hospital recovery window, and cashless TPA documentation before travelling to Gurgaon or Dwarka.</p>
    </div>

    <div class="estimator-box mt-4" id="visitEstimatorWidget">
      <div class="estimator-tabs" role="tablist" aria-label="Select procedure pathway">
        <button type="button" class="est-tab active" data-plan="miss">Slip Disc / Endoscopic (MISS)</button>
        <button type="button" class="est-tab" data-plan="cervical">Cervical Disc / ACDF</button>
        <button type="button" class="est-tab" data-plan="brain">Brain Tumor Microsurgery</button>
        <button type="button" class="est-tab" data-plan="online">Online MRI Second Opinion</button>
      </div>

      <div class="estimator-panel">
        <div class="est-metric">
          <span class="est-label">Typical Approach</span>
          <strong id="estApproach">Keyhole 8–15mm Microdiscectomy / Endoscopic Decompression</strong>
        </div>
        <div class="est-metric">
          <span class="est-label">Typical Hospital Window*</span>
          <strong id="estStay">Daycare to 1–2 Days (Many MISS Patients Discharge Next Day)</strong>
        </div>
        <div class="est-metric">
          <span class="est-label">Suggested Travel / Follow-Up</span>
          <strong id="estFollowup">Pre-screen MRI online; visit Max Gurgaon or Dwarka only if intervention is planned</strong>
        </div>
        <div class="est-metric">
          <span class="est-label">Recommended Checklist</span>
          <strong id="estChecklist">Recent MRI films/CD + Symptom notes + Insurance / TPA card (if applicable)</strong>
        </div>
      </div>

      <div class="estimator-footer">
        <small>*Educational planning ranges from clinical practice guidelines; exact stay, cost estimate, and eligibility depend on your MRI findings and health status.</small>
        <div class="estimator-cta-group">
          <a href="<?php echo getWhatsAppConsultUrl('Hospital Stay & Insurance Estimate Request'); ?>" id="estWaBtn" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-sm">Ask Desk / Verify TPA on WhatsApp</a>
          <a href="<?php echo $estRoot; ?>contact.php#contact" id="estBookBtn" class="btn btn-primary btn-sm">Request Personalized Plan</a>
        </div>
      </div>
    </div>

    <div class="clinic-clarity-grid mt-5">
      <div class="clinic-clarity-card">
        <span class="consult-tag">Gurugram Center</span>
        <h3>Max Hospital, Gurgaon</h3>
        <p><strong>Address:</strong> B Block, Sushant Lok 1, Near Huda City Centre, Gurugram - 122001</p>
        <p><strong>OPD Slots:</strong> Confirm exact OPD schedule via Coordination Desk at <a href="tel:+919818778811">+91 98187 78811</a> prior to arrival.</p>
        <p><strong>Best For:</strong> Spine &amp; brain surgery consultations, MRI diagnostics, inpatient MISS &amp; cranial care.</p>
      </div>
      <div class="clinic-clarity-card">
        <span class="consult-tag">West Delhi &amp; IGI Airport Access</span>
        <h3>Max Super Speciality Hospital, Dwarka</h3>
        <p><strong>Address:</strong> Opp. Sector 10 Metro Station, Dwarka, New Delhi - 110075</p>
        <p><strong>OPD Slots:</strong> Pre-booked specialist OPD slots &amp; 24/7 emergency neuro trauma desk via <a href="tel:+919818778811">+91 98187 78811</a>.</p>
        <p><strong>Best For:</strong> Delhi / West NCR visits and quick access near IGI Airport for domestic &amp; international flyers.</p>
      </div>
      <div class="clinic-clarity-card featured-clarity">
        <span class="consult-tag consult-tag-online">Zero Travel First Step</span>
        <h3>Online MRI Review &amp; Cashless TPA Desk</h3>
        <p><strong>Pan-India &amp; Global:</strong> Share MRI/CT reports before booking flights or train travel.</p>
        <p><strong>Insurance &amp; Billing:</strong> Coordinate cashless health insurance / TPA pre-authorization, transparent itemized estimates, and visa letters for Max Hospital admissions.</p>
        <p><strong>Direct Coordination:</strong> <a href="tel:+919818778811">+91 98187 78811</a> | <a href="mailto:query@drarunsaroha.com">query@drarunsaroha.com</a></p>
      </div>
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var box = document.getElementById('visitEstimatorWidget');
  if (!box) return;

  var plans = {
    miss: {
      approach: 'Keyhole 8–15mm Microdiscectomy / Endoscopic Decompression',
      stay: 'Daycare to 1–2 Days (Many MISS Patients Discharge Next Day)',
      followup: 'Pre-screen MRI online; visit Max Gurgaon or Dwarka only if intervention is planned',
      checklist: 'Recent MRI films/CD + Symptom notes + Insurance / TPA card (if applicable)',
      waTopic: 'MISS / Slip Disc Hospital Stay & TPA Estimate'
    },
    cervical: {
      approach: 'Motion-Preserving Cervical Disc Replacement or Precision ACDF',
      stay: 'Typically 2–3 Days Inpatient Monitoring & Early Mobilization',
      followup: 'Outstation patients usually plan a 5–7 day total NCR window plus online video follow-up',
      checklist: 'Cervical MRI + Flexion/Extension X-rays + Medication & TPA details',
      waTopic: 'Cervical Spine / Disc Replacement Stay & Estimate'
    },
    brain: {
      approach: 'Neuronavigation-Guided Microsurgery / Awake Cortical Mapping (When Indicated)',
      stay: 'Individualized Neuro-ICU & Ward Monitoring (Typically 4–6+ Days Based on Lesion)',
      followup: 'Dedicated family counseling & remote post-discharge histopathology review',
      checklist: 'Contrast Brain MRI / CT + Neurologic history + Medical Visa / TPA documents',
      waTopic: 'Brain Tumor Surgery Plan & Max Hospital Coordination'
    },
    online: {
      approach: 'Direct Tele-Consultation & MRI Slice-by-Slice Second Opinion',
      stay: '0 Days Hospital Stay — Done Safely From Home Anywhere in India or Abroad',
      followup: 'Receive conservative plan, surgical necessity verdict, and cost breakdown before travelling',
      checklist: 'WhatsApp clear photos/PDF of MRI report & symptom summary to +91 98187 78811',
      waTopic: 'Online Video Appointment & MRI Report Review'
    }
  };

  var tabs = box.querySelectorAll('.est-tab');
  var elApproach = document.getElementById('estApproach');
  var elStay = document.getElementById('estStay');
  var elFollowup = document.getElementById('estFollowup');
  var elChecklist = document.getElementById('estChecklist');
  var waBtn = document.getElementById('estWaBtn');
  var bookBtn = document.getElementById('estBookBtn');

  if (bookBtn && document.getElementById('contact')) {
    bookBtn.setAttribute('href', '#contact');
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      tabs.forEach(function (t) { t.classList.remove('active'); });
      tab.classList.add('active');
      var key = tab.getAttribute('data-plan');
      var data = plans[key] || plans.miss;
      elApproach.textContent = data.approach;
      elStay.textContent = data.stay;
      elFollowup.textContent = data.followup;
      elChecklist.textContent = data.checklist;
      if (waBtn) {
        var msg = "Hello Dr. Arun Saroha's team, I would like details on: " + data.waTopic + ".";
        waBtn.setAttribute('href', 'https://wa.me/919818778811?text=' + encodeURIComponent(msg));
      }
    });
  });
});
</script>
<?php
}
?>
