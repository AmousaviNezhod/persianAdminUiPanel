<?php
session_start();
include 'includes/db.php';
$contact_error = '';
$contact_success = '';
$name = '';
$email = '';
$phone = '';
$subject = '';
$message = '';
if (isset($_POST['name'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    if ($name == '' || $email == '' || $message == '') {
        $contact_error = 'نام، ایمیل و متن پیام را کامل کنید.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contact_error = 'ایمیل واردشده درست نیست.';
    } else {
        mysqli_query($conn, "INSERT INTO messages (name, email, phone, subject, message) VALUES ('$name', '$email', '$phone', '$subject', '$message')");
        $contact_success = 'پیام شما ثبت شد. به‌زودی با شما تماس می‌گیریم.';
        $name = '';
        $email = '';
        $phone = '';
        $subject = '';
        $message = '';
    }
}
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>تماس با ما | Sport Shoes</title>
  <meta name="description" content="با تیم Sport Shoes تماس بگیرید یا پرسش خود را از طریق فرم بفرستید.">
  <link rel="stylesheet" href="store-assets/store.css">
  <script src="store-assets/data.js" defer></script>
  <script src="store-assets/app.js" defer></script>
</head>
<body data-page="contact">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <main class="store-main">
    <div class="page-heading">
      <div class="store-container">
        <div class="breadcrumbs"><a href="index.php">خانه</a>　/　تماس با ما</div>
        <h1 class="page-title">در تماس باشیم</h1>
        <p class="section-copy">برای راهنمایی انتخاب، سایزبندی یا پیگیری خرید، با ما در ارتباط باشید.</p>
      </div>
    </div>
    <section class="store-container contact-layout">
      <form class="contact-form" method="post" action="contact.php">
        <h2 style="font-size:20px;margin:0 0 5px">پیام خود را بنویسید</h2>
        <p class="section-copy" style="font-size:12px;margin:0 0 20px">فیلدهای ستاره‌دار الزامی‌اند. پیام شما در پنل مدیریت فروشگاه ذخیره می‌شود.</p>
        <div class="form-grid">
          <div class="form-field"><label for="contact-name">نام و نام خانوادگی *</label><input class="field" id="contact-name" name="name" value="<?= $name ?>" required minlength="2" autocomplete="name" placeholder="نام شما"></div>
          <div class="form-field"><label for="contact-email">ایمیل *</label><input class="field" id="contact-email" name="email" value="<?= $email ?>" type="email" required autocomplete="email" placeholder="name@example.com"></div>
          <div class="form-field"><label for="contact-phone">شماره تماس</label><input class="field" id="contact-phone" name="phone" value="<?= $phone ?>" type="tel" pattern="[0-9۰-۹+() -]{8,18}" autocomplete="tel" placeholder="۰۹۱۲۱۲۳۴۵۶۷"></div>
          <div class="form-field"><label for="contact-subject">موضوع *</label><select class="select" id="contact-subject" name="subject" required>
              <option value="">انتخاب موضوع</option>
              <option>راهنمای انتخاب سایز</option>
              <option>پرسش درباره محصول</option>
              <option>پیگیری سفارش</option>
              <option>سایر موارد</option>
            </select></div>
          <div class="form-field full"><label for="contact-message">متن پیام *</label><textarea class="field" id="contact-message" name="message" required minlength="10" placeholder="چطور می‌توانیم کمک کنیم؟"><?= $message ?></textarea></div>
        </div>
        <button class="button" type="submit" style="margin-top:16px">ثبت پیام</button>
        <?php if ($contact_error != '') { ?>
          <p class="form-message error"><?= $contact_error ?></p>
        <?php } ?>
        <?php if ($contact_success != '') { ?>
          <p class="form-message success"><?= $contact_success ?></p>
        <?php } ?>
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
  </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
