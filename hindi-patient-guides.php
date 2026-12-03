<?php
$pageTitle = "हिंदी रोगी मार्गदर्शिका (Hindi Q&A): स्लिप डिस्क, ब्रेन ट्यूमर व ऑनलाइन सलाह | Dr. Arun Saroha";
$pageDesc = "स्लिप डिस्क (Slip Disc), साइटिका, सर्वाइकल पेन और ब्रेन ट्यूमर के इलाज व ऑनलाइन अपॉइंटमेंट पर डॉ. अरुण सरोहा (Max Hospital Gurgaon & Dwarka) द्वारा सरल हिंदी में सवाल-जवाब।";
$pageKeywords = "slip disc ka ilaj hindi, brain tumor symptoms in hindi, best neurosurgeon hindi guide, Dr. Arun Saroha online appointment hindi";
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/whatsapp-helper.php';

$hindiFaqs = [
    [
        'q' => 'क्या स्लिप डिस्क (Slip Disc) और साइटिका का इलाज बिना ऑपरेशन संभव है?',
        'a' => 'हाँ। लगभग 85% से 90% कमर और गर्दन दर्द के मरीज बिना सर्जरी के फिजियोथेरेपी, दवाइयों और सही पोश्चर से ठीक हो जाते हैं। ऑपरेशन की सलाह केवल तब दी जाती है जब नस पर दबाव से पैर/हाथ में कमजोरी, सुन्नपन या 6–12 हफ्तों के इलाज के बाद भी गंभीर दर्द बना रहे।'
    ],
    [
        'q' => 'अगर ऑपरेशन जरूरी हो, तो क्या बड़ा चीरा लगाना पड़ता है?',
        'a' => 'आधुनिक Minimally Invasive Spine Surgery (MISS / एंडोस्कोपिक की-होल सर्जरी) में लगभग 8–15 मिमी के छोटे चीरे से नस का दबाव हटाया जाता है। इसमें रक्तस्राव कम होता है, मांसपेशियों को नुकसान नहीं होता और कई मरीज 24–48 घंटों में चलने लगते हैं।'
    ],
    [
        'q' => 'क्या हर ब्रेन ट्यूमर (Brain Tumor) कैंसर होता है?',
        'a' => 'नहीं। कई ब्रेन ट्यूमर benign (नॉन-कैंसरस) होते हैं जैसे मेनिन्जियोमा या पिट्यूटरी एडेनोमा। Neuronavigation और माइक्रोसर्जरी की मदद से ऐसे कई ट्यूमर पूरी तरह निकाले जा सकते हैं।'
    ],
    [
        'q' => 'घर बैठे डॉ. अरुण सरोहा से ऑनलाइन अपॉइंटमेंट और MRI रिपोर्ट कैसे दिखाएं?',
        'a' => 'भारत या विदेश के किसी भी शहर से मरीज घर बैठे Online Video Consultation बुक कर सकते हैं। अपनी MRI / CT रिपोर्ट WhatsApp (+91 98187 78811) पर भेजें या नीचे फॉर्म भरें। इन-पर्सन जांच के लिए आप Max Hospital Gurgaon या Max Hospital Dwarka (New Delhi) आ सकते हैं।'
    ],
    [
        'q' => 'सर्वाइकल स्पॉन्डिलाइटिस (गर्दन दर्द और हाथ में झुनझुनी) में कब डॉक्टर को दिखाएं?',
        'a' => 'यदि गर्दन का दर्द कंधे व उंगलियों तक जा रहा है, हाथ की पकड़ कमजोर लग रही है या चलने में संतुलन बिगड़ रहा है, तो तुरंत सर्वाइकल MRI और न्यूरोसर्जन से परामर्श लें।'
    ],
    [
        'q' => 'क्या दूसरे डॉक्टर द्वारा बताई गई सर्जरी पर सेकंड ओपिनियन (Second Opinion) ले सकते हैं?',
        'a' => 'बिल्कुल। कई मरीज बड़ी स्पाइन फ्यूजन सर्जरी से पहले ऑनलाइन MRI रिव्यू कराते हैं ताकि पता चल सके कि बिना ऑपरेशन इलाज या छोटी की-होल (MISS) सर्जरी संभव है या नहीं।'
    ]
];

