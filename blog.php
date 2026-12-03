<?php 
  $pageTitle = "Patient Q&A & Neurosurgery Blog | Dr. Arun Saroha – Brain & Spine Insights";
  $pageDesc = "Read 30+ real questions patients ask Dr. Arun Saroha about brain tumors, slip disc, sciatica, cervical spine, MVD, recovery, online appointments, and Max Hospital visits.";
  include_once 'includes/header.php'; 
  include_once 'includes/blog-posts-data.php';

  $allBlogPosts = getAllBlogPosts();
  $categories = ['All Questions', 'Brain & Tumor', 'Spine & Back Pain', 'Neck & Cervical', 'Nerve & Headache', 'Consultation & Care'];
?>

  <!-- Blog Hero -->
  <section class="hero secondary-hero">
    <div class="container text-center">
      <h1 class="fade-in-up">Patient Q&amp;A &amp; <span class="text-gradient">Medical Blog</span></h1>
      <p class="hero-tagline fade-in-up">Questions Patients Ask Dr. Arun Saroha — Answered Clearly</p>
    </div>
  </section>

  <!-- Blog List -->
  <section class="blog-section py-8">
    <div class="container">
      <div class="section-title text-center">
        <span class="badge">Ask Dr. Arun Saroha</span>
        <h2>Browse <?php echo count($allBlogPosts); ?> Patient Guides &amp; Answers</h2>
        <p>Need personalized advice for your MRI or symptoms? Book an <strong>online appointment</strong> (+91 98187 78811) or visit <strong>Max Hospital, Gurgaon</strong> or <strong>Max Hospital, Dwarka</strong>.</p>
        <div class="guides-hub-actions mt-4">
          <a href="second-opinion.php" class="btn btn-primary btn-sm">Second Opinion &amp; MRI Review Desk &rarr;</a>
          <a href="hindi-patient-guides.php" class="btn btn-outline btn-sm">हिंदी में सवाल-जवाब (Hindi Patient Guide)</a>
        </div>
      </div>

      <div class="blog-search-wrap mt-4">
        <input type="search" id="blogSearchInput" class="blog-search-input" placeholder="Search a topic or patient question (e.g. slip disc, tumor, online, Gurgaon)..." aria-label="Search blog articles">
      </div>

      <div class="blog-filter-bar" role="tablist" aria-label="Blog category filter">
        <?php foreach ($categories as $idx => $cat): ?>
          <button type="button" class="blog-filter-btn<?php echo $idx === 0 ? ' active' : ''; ?>" data-category="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
          </button>
        <?php endforeach; ?>
      </div>

      <p id="blogResultsCount" class="text-center text-muted mb-5">Showing all <?php echo count($allBlogPosts); ?> articles</p>

      <div class="blog-grid" id="blogPostsGrid">
        <?php foreach ($allBlogPosts as $post): ?>
          <article class="blog-card" data-category="<?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?>" data-search="<?php echo htmlspecialchars(strtolower($post['title'] . ' ' . $post['category'] . ' ' . $post['excerpt']), ENT_QUOTES, 'UTF-8'); ?>">
            <div class="blog-card-media">
              <img src="<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
            </div>
            <div class="blog-card-body">
              <div class="blog-card-meta">
                <span class="badge" style="margin-bottom: 0;"><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span><?php echo htmlspecialchars($post['readTime'], ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
              <h3><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
              <p><?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
              <a href="blog/<?php echo htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8'); ?>.php" class="btn btn-secondary btn-sm">Read Full Answer</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    var filterBtns = document.querySelectorAll('.blog-filter-btn');
    var searchInput = document.getElementById('blogSearchInput');
    var cards = document.querySelectorAll('#blogPostsGrid .blog-card');
    var countEl = document.getElementById('blogResultsCount');
    var activeCategory = 'All Questions';

    function applyBlogFilter() {
      var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
      var visible = 0;
      cards.forEach(function (card) {
        var cat = card.getAttribute('data-category');
        var text = card.getAttribute('data-search') || '';
        var catMatch = (activeCategory === 'All Questions' || cat === activeCategory);
        var textMatch = (!query || text.indexOf(query) !== -1);
        var show = catMatch && textMatch;
        card.style.display = show ? 'flex' : 'none';
        if (show) visible++;
      });
      if (countEl) {
        countEl.textContent = 'Showing ' + visible + ' of ' + cards.length + ' articles';
      }
    }

    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        activeCategory = btn.getAttribute('data-category');
        applyBlogFilter();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyBlogFilter);
    }
  });
  </script>

  <!-- FAQ Section -->
  <section class="faq-section py-8">
    <div class="container">
      <div class="section-title text-center">
        <span class="badge">FAQs</span>
        <h2>Frequently Asked Questions – Medical Insights</h2>
      </div>
      <div class="faq-grid mt-4">
        <div class="faq-item">
          <h3>Are the blog articles written by Dr. Saroha himself?</h3>
          <p>Yes. All medical blog content on this website is written or reviewed by Dr. Arun Saroha, drawing from his 25+ years of clinical neurosurgical experience to provide accurate, patient-focused insights.</p>
        </div>
        <div class="faq-item">
          <h3>Can I use the blog information to diagnose my condition?</h3>
          <p>No. The blog is intended for educational purposes only. It does not replace a professional medical consultation. If you suspect a neurological or spinal condition, please book an appointment with Dr. Saroha.</p>
        </div>
        <div class="faq-item">
          <h3>How often are new articles published?</h3>
          <p>New articles are published regularly, covering topics such as brain tumors, spine surgery, minimally invasive techniques, and patient recovery. Subscribe to our updates for the latest insights.</p>
        </div>
        <div class="faq-item">
          <h3>Can I share a blog article with my family?</h3>
          <p>Absolutely. Sharing credible medical information is encouraged. Our articles are designed to help patients and caregivers understand conditions and treatment options better.</p>
        </div>
        <div class="faq-item">
          <h3>Are the articles peer-reviewed?</h3>
          <p>Yes. All content is reviewed by Dr. Saroha and aligned with current medical literature, ensuring accuracy and adherence to established neurosurgical and neurological care standards.</p>
        </div>
        <div class="faq-item">
          <h3>Can I request a topic to be covered in a blog article?</h3>
          <p>Yes. We welcome topic suggestions from patients. You can submit your request through the contact form, and our team will consider it for an upcoming article.</p>
        </div>
        <div class="faq-item">
          <h3>Is the information on this blog updated over time?</h3>
          <p>Medical knowledge evolves. Dr. Saroha's team periodically reviews and updates articles to reflect the latest advances in neurosurgery, brain tumor treatment, and spine care.</p>
        </div>
        <div class="faq-item">
          <h3>Does Dr. Saroha offer online consultations for blog readers?</h3>
          <p>Yes. If a blog article raises concerns about your health, you can book an <strong>online appointment (video / tele-consultation)</strong> via our contact form or by calling +91 98187 78811, or visit Max Hospital, Gurgaon or Max Hospital, Dwarka in person.</p>
        </div>
      </div>
    </div>
  </section>

<?php include_once 'includes/footer.php'; ?>
