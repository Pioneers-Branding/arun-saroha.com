<?php
/**
 * Specialized Neurosurgery & Spine Directories (20 Condition Hubs)
 * Ensures every specialty vertical receives direct internal crawl links.
 */

include_once __DIR__ . '/treatment-map.php';
$deptMap = getTreatmentMap();
$dirRoot = isset($root) ? $root : './';
?>
<div class="dept-directory-wrap mt-5">
  <div class="dept-directory-header">
    <div>
      <span class="badge">Complete Clinical Index</span>
      <h3>Explore All 20 Brain &amp; Spine Treatment Departments</h3>
      <p>Online video consultations available pan-India &amp; worldwide, with inpatient &amp; surgical centers at Max Hospital Gurgaon and Max Hospital Dwarka.</p>
    </div>
    <a href="<?php echo $dirRoot; ?>blog.php" class="btn btn-outline">Read 33 Patient Q&amp;A Guides</a>
  </div>
  <div class="dept-pill-grid">
    <?php foreach ($deptMap as $slug => $label):
      if ($slug === 'neurosurgeon') {
        continue;
      }
      ?>
      <a href="<?php echo $dirRoot . htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>/" class="dept-pill">
        <span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span>
        <span aria-hidden="true">&rarr;</span>
      </a>
    <?php endforeach; ?>
  </div>
</div>
