<?php
/**
 * Homepage Featured Patient Q&A Guides Block
 * Uses exact .blog-card-media / .blog-card-meta classes from assets/css/style.css
 */

include_once __DIR__ . '/blog-posts-data.php';
$homeRoot = isset($root) ? $root : './';
$featuredPosts = array_slice(getAllBlogPosts(), 0, 6);
?>
<section id="patient-guides" class="home-guides-section py-8">
  <div class="container">
    <div class="section-title text-center">
      <span class="badge">Patient Education</span>
      <h2>Questions Patients Ask Dr. Arun Saroha</h2>
      <p>Clear, evidence-based answers on brain tumors, slip disc, cervical spine care, recovery timelines, and online MRI reviews.</p>
    </div>

    <div class="blog-grid mt-4">
      <?php foreach ($featuredPosts as $post): ?>
        <article class="blog-card">
          <div class="blog-card-media">
            <img src="<?php echo $homeRoot . htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
          </div>
          <div class="blog-card-body">
            <div class="blog-card-meta">
              <span class="badge" style="margin-bottom: 0;"><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></span>
              <span><?php echo htmlspecialchars($post['readTime'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <h3>
              <a href="<?php echo $homeRoot . 'blog/' . htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8') . '.php'; ?>" style="color: inherit;">
                <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
              </a>
            </h3>
            <p><?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
            <a href="<?php echo $homeRoot . 'blog/' . htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8') . '.php'; ?>" class="btn btn-secondary btn-sm">Read Full Answer &rarr;</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="guides-hub-actions mt-5">
      <a href="<?php echo $homeRoot; ?>blog.php" class="btn btn-primary btn-large">View All 33 Patient Q&amp;A Guides &rarr;</a>
      <a href="<?php echo $homeRoot; ?>second-opinion.php" class="btn btn-outline btn-large">Second Opinion &amp; MRI Review</a>
      <a href="<?php echo $homeRoot; ?>hindi-patient-guides.php" class="btn btn-outline btn-large">हिंदी में पढ़ें (Hindi Q&amp;A)</a>
    </div>
  </div>
</section>
