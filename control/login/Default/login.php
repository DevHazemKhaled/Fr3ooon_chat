<?php /* gradient_login_hook_main */ $gl_path = __DIR__; while(!file_exists($gl_path.'/addons/gradient_login/gradient_login.php') && strlen($gl_path)>10){ $gl_path = dirname($gl_path); } if(file_exists($gl_path.'/addons/gradient_login/gradient_login.php')){ include_once($gl_path.'/addons/gradient_login/gradient_login.php'); } /* /gradient_login_hook_main */ ?>

<?php
/* ============================================================
   🏆 تحميل بيانات الأبطال من ملف hero.json
   ============================================================ */
$heroes = [];
$heroes_file = __DIR__ . '/hero.json';
if(file_exists($heroes_file)) {
    $heroes_data = json_decode(file_get_contents($heroes_file), true);
    if(is_array($heroes_data)) {
        $heroes = $heroes_data;
    }
}

/* ============================================================
   🌐 أسماء غرف الدردشة العربية - قسم SEO
   ============================================================ */
$arabic_chats = [
    // ===== الشاتات المصرية =====
    'شات مصر', 'شات قمر مصر', 'شات أحلى لمة', 'شات أحلى عالم', 'شات أجمل صدفة',
    'شات القاهرة', 'شات الإسكندرية', 'شات الجيزة', 'شات المنصورة', 'شات طنطا',
    'شات أسوان', 'شات الأقصر', 'شات بورسعيد', 'شات السويس', 'شات دمياط',
    'شات شبين الكوم', 'شات الزقازيق', 'شات بنها', 'شات دمنهور', 'شات كفر الشيخ',
    // ===== شاتات الخليج =====
    'شات الخليج', 'شات السعودية', 'شات الرياض', 'شات جدة', 'شات مكة',
    'شات المدينة المنورة', 'شات الدمام', 'شات الإمارات', 'شات دبي', 'شات أبوظبي',
    'شات الشارقة', 'شات الكويت', 'شات قطر', 'شات الدوحة', 'شات البحرين',
    'شات المنامة', 'شات عمان', 'شات مسقط', 'شات صلالة',
    // ===== شاتات الشام والعراق =====
    'شات العراق', 'شات بغداد', 'شات البصرة', 'شات الموصل', 'شات أربيل',
    'شات كربلاء', 'شات النجف', 'شات سوريا', 'شات دمشق', 'شات حلب',
    'شات حمص', 'شات اللاذقية', 'شات لبنان', 'شات بيروت', 'شات طرابلس',
    'شات صيدا', 'شات الأردن', 'شات عمان الأردن', 'شات إربد', 'شات الزرقاء',
    'شات فلسطين', 'شات غزة', 'شات رام الله', 'شات نابلس', 'شات الخليل',
    // ===== شاتات شمال أفريقيا =====
    'شات ليبيا', 'شات طرابلس الغرب', 'شات بنغازي', 'شات مصراتة', 'شات تونس',
    'شات تونس العاصمة', 'شات صفاقس', 'شات سوسة', 'شات الجزائر', 'شات الجزائر العاصمة',
    'شات وهران', 'شات قسنطينة', 'شات عنابة', 'شات المغرب', 'شات الدار البيضاء',
    'شات الرباط', 'شات مراكش', 'شات فاس', 'شات طنجة', 'شات أغادير',
    'شات السودان', 'شات الخرطوم', 'شات أم درمان', 'شات موريتانيا', 'شات نواكشوط',
    // ===== شاتات اليمن والصومال =====
    'شات اليمن', 'شات صنعاء', 'شات عدن', 'شات تعز', 'شات الحديدة',
    'شات الصومال', 'شات مقديشو', 'شات جيبوتي', 'شات جزر القمر',
    // ===== شاتات عامة =====
    'شات العرب', 'شات عربي', 'شات دردشة', 'شات تعارف', 'شات الحب',
    'شات رومانسي', 'شات بنات', 'شات شباب', 'شات صبايا', 'شات ولاد',
    'شات الليل', 'شات السهر', 'شات القمر', 'شات النجوم', 'شات الصحراء',
    'شات البحر', 'شات المحبة', 'شات الأصدقاء', 'شات الأصحاب', 'شات الأخوة',
    'شات الغلا', 'شات الود', 'شات الحنين', 'شات الذكريات', 'شات الشوق',
    'شات السلام', 'شات الأمان', 'شات السعادة', 'شات الفرح', 'شات الضحك',
    'شات المزاج', 'شات الدلع', 'شات الغزل', 'شات الهيام', 'شات الوله',
    // ===== شاتات الترفيه =====
    'شات الألعاب', 'شات الترفيه', 'شات الموسيقى', 'شات الأغاني', 'شات الفن',
    'شات السينما', 'شات الرياضة', 'شات كورة', 'شات الملاعب', 'شات الطبخ',
    'شات الأكل', 'شات الموضة', 'شات الأناقة', 'شات الجمال', 'شات العناية',
    // ===== شاتات المعرفة =====
    'شات الثقافة', 'شات الكتب', 'شات الشعر', 'شات الأدب', 'شات اللغة العربية',
    'شات التعليم', 'شات الطلاب', 'شات الجامعة', 'شات المدرسة', 'شات المعرفة',
    'شات التكنولوجيا', 'شات البرمجة', 'شات التصميم', 'شات التصوير', 'شات الأعمال',
    // ===== شاتات متنوعة =====
    'شات القلوب', 'شات الروح', 'شات الحياة', 'شات اليوم', 'شات الصباح',
    'شات المساء', 'شات الفجر', 'شات العشاء', 'شات الرياض', 'شات التحدي',
    'شات الأبطال', 'شات الملوك', 'شات الأمراء', 'شات السلاطين', 'شات القياصرة',
    'شات النخبة', 'شات VIP', 'شات المميزين', 'شات الفخامة', 'شات الرقي',
    'شات القمة', 'شات الهرم', 'شات الأهرامات', 'شات النيل', 'شات الفراعنة',
    'شات سيناء', 'شات الصعيد', 'شات الواحات', 'شات البحر الأحمر', 'شات المتوسط',
    // ===== شاتات عربية متخصصة =====
    'شات عربيات', 'شات خليجيات', 'شات مصريات', 'شات شاميات', 'شات عراقيات',
    'شات مغربيات', 'شات جزائريات', 'شات تونسيات', 'شات ليبيات', 'شات سودانيات',
    'شات يمنيات', 'شات فلسطينيات', 'شات اردنيات', 'شات لبنانيات', 'شات سوريات',
    'شات كويتيات', 'شات سعوديات', 'شات اماراتيات', 'شات قطريات', 'شات بحرينيات',
    'شات عمانيات', 'شات افارقة', 'شات العرب والاجانب', 'شات التبادل الثقافي', 'شات اللغات',
    // ===== شاتات إضافية =====
    'شات الدردشة العربية', 'شات دردشة عربية', 'شات صداقة', 'شات زواج', 'شات حلال',
    'شات شريف', 'شات محترم', 'شات نظيف', 'شات آمن', 'شات موثوق',
    'شات الفراعنة الأصلي', 'شات الفراعنة الرسمي', 'شات الفراعنة الذهبي', 'شات الفراعنة الملكي', 'شات الفراعنة الماسي',
    'شات الماسة', 'شات الياقوت', 'شات الزمرد', 'شات الألماس', 'شات اللؤلؤ',
    'شات العقيق', 'شات الفيروز', 'شات الذهب', 'شات الفضة', 'شات البلاتين'
];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>شات الفراعنة | أفضل شات عربي مجاني - دردشة عربية مباشرة</title>
<meta name="description" content="شات الفراعنة هو أفضل شات عربي مجاني للدردشة الفورية. انضم إلى آلاف المستخدمين العرب في غرف دردشة عربية آمنة وممتعة. تعرّف على أصدقاء جدد من مصر والسعودية والإمارات والكويت والعراق وسوريا والمغرب والجزائر.">
<meta name="keywords" content="شات الفراعنة, شات عربي, دردشة عربية, شات مجاني, شات مصر, شات الخليج, شات بنات, شات شباب, دردشة مباشرة, شات رومانسي">
<meta name="robots" content="index, follow">
<meta name="author" content="شات الفراعنة">
<meta property="og:title" content="شات الفراعنة - أفضل شات عربي مجاني">
<meta property="og:description" content="انضم إلى شات الفراعنة واستمتع بدردشة عربية مجانية مع آلاف المستخدمين من مختلف الدول العربية.">
<meta property="og:type" content="website">
<meta property="og:image" content="https://cdn.phototourl.com/member/2026-09-28-065101be-25fe-4950-9581-a63e4b28044b.jpg">
<meta name="twitter:card" content="summary_large_image">

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "شات الفراعنة",
    "alternateName": ["شات عربي", "دردشة عربية", "شات الفراعنة الرسمي"],
    "url": "https://el-fara3na.cc.cd/",
    "description": "شات الفراعنة - أفضل شات عربي مجاني للدردشة الفورية مع آلاف المستخدمين العرب",
    "inLanguage": "ar",
    "potentialAction": {
        "@type": "SearchAction",
        "target": "https://el-fara3na.cc.cd/?s={search_term_string}",
        "query-input": "required name=search_term_string"
    }
}
</script>
</head>
<body>