$hindiSchema = [
    "@context" => "https://schema.org",
    "@graph" => [
        [
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                ["@type" => "ListItem", "position" => 1, "name" => "Home", "item" => "https://drarunsaroha.com/"],
                ["@type" => "ListItem", "position" => 2, "name" => "Hindi Patient Guides", "item" => "https://drarunsaroha.com/hindi-patient-guides"]
            ]
        ],
        [
            "@type" => "MedicalWebPage",
            "inLanguage" => "hi",
            "url" => "https://drarunsaroha.com/hindi-patient-guides",
            "name" => $pageTitle,
            "description" => $pageDesc,
            "author" => ["@id" => "https://drarunsaroha.com/#physician"]
        ],
        [
            "@type" => "FAQPage",
            "mainEntity" => array_map(function ($item) {
                return [
                    "@type" => "Question",
                    "name" => $item['q'],
                    "acceptedAnswer" => ["@type" => "Answer", "text" => $item['a']]
                ];
            }, $hindiFaqs)
        ]
    ]
];
?>
<script type="application/ld+json">
<?php echo json_encode($hindiSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
</script>

<section class="hero secondary-hero">
  <div class="container text-center">
    <h1 class="fade-in-up">हिंदी रोगी मार्गदर्शिका <span class="text-gradient">(Hindi Patient Q&amp;A)</span></h1>
    <p class="hero-tagline fade-in-up">स्लिप डिस्क, सर्वाइकल, साइटिका व ब्रेन ट्यूमर पर डॉ. अरुण सरोहा से सरल हिंदी में जानकारी</p>
    <div class="hero-buttons fade-in-up delay-1" style="justify-content: center;">
      <a href="#contact" class="btn btn-primary btn-large">ऑनलाइन / अस्पताल अपॉइंटमेंट बुक करें</a>
      <a href="<?php echo getWhatsAppConsultUrl('Hindi Patient Inquiry / MRI Report Review'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-large">WhatsApp पर MRI रिपोर्ट भेजें</a>
    </div>
  </div>
</section>

<section class="py-8">
  <div class="container">
    <div class="section-title text-center">
      <span class="badge">Hindi &amp; Hinglish Guide</span>
      <h2>मरीजों और परिवारों द्वारा सबसे ज्यादा पूछे जाने वाले सवाल</h2>
      <p>सही जानकारी डर को कम करती है। नीचे प्रमुख ब्रेन व स्पाइन समस्याओं और ऑनलाइन कंसल्टेशन की पूरी प्रक्रिया पढ़ें।</p>
    </div>

    <div class="faq-grid mt-4">
      <?php foreach ($hindiFaqs as $item): ?>
        <div class="faq-item">
          <h3><?php echo htmlspecialchars($item['q'], ENT_QUOTES, 'UTF-8'); ?></h3>
          <p><?php echo htmlspecialchars($item['a'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="blog-cta-box mt-5">
      <h3>घर बैठे ऑनलाइन कंसल्टेशन या हॉस्पिटल विजिट?</h3>
      <p>भारत के किसी भी शहर से मरीज पहले <strong>Online Video Appointment (+91 98187 78811)</strong> द्वारा अपनी MRI/CT रिपोर्ट दिखा सकते हैं, या इन-पर्सन जांच के लिए <strong>Max Hospital, Gurgaon</strong> एवं <strong>Max Hospital, Dwarka (New Delhi)</strong> आ सकते हैं।</p>
      <div class="blog-cta-actions">
        <a href="<?php echo getWhatsAppConsultUrl('Hindi Guide Consultation & MRI Review'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">WhatsApp MRI Desk</a>
        <a href="second-opinion.php" class="btn btn-white">Second Opinion Form</a>
        <a href="blog.php" class="btn btn-outline" style="color:#fff; border-color:rgba(255,255,255,0.45);">33 English Patient Guides</a>
      </div>
    </div>
  </div>
</section>

<section id="contact" class="contact-section">
  <div class="container">
    <div class="section-title text-center">
      <span class="badge">अपॉइंटमेंट फॉर्म</span>
      <h2>डॉ. अरुण सरोहा से परामर्श अनुरोध भेजें</h2>
      <p>फॉर्म भरने के बाद हमारी टीम आपसे संपर्क कर ऑनलाइन वीडियो स्लॉट या Max Hospital OPD की पुष्टि करेगी।</p>
    </div>
    <div class="contact-wrapper" style="grid-template-columns: 1fr;">
      <div class="contact-form-wrapper" style="max-width: 760px; margin: 0 auto; width: 100%;">
        <form class="contact-form" accept-charset="UTF-8" action="https://app.formester.com/forms/8b968eed-e587-4ac1-9b4a-0c508b75c1cc/submissions" method="POST">
          <div class="form-row">
            <div class="form-group">
              <label for="hi_name">मरीज का नाम (Full Name)</label>
              <input type="text" id="hi_name" name="name" required placeholder="पूरा नाम लिखें">
            </div>
            <div class="form-group">
              <label for="hi_phone">मोबाइल / WhatsApp नंबर</label>
              <input type="tel" id="hi_phone" name="phone" required placeholder="+91 XXXXX XXXXX">
            </div>
          </div>
          <?php
            $leadSource = 'Hindi Patient Guides Page';
            $consultSelectId = 'hindi_consultation_mode';
            include __DIR__ . '/includes/lead-form-fields.php';
          ?>
          <div class="form-group">
            <label for="hi_message">लक्षण या समस्या बताएं (Symptoms / MRI Details)</label>
            <textarea id="hi_message" name="message" rows="4" placeholder="कमर दर्द, गर्दन दर्द, सुन्नपन या ब्रेन ट्यूमर MRI के बारे में लिखें..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-large">परामर्श अनुरोध सबमिट करें</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
