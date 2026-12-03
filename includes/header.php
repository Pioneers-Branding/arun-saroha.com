<?php
include_once __DIR__ . '/config.php';
$resolvedTitle = isset($pageTitle) ? $pageTitle : "Dr. Arun Saroha – Best Neurosurgeon & Spine Surgeon in India | Max Hospital Delhi & Gurugram";
$resolvedKeywords = isset($pageKeywords) ? $pageKeywords : 'top spine surgeon in gurgaon, spine surgeon gurgaon, best neurosurgeon in max hospital, best spine surgeon in max hospital, Best Neurosurgeon in Delhi, Best Spine Surgeon in Delhi, Top Neurosurgeon in Delhi, neurosurgeon in max gurgaon, best neurosurgeon in gurgaon, Neurosurgeon in gurgaon, Best Neuro Surgeon in Gurugram India, best spine surgeon in delhi, spine surgery New delhi, Best Spine Surgeon in New Delhi India, Top Spine Surgeon In Delhi, best spine surgeon in gurgaon, Best Spine Surgeon in Gurugram, Best Spine Doctor in gurgaon India';
$resolvedDesc = isset($pageDesc) ? $pageDesc : 'Looking for the best neurosurgeon in India? Consult Dr. Arun Saroha – 25+ years of experience, 8,000+ successful surgeries at Max Hospital Delhi & Gurugram. Book a consultation today.';
$resolvedCanonical = isset($canonicalUrl) ? $canonicalUrl : $currentPath;
$resolvedImage = isset($ogImage) ? $ogImage : 'https://drarunsaroha.com/assets/images/dr_portrait.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <title><?php echo htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="keywords" content="<?php echo htmlspecialchars($resolvedKeywords, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="description" content="<?php echo htmlspecialchars($resolvedDesc, ENT_QUOTES, 'UTF-8'); ?>" />

  <link rel="canonical" href="<?php echo htmlspecialchars($resolvedCanonical, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta name="robots" content="<?php echo isset($metaRobots) ? htmlspecialchars($metaRobots, ENT_QUOTES, 'UTF-8') : 'index, follow'; ?>" />

  <!-- Favicons -->
  <link rel="shortcut icon" href="<?php echo $root; ?>assets/images/favicon.png" type="image/x-icon" />
  <link rel="icon" type="image/svg+xml" href="<?php echo $root; ?>assets/images/favicon.svg">
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $root; ?>assets/images/favicon-16x16.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $root; ?>assets/images/favicon-32x32.png">
  <link rel="apple-touch-icon" href="<?php echo $root; ?>assets/images/apple-touch-icon.png">

  <!-- Open Graph -->
  <meta property="og:site_name" content="Dr. Arun Saroha" />
  <meta property="og:title" content="<?php echo htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta property="og:description" content="<?php echo htmlspecialchars($resolvedDesc, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta property="og:image" content="<?php echo htmlspecialchars($resolvedImage, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta property="og:url" content="<?php echo htmlspecialchars($resolvedCanonical, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta property="og:type" content="<?php echo isset($ogType) ? htmlspecialchars($ogType, ENT_QUOTES, 'UTF-8') : 'website'; ?>" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?php echo htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta name="twitter:description" content="<?php echo htmlspecialchars($resolvedDesc, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta name="twitter:image" content="<?php echo htmlspecialchars($resolvedImage, ENT_QUOTES, 'UTF-8'); ?>" />

  <link rel="stylesheet" href="<?php echo $root; ?>assets/css/style.css?v=<?php echo @filemtime(__DIR__ . '/../assets/css/style.css') ?: 1; ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Physician",
        "@id": "https://drarunsaroha.com/#physician",
        "name": "Dr. Arun Saroha",
        "jobTitle": "Principal Director & Unit Head - Neurosurgery & Spine Surgery",
        "description": "Dr. Arun Saroha is a leading neurosurgeon and spine surgeon in India with over 25 years of experience and 8,000+ successful brain and spine surgeries at Max Hospital Gurgaon and Dwarka.",
        "url": "https://drarunsaroha.com/",
        "image": "https://drarunsaroha.com/assets/images/dr_portrait.png",
        "telephone": "+919818778811",
        "email": "query@drarunsaroha.com",
        "alumniOf": [
          { "@type": "CollegeOrUniversity", "name": "RNT Medical College" },
          { "@type": "CollegeOrUniversity", "name": "PGIMER Chandigarh" }
        ],
        "worksFor": [
          { "@id": "https://drarunsaroha.com/#clinic-gurgaon" },
          { "@id": "https://drarunsaroha.com/#clinic-dwarka" }
        ],
        "availableService": {
          "@type": "Service",
          "name": "Online Video & Tele-Consultation for Brain and Spine Conditions",
          "availableChannel": {
            "@type": "ServiceChannel",
            "serviceUrl": "https://drarunsaroha.com/contact",
            "servicePhone": "+919818778811"
          }
        },
        "medicalSpecialty": ["Neurosurgery", "Spine Surgery", "Brain Tumor Surgery"],
        "knowsAbout": ["Brain Surgery", "Minimally Invasive Spine Surgery", "Deep Brain Stimulation", "Tumor Resection", "Cervical & Lumbar Disc Surgery"]
      },
      {
        "@type": "MedicalClinic",
        "@id": "https://drarunsaroha.com/#clinic-gurgaon",
        "name": "Dr. Arun Saroha – Max Hospital Gurgaon",
        "url": "https://drarunsaroha.com/",
        "telephone": "+919818778811",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "B Block, Sushant Lok 1, Near Huda City Centre",
          "addressLocality": "Gurugram",
          "addressRegion": "Haryana",
          "postalCode": "122001",
          "addressCountry": "IN"
        },
        "medicalSpecialty": ["Neurosurgery", "Spine Surgery"]
      },
      {
        "@type": "MedicalClinic",
        "@id": "https://drarunsaroha.com/#clinic-dwarka",
        "name": "Dr. Arun Saroha – Max Super Speciality Hospital Dwarka",
        "url": "https://drarunsaroha.com/",
        "telephone": "+919818778811",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Plot No. 1, Sector 10, Dwarka",
          "addressLocality": "New Delhi",
          "addressRegion": "Delhi",
          "postalCode": "110075",
          "addressCountry": "IN"
        },
        "medicalSpecialty": ["Neurosurgery", "Spine Surgery"]
      }
    ]
  }
  </script>
  
  <?php 
    $headerCodePath = __DIR__ . '/header-code.php';
    if (file_exists($headerCodePath)) {
        include $headerCodePath;
    }
  ?>