<style>
/* ============================================================
   🎨 الثيم العام - أسود × ذهبي
   ============================================================ */
:root {
    --gold: #d4af37;
    --gold-light: #f5d76e;
    --gold-dark: #a67c00;
    --black: #0a0a0a;
    --black-2: #141414;
    --black-3: #1e1e1e;
    --text-soft: #f0e6d2;
}

/* ============================================================
   🖼️ خلفية صفحة التسجيل (إجبارية)
   ============================================================ */
#login_wrap.back_login {
    background-image: url('https://cdn.phototourl.com/member/2026-09-28-065101be-25fe-4950-9581-a63e4b28044b.jpg') !important;
    background-size: cover !important;
    background-position: center center !important;
    background-repeat: no-repeat !important;
    background-attachment: fixed !important;
    position: relative !important;
    min-height: 100vh !important;
}

/* طبقة داكنة فوق الخلفية لتحسين القراءة */
#login_wrap.back_login::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, 
        rgba(10, 10, 10, 0.75) 0%, 
        rgba(10, 10, 10, 0.55) 50%, 
        rgba(10, 10, 10, 0.85) 100%) !important;
    z-index: 0;
    pointer-events: none;
}

#login_wrap > * {
    position: relative;
    z-index: 1;
}

/* ============================================================
   🏠 صندوق التسجيل
   ============================================================ */
