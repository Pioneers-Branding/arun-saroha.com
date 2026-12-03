<?php
/**
 * Shared Blog Post Template for Patient Q&A Articles
 *
 * Expected variables before including:
 * - $postSlug (string)
 * - $pageTitle (string)
 * - $pageDesc (string)
 * - $postCategory (string)
 * - $postHeroTitle (string)
 * - $postTagline (string)
 * - $postImage (string, relative to root e.g. 'assets/images/blog/...')
 * - $postImageAlt (string)
 * - $postReadTime (string)
 * - $postDate (string, YYYY-MM-DD)
 * - $postQuestion (string)
 * - $postIntro (array of HTML paragraphs)
 * - $postSections (array of ['heading' => ..., 'paragraphs' => [...], 'bullets' => [...]])
 * - $postTakeaways (array of strings)
 * - $postFaqs (array of ['q' => ..., 'a' => ...])
 */

if (!isset($ogImage) && !empty($postImage)) {
    $ogImage = 'https://drarunsaroha.com/' . ltrim($postImage, '/');
}
if (!isset($ogType)) {
    $ogType = 'article';
}

include __DIR__ . '/header.php';
include_once __DIR__ . '/blog-posts-data.php';
include_once __DIR__ . '/whatsapp-helper.php';
$blogWaUrl = getWhatsAppConsultUrl($postHeroTitle ?? $pageTitle);

$safeCat = htmlspecialchars($postCategory ?? 'Patient Guide', ENT_QUOTES, 'UTF-8');
$safeTitle = htmlspecialchars($postHeroTitle ?? $pageTitle, ENT_QUOTES, 'UTF-8');
$safeTagline = htmlspecialchars($postTagline ?? 'Patient Question Answered by Dr. Arun Saroha', ENT_QUOTES, 'UTF-8');
$safeImg = htmlspecialchars(($root ?? '../') . ltrim($postImage ?? 'assets/images/brain_hero.png', '/'), ENT_QUOTES, 'UTF-8');
$safeAlt = htmlspecialchars($postImageAlt ?? $safeTitle, ENT_QUOTES, 'UTF-8');
$safeReadTime = htmlspecialchars($postReadTime ?? '5 min read', ENT_QUOTES, 'UTF-8');
$safeDate = htmlspecialchars($postDate ?? '2026-12-03', ENT_QUOTES, 'UTF-8');
$safeQuestion = htmlspecialchars($postQuestion ?? $safeTitle, ENT_QUOTES, 'UTF-8');

$relatedPosts = function_exists('getRelatedBlogPosts')
    ? getRelatedBlogPosts($postSlug ?? '', $postCategory ?? '', 3)
    : [];

$articleUrl = 'https://drarunsaroha.com/blog/' . ($postSlug ?? '');
$blogGraph = [
    "@context" => "https://schema.org",
    "@graph" => [
        [
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                ["@type" => "ListItem", "position" => 1, "name" => "Home", "item" => "https://drarunsaroha.com/"],
                ["@type" => "ListItem", "position" => 2, "name" => "Patient Guides", "item" => "https://drarunsaroha.com/blog"],
                ["@type" => "ListItem", "position" => 3, "name" => ($postHeroTitle ?? $pageTitle), "item" => $articleUrl],
            ]
        ],
        [
            "@type" => "BlogPosting",
            "mainEntityOfPage" => $articleUrl,
            "headline" => ($postHeroTitle ?? $pageTitle),
            "description" => ($pageDesc ?? ''),
            "image" => 'https://drarunsaroha.com/' . ltrim($postImage ?? '', '/'),
            "datePublished" => $safeDate,
            "dateModified" => $safeDate,
            "author" => ["@id" => "https://drarunsaroha.com/#physician"],
            "publisher" => [
                "@type" => "Organization",
                "name" => "Dr. Arun Saroha Neurosurgery",
                "logo" => [
                    "@type" => "ImageObject",
                    "url" => "https://drarunsaroha.com/assets/images/dr_portrait.png"
                ]
            ]
        ]
    ]
];

if (!empty($postFaqs)) {
    $faqEntities = [];
    foreach ($postFaqs as $faqItem) {
        if (!empty($faqItem['q']) && !empty($faqItem['a'])) {
            $faqEntities[] = [
                "@type" => "Question",
                "name" => $faqItem['q'],
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => $faqItem['a']
                ]
            ];
        }
    }
    if (!empty($faqEntities)) {
        $blogGraph["@graph"][] = [
            "@type" => "FAQPage",
            "mainEntity" => $faqEntities
        ];
    }
}
?>

