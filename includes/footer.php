  <?php
    include_once __DIR__ . '/location-links.php';
    include_once __DIR__ . '/whatsapp-helper.php';
    $stickyTopic = isset($postHeroTitle) ? $postHeroTitle : (isset($activeName) && $activeName !== 'Neurosurgeon' ? $activeName : '');
    $stickyArea = isset($area) ? $area : '';
    $stickyWaUrl = getWhatsAppConsultUrl($stickyTopic, $stickyArea);
  ?>
<!-- Footer -->
  <footer>
    <div class="container footer-grid">
      <div class="footer-col">
        <h3>Dr. Arun Saroha</h3>
        <p>Leading Neurosurgeon and Spine Surgeon, dedicated to unparalleled precision and patient care.</p>
        <p>Email: <a href="mailto:query@drarunsaroha.com">query@drarunsaroha.com</a></p>
        <div style="margin-top: 10px;">
          <a href="<?php echo $root; ?>second-opinion.php">Second Opinion &amp; MRI Review</a>
          <a href="<?php echo $root; ?>hindi-patient-guides.php">Hindi Patient Q&amp;A (हिंदी गाइड)</a>
          <a href="<?php echo $root; ?>blog.php">Patient Q&amp;A Blog (33 Guides)</a>
        </div>
      </div>
      <div class="footer-col" style="flex: 2;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
          <div>
            <h3>Brain Care</h3>
            <a href="<?php echo $root; ?>brain-surgery/">Brain Surgery</a>
            <a href="<?php echo $root; ?>brain-tumor/">Brain Tumor</a>
            <a href="<?php echo $root; ?>brain-aneurysm/">Aneurysm Surgery</a>
            <a href="<?php echo $root; ?>headache/">Headache & Migraine</a>
            <a href="<?php echo $root; ?>hydrocephalus/">Hydrocephalus</a>
          </div>
          <div>
            <h3>Spine & Nerve</h3>
            <a href="<?php echo $root; ?>herniated-disc/">Herniated Disc</a>
            <a href="<?php echo $root; ?>cervical-spondylosis/">Cervical Spondylosis</a>
            <a href="<?php echo $root; ?>disc-replacement/">Disc Replacement</a>
            <a href="<?php echo $root; ?>scoliosis/">Scoliosis</a>
            <a href="<?php echo $root; ?>back-pain-treatment/">Back Pain</a>
          </div>
        </div>
      </div>
      <div class="footer-col">
        <h3>Main Locations</h3>
        <p><strong>Max Hospital Gurugram</strong><br>B Block, Sushant Lok 1, Near Huda City Centre, Gurugram - 122001</p>
        <p><strong>Max Hospital Delhi (Saket)</strong><br>West Block, Ground Floor, Room No. 7, New Delhi - 110017</p>
        <p><strong>Max Hospital Delhi (Dwarka)</strong><br>Opp. Sector 10 Metro Station, New Delhi - 110075</p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?php echo date("Y"); ?> Dr. Arun Saroha. All Rights Reserved.</p>
    </div>
  </footer>

  <!-- Persistent Quick-Consultation Conversion Bar -->
  <div id="stickyConsultBar" class="sticky-consult-bar" role="region" aria-label="Quick appointment booking">
    <div class="container sticky-consult-inner">
      <div class="sticky-consult-info">
        <strong>Dr. Arun Saroha</strong>
        <span>Online Video Consult &bull; Max Hospital Gurgaon &amp; Dwarka</span>
      </div>
      <div class="sticky-consult-actions">
        <a href="<?php echo htmlspecialchars($stickyWaUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp sticky-wa-btn">WhatsApp MRI</a>
        <a href="tel:+919818778811" class="btn btn-outline sticky-call-btn">Call +91 98187 78811</a>
        <a href="<?php echo $root; ?>contact.php" id="stickyBookLink" class="btn btn-primary sticky-book-btn">Book Online / Visit</a>
        <button type="button" id="stickyBarClose" class="sticky-bar-close" aria-label="Hide quick consultation bar">&times;</button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var bar = document.getElementById('stickyConsultBar');
      var closeBtn = document.getElementById('stickyBarClose');
      var bookLink = document.getElementById('stickyBookLink');
      var contactSection = document.getElementById('contact');

      if (bookLink && contactSection) {
        bookLink.setAttribute('href', '#contact');
      }

      try {
        if (bar && sessionStorage.getItem('hideStickyConsultBar') === '1') {
          bar.style.display = 'none';
        }
        if (closeBtn && bar) {
          closeBtn.addEventListener('click', function () {
            bar.style.display = 'none';
            sessionStorage.setItem('hideStickyConsultBar', '1');
          });
        }
      } catch (e) {}

      // Lead-gen dataLayer conversion events (activates immediately when GTM/GA4 is added)
      window.dataLayer = window.dataLayer || [];
      document.addEventListener('click', function (e) {
        var link = e.target.closest ? e.target.closest('a') : null;
        if (!link) return;
        var href = link.getAttribute('href') || '';
        if (href.indexOf('tel:') === 0) {
          window.dataLayer.push({ event: 'phone_call_click', href: href, page_path: window.location.pathname });
        } else if (href.indexOf('wa.me') !== -1) {
          window.dataLayer.push({ event: 'whatsapp_consult_click', href: href, page_path: window.location.pathname });
        }
      });

      document.querySelectorAll('form.contact-form').forEach(function (frm) {
        frm.addEventListener('submit', function () {
          var modeEl = frm.querySelector('[name="consultation_mode"]');
          var srcEl = frm.querySelector('[name="lead_source"]');
          window.dataLayer.push({
            event: 'consultation_form_submit',
            consultation_mode: modeEl ? modeEl.value : 'unknown',
            lead_source: srcEl ? srcEl.value : 'location_or_form',
            page_path: window.location.pathname
          });
        });
      });
    });
  </script>

</body>
</html>