#login_all {
    background: linear-gradient(135deg, 
        rgba(20, 20, 20, 0.92) 0%, 
        rgba(10, 10, 10, 0.96) 100%) !important;
    border: 2px solid var(--gold) !important;
    border-radius: 20px !important;
    box-shadow: 
        0 0 30px rgba(212, 175, 55, 0.4),
        0 15px 50px rgba(0, 0, 0, 0.6),
        inset 0 0 20px rgba(212, 175, 55, 0.05) !important;
    max-width: 480px !important;
    margin: 40px auto !important;
    padding: 30px !important;
    backdrop-filter: blur(10px) !important;
}

#login_logo {
    filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.7)) !important;
    max-height: 90px !important;
}

.login_text p.bold {
    color: var(--gold) !important;
    text-shadow: 0 0 10px rgba(212, 175, 55, 0.5) !important;
}

.login_text p:not(.bold) {
    color: var(--text-soft) !important;
}

/* الأزرار */
.large_button_rounded.ok_btn,
.intro_login_btn,
.intro_guest_btn {
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%) !important;
    color: var(--black) !important;
    font-weight: bold !important;
    border: none !important;
    border-radius: 50px !important;
    padding: 12px 30px !important;
    box-shadow: 0 4px 15px rgba(212, 175, 55, 0.6) !important;
    transition: all 0.3s ease !important;
    font-size: 15px !important;
    text-shadow: none !important;
}

.large_button_rounded.ok_btn:hover,
.intro_login_btn:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 25px rgba(212, 175, 55, 0.9) !important;
}