<script type="application/ld+json">
<?php echo json_encode($blogGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
</script>

<section class="hero secondary-hero" style="background: linear-gradient(90deg, rgba(15, 23, 42, 0.94) 48%, rgba(15, 61, 129, 0.72) 100%), url('<?php echo $safeImg; ?>') no-repeat center center / cover;">
  <div class="container text-center">
    <div class="blog-breadcrumb">
      <a href="<?php echo $root; ?>index.php">Home</a>
      <span>/</span>
      <a href="<?php echo $root; ?>blog.php">Blog</a>
      <span>/</span>
      <span><?php echo $safeCat; ?></span>
    </div>
    <span class="badge badge-white">Patient Q&amp;A &bull; <?php echo $safeCat; ?> &bull; <?php echo $safeReadTime; ?></span>
    <h1 class="fade-in-up"><?php echo $safeTitle; ?></h1>
    <p class="hero-tagline fade-in-up"><?php echo $safeTagline; ?></p>
  </div>
</section>

<section class="blog-content-section py-8">
  <div class="container blog-article-container">
    <div class="mb-5">
      <img src="<?php echo $safeImg; ?>" alt="<?php echo $safeAlt; ?>" class="blog-featured-img-el">
    </div>

    <div class="blog-patient-question">
      <strong>Patient Question to Dr. Arun Saroha</strong>
      <p>"<?php echo $safeQuestion; ?>"</p>
    </div>

    <article class="rich-text-content">
      <?php if (!empty($postIntro) && is_array($postIntro)): ?>
        <?php foreach ($postIntro as $idx => $para): ?>
          <p<?php echo $idx === 0 ? ' class="lead" style="font-size: 1.2rem; color: var(--dark);"' : ''; ?>><?php echo $para; ?></p>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php if (!empty($postSections) && is_array($postSections)): ?>
        <?php foreach ($postSections as $sec): ?>
          <?php if (!empty($sec['heading'])): ?>
            <h2><?php echo htmlspecialchars($sec['heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
          <?php endif; ?>
          <?php if (!empty($sec['paragraphs']) && is_array($sec['paragraphs'])): ?>
            <?php foreach ($sec['paragraphs'] as $p): ?>
              <p><?php echo $p; ?></p>
            <?php endforeach; ?>
          <?php endif; ?>
          <?php if (!empty($sec['bullets']) && is_array($sec['bullets'])): ?>
            <ul>
              <?php foreach ($sec['bullets'] as $b): ?>
                <li><?php echo $b; ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php if (!empty($postTakeaways) && is_array($postTakeaways)): ?>
        <div class="blog-takeaways">
          <h3>Key Takeaways from Dr. Arun Saroha</h3>
          <ul>
            <?php foreach ($postTakeaways as $tk): ?>
              <li><?php echo $tk; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="blog-doctor-card">
        <img src="<?php echo $root; ?>assets/images/dr_portrait.png" alt="Dr. Arun Saroha - Neurosurgeon &amp; Spine Surgeon">
        <div>
          <h4>Answered by Dr. Arun Saroha</h4>
          <p>Principal Director &amp; Unit Head — Neurosciences &amp; Spine Surgery (Max Hospital, Gurgaon &amp; Max Hospital, Dwarka). MBBS, MS, M.Ch (PGIMER Chandigarh) with 25+ years of experience and 8,000+ brain and spine surgeries.</p>
        </div>
      </div>

      <div class="blog-cta-box">
        <h3>Have a Question About Your Reports or Symptoms?</h3>
        <p>You can book an <strong>online appointment (video / tele-consultation)</strong> with Dr. Arun Saroha from anywhere in India or abroad by sharing your MRI/CT scans via WhatsApp (<strong>+91 98187 78811</strong>), or visit in person at <strong>Max Hospital, Gurgaon (Gurugram)</strong> or <strong>Max Hospital, Dwarka (New Delhi)</strong>.</p>
        <div class="blog-cta-actions">
          <a href="<?php echo $root; ?>contact.php" class="btn btn-primary">Book Online / Hospital Visit</a>
          <a href="<?php echo htmlspecialchars($blogWaUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">Send MRI on WhatsApp</a>
          <a href="<?php echo $root; ?>second-opinion.php" class="btn btn-white">Second Opinion Desk</a>
          <a href="tel:+919818778811" class="btn btn-outline" style="color: #fff; border-color: rgba(255,255,255,0.45);">Call +91 98187 78811</a>
        </div>
      </div>
    </article>
  </div>
</section>

<?php if (!empty($postFaqs) && is_array($postFaqs)): ?>
<section class="faq-section py-8" style="background: var(--bg-light);">
  <div class="container blog-article-container">
    <div class="section-title text-center">
      <span class="badge">Patient FAQs</span>
      <h2>Common Follow-Up Questions</h2>
    </div>
    <div class="faq-grid mt-4">
      <?php foreach ($postFaqs as $faq): ?>
        <div class="faq-item" style="background: var(--white);">
          <h3><?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?></h3>
          <p><?php echo $faq['a']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($relatedPosts)): ?>
<section class="py-8" style="background: var(--white); border-top: 1px solid rgba(15, 61, 129, 0.08);">
  <div class="container">
    <div class="section-title text-center">
      <span class="badge">Keep Reading</span>
      <h2>More Questions Patients Ask Dr. Arun Saroha</h2>
    </div>
    <div class="blog-grid mt-4">
      <?php foreach ($relatedPosts as $rel): ?>
        <article class="blog-card">
          <div class="blog-card-media">
            <img src="<?php echo $root . htmlspecialchars($rel['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($rel['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
          </div>
          <div class="blog-card-body">
            <span class="badge mb-2"><?php echo htmlspecialchars($rel['category'], ENT_QUOTES, 'UTF-8'); ?></span>
            <h3><?php echo htmlspecialchars($rel['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?php echo htmlspecialchars($rel['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
            <a href="<?php echo $root . 'blog/' . htmlspecialchars($rel['slug'], ENT_QUOTES, 'UTF-8') . '.php'; ?>" class="btn btn-secondary btn-sm">Read Full Answer</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