</head>
<body>

  <!-- Header -->
  <header class="glass-header">
    <div class="container header-container">
      <div class="logo">
        <a href="<?php echo $root; ?>index.php">
          <h2>Dr. Arun <span class="highlight">Saroha</span></h2>
        </a>
      </div>
      <nav class="nav-links">
        <a href="<?php echo $root; ?>about.php">About</a>
        <a href="<?php echo $root; ?>services.php">Services</a>
        <a href="<?php echo $root; ?>international-patients.php">International Patients</a>
        <a href="<?php echo $root; ?>blog.php">Blog</a>
        <a href="<?php echo $root; ?>index.php#contact">Contact</a>
      </nav>
      <div class="header-cta">
        <a href="tel:+919818778811" class="btn btn-outline">Emergency: +91 98187 78811</a>
        <a href="<?php echo $root; ?>index.php#contact" class="btn btn-primary">Book Consult</a>
      </div>
      <button class="mobile-nav-toggle" aria-label="Toggle navigation">
        <span class="hamburger"></span>
      </button>
    </div>
  </header>

  <script>
    // Mobile Menu Toggle
    document.addEventListener('DOMContentLoaded', () => {
      const toggle = document.querySelector('.mobile-nav-toggle');
      const nav = document.querySelector('.nav-links');
      const header = document.querySelector('.glass-header');

      if (toggle && nav) {
        toggle.addEventListener('click', () => {
          nav.classList.toggle('nav-active');
          toggle.classList.toggle('toggle-active');
          document.body.classList.toggle('no-scroll');
        });
      }

      // Close menu on link click
      const navLinks = document.querySelectorAll('.nav-links a');
      navLinks.forEach(link => {
        link.addEventListener('click', () => {
          nav.classList.remove('nav-active');
          toggle.classList.remove('toggle-active');
          document.body.classList.remove('no-scroll');
        });
      });

      // Header Scroll Effect
      window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
          header.classList.add('header-scrolled');
        } else {
          header.classList.remove('header-scrolled');
        }
      });
    });
  </script>