.intro_guest_btn.default_btn {
    background: transparent !important;
    color: var(--gold) !important;
    border: 2px solid var(--gold) !important;
}

.intro_guest_btn.default_btn:hover {
    background: rgba(212, 175, 55, 0.15) !important;
    transform: translateY(-2px) !important;
}

/* نص التسجيل */
#login_all p.text_xsmall,
#login_all p.text_med.bold {
    color: var(--text-soft) !important;
}

#login_all p.text_med.bold.bclick {
    color: var(--gold) !important;
    text-decoration: underline !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
}

#login_all p.text_med.bold.bclick:hover {
    color: var(--gold-light) !important;
    text-shadow: 0 0 10px rgba(212, 175, 55, 0.7) !important;
}

/* علم اللغة */
#intro_lang {
    border: 1px solid rgba(212, 175, 55, 0.4) !important;
    border-radius: 8px !important;
    padding: 4px !important;
    background: rgba(212, 175, 55, 0.05) !important;
    transition: all 0.3s ease !important;
}

#intro_lang:hover {
    border-color: var(--gold) !important;
    background: rgba(212, 175, 55, 0.15) !important;
}

/* ============================================================
   🏆 قسم الأساطير (Heroes Carousel)
   ============================================================ */
.legends_section {
    padding: 60px 20px !important;
    background: linear-gradient(180deg, 
        rgba(10, 10, 10, 0.85) 0%, 
        rgba(20, 20, 20, 0.9) 100%) !important;
    border-top: 2px solid var(--gold) !important;
    border-bottom: 2px solid var(--gold) !important;
    position: relative !important;
    overflow: hidden !important;
}

.section_title {
    text-align: center !important;
    margin-bottom: 40px !important;
    position: relative !important;
}

.section_title h2 {
    color: var(--gold) !important;
    font-size: 32px !important;
    font-weight: bold !important;
    margin: 0 0 10px 0 !important;
    text-shadow: 0 0 20px rgba(212, 175, 55, 0.6) !important;
    display: inline-block !important;
    padding: 0 30px !important;
    position: relative !important;
}

.section_title h2::before,
.section_title h2::after {
    content: '';
    position: absolute;
    top: 50%;
    width: 60px;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    transform: translateY(-50%);
}

.section_title h2::before { right: -30px; }
.section_title h2::after { left: -30px; }

.section_title p {
    color: var(--text-soft) !important;
    font-size: 16px !important;
    opacity: 0.85 !important;
    margin: 0 !important;
}

/* شريط الأساطير المتحرك */
.legends_carousel {
    overflow: hidden !important;
    position: relative !important;
    padding: 20px 0 !important;
    mask-image: linear-gradient(90deg, transparent 0%, #000 10%, #000 90%, transparent 100%) !important;
    -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 10%, #000 90%, transparent 100%) !important;
}

.legends_track {
    display: flex !important;
    gap: 20px !important;
    animation: legendsScroll 50s linear infinite !important;
    width: max-content !important;
    padding: 10px 0 !important;
}

.legends_track:hover {
    animation-play-state: paused !important;
}

@keyframes legendsScroll {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* كارت البطل */
.legend_card {
    flex-shrink: 0 !important;
    width: 200px !important;
    background: linear-gradient(135deg, 
        rgba(20, 20, 20, 0.95) 0%, 
        rgba(10, 10, 10, 0.98) 100%) !important;
    border: 2px solid rgba(212, 175, 55, 0.4) !important;
    border-radius: 16px !important;
    padding: 20px 15px !important;
    text-align: center !important;
    box-shadow: 0 4px 20px rgba(212, 175, 55, 0.25) !important;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    position: relative !important;
    overflow: hidden !important;
}

.legend_card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: conic-gradient(from 0deg, transparent, rgba(212, 175, 55, 0.15), transparent 30%);
    animation: rotateGlow 4s linear infinite;
    opacity: 0;
    transition: opacity 0.4s ease;
}

.legend_card:hover::before {
    opacity: 1;
}

@keyframes rotateGlow {
    to { transform: rotate(360deg); }
}

.legend_card:hover {
    transform: translateY(-10px) scale(1.03) !important;
    border-color: var(--gold) !important;
    box-shadow: 
        0 15px 40px rgba(212, 175, 55, 0.6),
        0 0 30px rgba(212, 175, 55, 0.4) !important;
}

.legend_avatar_wrap {
    position: relative !important;
    display: inline-block !important;
    margin-bottom: 15px !important;
    z-index: 1 !important;
}

.legend_avatar {
    width: 90px !important;
    height: 90px !important;
    border-radius: 50% !important;
    object-fit: cover !important;
    border: 3px solid var(--gold) !important;
    box-shadow: 
        0 0 20px rgba(212, 175, 55, 0.6),
        inset 0 0 10px rgba(212, 175, 55, 0.3) !important;
    background: var(--black-3) !important;
    transition: all 0.4s ease !important;
}

.legend_card:hover .legend_avatar {
    transform: scale(1.1) !important;
    box-shadow: 0 0 30px rgba(212, 175, 55, 0.9) !important;
}

/* شارة الرتبة */
.legend_rank_badge {
    position: absolute !important;
    bottom: -5px !important;
    right: -5px !important;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%) !important;
    color: var(--black) !important;
    font-size: 9px !important;
    font-weight: bold !important;
    padding: 3px 8px !important;
    border-radius: 10px !important;
    border: 2px solid var(--black) !important;
    box-shadow: 0 0 10px rgba(212, 175, 55, 0.8) !important;
    white-space: nowrap !important;
}

