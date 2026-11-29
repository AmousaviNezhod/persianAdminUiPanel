<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>درباره ما | Sport Shoes</title>
    <meta name="description" content="با رویکرد Sport Shoes در انتخاب کفش‌های ورزشی آشنا شوید.">
    <link rel="stylesheet" href="store-assets/store.css">
    <script src="store-assets/data.js" defer></script>
    <script src="store-assets/app.js" defer></script>
</head>

<body data-page="about"><?php include __DIR__ . '/includes/header.php'; ?><main class="store-main">
        <div class="page-heading">
            <div class="store-container">
                <div class="breadcrumbs"><a href="index.php">خانه</a>　/　درباره ما</div>
                <h1 class="page-title">حرکت، به انتخاب تو</h1>
                <p class="section-copy">ما باور داریم کفش خوب فقط همراه مسیر نیست؛ بخشی از کیفیت هر قدم است.</p>
            </div>
        </div>
        <section class="store-container about-layout">
            <div class="about-copy"><span class="eyebrow">داستان SPORT SHOES</span>
                <h2>انتخابی دقیق برای آدم‌هایی که در حرکت‌اند.</h2>
                <p>Sport Shoes از یک سؤال ساده شروع شد: چطور می‌شود انتخاب کفش ورزشی را روشن‌تر و مطمئن‌تر کرد؟ ما مدل‌ها را بر پایه کاربرد واقعی، راحتی، کیفیت ساخت و ارزش خرید کنار هم می‌گذاریم تا پیدا کردن جفت مناسب، ساده و بی‌دردسر باشد.</p>
                <p>از دویدن صبحگاهی تا قدم‌زدن در شهر و تمرین باشگاه، هر محصول باید برای کاری که وعده می‌دهد مناسب باشد. به همین دلیل، توضیحات شفاف و انتخاب محدود اما سنجیده را به قفسه‌های شلوغ ترجیح می‌دهیم.</p><a href="products.php" class="button">دیدن انتخاب‌های ما ←</a>
            </div>
            <div class="about-visual" role="img" aria-label="نمایش گرافیکی مجموعهٔ کفش‌های Sport Shoes">
                <div class="about-shoe" aria-hidden="true"></div>
            </div>
        </section>
        <section class="store-container section" style="padding-top:0">
            <div class="features">
                <div><span class="eyebrow">چیزی که برایمان مهم است</span>
                    <h2 class="section-title" style="font-size:20px;margin:3px 0">انتخابی که پشتش می‌ایستیم</h2>
                </div>
                <div class="feature"><span class="feature-icon">⌕</span>
                    <div><strong>توضیح روشن</strong><span>کاربری هر مدل را دقیق می‌گوییم</span></div>
                </div>
                <div class="feature"><span class="feature-icon">◈</span>
                    <div><strong>کیفیت واقعی</strong><span>توجه به ساخت و راحتی</span></div>
                </div>
                <div class="feature"><span class="feature-icon">↺</span>
                    <div><strong>خرید مطمئن</strong><span>فرصت کافی برای انتخاب درست</span></div>
                </div>
            </div>
        </section>
    </main><?php include __DIR__ . '/includes/footer.php'; ?></body>

</html>