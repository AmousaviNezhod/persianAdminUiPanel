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
    <title>تماس با ما | Sport Shoes</title>
    <meta name="description" content="با تیم Sport Shoes تماس بگیرید یا پرسش خود را از طریق فرم نمایشی ارسال کنید.">
    <link rel="stylesheet" href="store-assets/store.css">
    <script src="store-assets/data.js" defer></script>
    <script src="store-assets/app.js" defer></script>
</head>

<body data-page="contact"><?php include __DIR__ . '/includes/header.php'; ?><main class="store-main">
        <div class="page-heading">
            <div class="store-container">
                <div class="breadcrumbs"><a href="index.php">خانه</a>　/　تماس با ما</div>
                <h1 class="page-title">در تماس باشیم</h1>
                <p class="section-copy">برای راهنمایی انتخاب، سایزبندی یا پیگیری خرید نمونه‌ای، با ما در ارتباط باشید.</p>
            </div>
        </div>
        <section class="store-container contact-layout">
            <form class="contact-form" data-contact-form>
                <h2 style="font-size:20px;margin:0 0 5px">پیام خود را بنویسید</h2>
                <p class="section-copy" style="font-size:12px;margin:0 0 20px">فیلدهای ستاره‌دار الزامی‌اند. فرم فقط در همین مرورگر نمایش موفقیت می‌دهد و چیزی ارسال نمی‌کند.</p>
                <div class="form-grid">
                    <div class="form-field"><label for="contact-name">نام و نام خانوادگی *</label><input class="field" id="contact-name" name="name" required minlength="2" autocomplete="name" placeholder="نام شما"></div>
                    <div class="form-field"><label for="contact-email">ایمیل *</label><input class="field" id="contact-email" name="email" type="email" required autocomplete="email" placeholder="name@example.com"></div>
                    <div class="form-field"><label for="contact-phone">شماره تماس</label><input class="field" id="contact-phone" name="phone" type="tel" pattern="[0-9۰-۹+() -]{8,18}" autocomplete="tel" placeholder="۰۹۱۲۱۲۳۴۵۶۷"></div>
                    <div class="form-field"><label for="contact-subject">موضوع *</label><select class="select" id="contact-subject" name="subject" required>
                            <option value="">انتخاب موضوع</option>
                            <option>راهنمای انتخاب سایز</option>
                            <option>پرسش درباره محصول</option>
                            <option>پیگیری سفارش نمونه</option>
                            <option>سایر موارد</option>
                        </select></div>
                    <div class="form-field full"><label for="contact-message">متن پیام *</label><textarea class="field" id="contact-message" name="message" required minlength="10" placeholder="چطور می‌توانیم کمک کنیم؟"></textarea></div>
                </div><button class="button" type="submit" style="margin-top:16px">ثبت پیام</button>
                <p class="form-message" data-contact-message role="status" aria-live="polite"></p>
            </form>
            <aside class="contact-card"><span class="eyebrow">پشتیبانی SPORT SHOES</span>
                <h2 style="font-size:23px;margin:5px 0 15px">از ما بپرس</h2>
                <p class="section-copy" style="font-size:13px;margin:0 0 10px">تیم پشتیبانی در روزهای کاری کنار شماست.</p>
                <div class="contact-item"><strong>تلفن پشتیبانی</strong><span>۰۲۱ ـ ۸۸۴۲ ۱۹۶۰</span></div>
                <div class="contact-item"><strong>ایمیل</strong><span>hello@sportshoes.example</span></div>
                <div class="contact-item"><strong>ساعات پاسخ‌گویی</strong><span>شنبه تا چهارشنبه، ۹ تا ۱۸</span></div>
                <div class="contact-item"><strong>نشانی</strong><span>تهران، خیابان سهروردی شمالی، کوچه هفتم</span></div>
                <div class="contact-item"><strong>پاسخ به پرسش‌های پرتکرار</strong><span>برای راهنمایی محصول با همین شماره تماس بگیرید.</span></div>
            </aside>
        </section>
    </main><?php include __DIR__ . '/includes/footer.php'; ?></body>

</html>