.legend_name {
    color: var(--gold) !important;
    font-size: 16px !important;
    font-weight: bold !important;
    margin: 0 0 8px 0 !important;
    text-shadow: 0 0 8px rgba(212, 175, 55, 0.5) !important;
    position: relative !important;
    z-index: 1 !important;
}

.legend_description {
    color: var(--text-soft) !important;
    font-size: 11px !important;
    line-height: 1.5 !important;
    opacity: 0.75 !important;
    margin: 0 !important;
    position: relative !important;
    z-index: 1 !important;
}

/* ============================================================
   📝 قسم SEO وغرف الدردشة
   ============================================================ */
.seo_section {
    padding: 60px 20px !important;
    background: linear-gradient(180deg, 
        rgba(10, 10, 10, 0.9) 0%, 
        rgba(15, 15, 15, 0.95) 100%) !important;
    border-top: 1px solid rgba(212, 175, 55, 0.3) !important;
}

.seo_container {
    max-width: 1200px !important;
    margin: 0 auto !important;
}

.seo_content {
    color: var(--text-soft) !important;
    line-height: 1.9 !important;
    font-size: 15px !important;
    margin-bottom: 40px !important;
}

.seo_content h3 {
    color: var(--gold) !important;
    font-size: 22px !important;
    margin: 25px 0 15px 0 !important;
    padding-inline-start: 15px !important;
    border-inline-start: 4px solid var(--gold) !important;
    text-shadow: 0 0 8px rgba(212, 175, 55, 0.4) !important;
}

.seo_content p {
    margin: 0 0 15px 0 !important;
}

.seo_content strong {
    color: var(--gold-light) !important;
}

/* شبكة الشاتات */
.chats_grid {
    display: grid !important;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)) !important;
    gap: 10px !important;
    margin-top: 25px !important;
    direction: rtl !important;
}

.chat_item {
    background: linear-gradient(135deg, 
        rgba(212, 175, 55, 0.08) 0%, 
        rgba(212, 175, 55, 0.02) 100%) !important;
    border: 1px solid rgba(212, 175, 55, 0.25) !important;
    border-radius: 8px !important;
    padding: 10px 14px !important;
    color: var(--text-soft) !important;
    font-size: 13px !important;
    text-align: center !important;
    transition: all 0.3s ease !important;
    cursor: default !important;
    position: relative !important;
    overflow: hidden !important;
}

.chat_item::before {
    content: '💬';
    margin-inline-end: 6px !important;
    font-size: 12px !important;
    opacity: 0.7 !important;
}

.chat_item:hover {
    background: linear-gradient(135deg, 
        rgba(212, 175, 55, 0.2) 0%, 
        rgba(212, 175, 55, 0.1) 100%) !important;
    border-color: var(--gold) !important;
    color: var(--gold) !important;
    transform: translateY(-3px) !important;
    box-shadow: 0 6px 15px rgba(212, 175, 55, 0.3) !important;
}

/* ============================================================
   📱 Responsive
   ============================================================ */
@media (max-width: 768px) {
    #login_all {
        margin: 20px 15px !important;
        padding: 20px !important;
    }
    
    .section_title h2 {
        font-size: 24px !important;
        padding: 0 15px !important;
    }
    
    .section_title h2::before,
    .section_title h2::after {
        width: 30px;
    }
    
    .section_title h2::before { right: -15px; }
    .section_title h2::after { left: -15px; }
    
    .legend_card {
        width: 160px !important;
    }
    
    .legend_avatar {
        width: 70px !important;
        height: 70px !important;
    }
    
    .chats_grid {
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)) !important;
    }
}
</style>

<div id="login_wrap" class="back_login">
	<div id="intro_top" class="btable">
		<div class="bcell_mid">
			<div id="login_all" class="pad30">
				<div class="centered_element">
					<img id="login_logo" src="<?php echo getLogo(); ?>"/>
				</div>
				<div class="login_text vpad20 centered_element">
					<p class="bold text_xlarge bpad10"><?php echo $lang['left_title']; ?></p>
					<p class="text_med"><?php echo $lang['left_welcome']; ?></p>
				</div>
				<div class="centered_element vpad15">
					<?php if(bridgeMode(0)){ ?>
					<button class="intro_login_btn large_button_rounded ok_btn btnshadow boom_request" data-boom="box/login"><i class="fa fa-paper-plane"></i> <?php echo $lang['login']; ?></button>
					<div class="clear"></div>
					<?php } ?>
					<?php if(bridgeMode(1)){ ?>
					<button onclick="bridgeLogin('<?php echo getChatPath(); ?>');" class="intro_login_btn large_button_rounded ok_btn btnshadow"><i class="fa fa-user"></i> <?php echo $lang['enter_now']; ?></button>
					<div class="clear"></div>
					<?php } ?>
					<?php if(allowGuest()){ ?>
					<button class="intro_guest_btn large_button_rounded default_btn btnshadow boom_request" data-boom="box/guest_login"><?php echo $lang['guest_login']; ?></button>
					<div class="clear"></div>
					<?php } ?>
				</div>
				<?php if(registration()){ ?>
				<div class="centered_element">
					<div class="tpad20">
						<p class="text_xsmall"><?php echo $lang['new_here']; ?></p>
						<p class="text_med bold bclick tpad5 boom_request" data-boom="box/registration"><?php echo $lang['register_now']; ?></p>
					</div>
				</div>
				<?php } ?>
				<div  id="intro_lang" class="bclick btable boom_request" data-boom="box/language">
					<div class="bcell_mid centered_element">
						<img alt="flag" class="intro_lang" src="system/language/<?php echo BOOM_LANG; ?>/flag.png"/>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- ============================================================
	     🏆 القسم الأول: أساطير شات الفراعنة
	     ============================================================ -->
	<?php if(!empty($heroes)){ ?>
	<section class="legends_section" aria-label="أساطير شات الفراعنة">
		<div class="section_title">
			<h2>🏆 أساطير شات الفراعنة</h2>
			<p>تعرف على نخبة مستخدمي شات الفراعنة الذين صنعوا التاريخ</p>
		</div>
		
		<div class="legends_carousel">
			<div class="legends_track">
				<?php 
				/* نكرر البطاقات مرتين لعمل حلقة لا نهائية سلسة */
				for($loop = 0; $loop < 2; $loop++):
					foreach($heroes as $hero): 
						$hero_name  = isset($hero['name']) ? $hero['name'] : 'بطل';
						$hero_img   = isset($hero['image']) ? $hero['image'] : 'default_images/avatar/default_avatar.png';
						$hero_rank  = isset($hero['rank']) ? $hero['rank'] : 'أسطورة';
						$hero_desc  = isset($hero['description']) ? $hero['description'] : 'من أشهر أساطير شات الفراعنة';
				?>
				<article class="legend_card">
					<div class="legend_avatar_wrap">
						<img class="legend_avatar" 
						     src="<?php echo htmlspecialchars($hero_img); ?>" 
						     alt="<?php echo htmlspecialchars($hero_name); ?> - أسطورة شات الفراعنة"
						     loading="lazy"
						     onerror="this.src='default_images/avatar/default_avatar.png';"/>
						<span class="legend_rank_badge"><?php echo htmlspecialchars($hero_rank); ?></span>
					</div>
					<h3 class="legend_name"><?php echo htmlspecialchars($hero_name); ?></h3>
					<p class="legend_description"><?php echo htmlspecialchars($hero_desc); ?></p>
				</article>
				<?php endforeach; 
				endfor; ?>
			</div>
		</div>
	</section>
	<?php } ?>

	<!-- ============================================================
	     📝 القسم الثاني: SEO + غرف الدردشة العربية
	     ============================================================ -->
	<section class="seo_section" aria-label="غرف الدردشة العربية">
		<div class="seo_container">
			
			<div class="section_title">
				<h2>💬 غرف الدردشة لدينا</h2>
				<p>انضم إلى أكبر مجتمع دردشة عربي في الشرق الأوسط</p>
			</div>

			<article class="seo_content">
				<h3>عن شات الفراعنة</h3>
				<p>
					<strong>شات الفراعنة</strong> هو منصة دردشة عربية مجانية تجمع المستخدمين العرب من مختلف الدول 
					في مكان واحد. نقدم تجربة دردشة فورية سريعة وآمنة، مع دعم كامل للغة العربية وواجهة سهلة الاستخدام.
					سواء كنت من <strong>مصر</strong> أو <strong>السعودية</strong> أو <strong>الإمارات</strong> 
					أو <strong>الكويت</strong> أو <strong>العراق</strong> أو <strong>سوريا</strong> 
					أو <strong>المغرب</strong> أو <strong>الجزائر</strong> أو <strong>تونس</strong> أو <strong>ليبيا</strong>، 
					ستجد دائماً من يشاركك اهتماماتك في <strong>شات الفراعنة</strong>.
				</p>

				<h3>مميزات شات الفراعنة</h3>
				<p>
					يتميز <strong>شات الفراعنة</strong> بواجهة عصرية بتصميم أسود وذهبي أنيق، ونظام رتب متطور، 
					ودعم كامل للرسائل الخاصة، وغرف دردشة عامة متنوعة. يمكنك إرسال الصور والملفات، 
					والتفاعل مع الأعضاء عبر الإيموجي والاقتباس، ومتابعة كل جديد لحظة بلحظة.
				</p>

				<h3>غرف الدردشة العربية المتوفرة</h3>
				<p>
					نوفر لك مجموعة واسعة من غرف الدردشة العربية التي تناسب مختلف الأذواق والاهتمامات. 
					إليك قائمة بأشهر غرف الدردشة التي يمكنك الانضمام إليها:
				</p>

				<div class="chats_grid">
					<?php foreach($arabic_chats as $chat_name): ?>
					<span class="chat_item" title="انضم إلى <?php echo htmlspecialchars($chat_name); ?>">
						<?php echo htmlspecialchars($chat_name); ?>
					</span>
					<?php endforeach; ?>
				</div>

				<h3>لماذا تختار شات الفراعنة؟</h3>
				<p>
					<strong>شات الفراعنة</strong> هو الخيار الأول لمحبي الدردشة العربية لأنه يجمع بين 
					البساطة والقوة، الأمان والسرعة، والأهم من ذلك: مجتمع عربي حقيقي متفاعل. 
					سواء كنت تبحث عن <strong>صداقة</strong>، أو <strong>تعارف</strong>، 
					أو <strong>ترفيه</strong>، أو <strong>تبادل ثقافي</strong>، 
					ستجد ما تبحث عنه هنا.
				</p>
			</article>

		</div>
	</section>

	<?php echo boomTemplate('element/page_footer'); ?>
</div>
<?php echo boomTemplate('element/cookie'); ?>
<script data-cfasync="false" src="js/function_login.js<?php echo $bbfv; ?>"></script>
</body>
</html>