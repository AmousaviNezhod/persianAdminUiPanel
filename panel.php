<?php
session_start();
if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}
if ($_SESSION['role'] == 'admin') {
    header('Location: admin.php');
    exit;
}
if ($_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit;
}
$name = $_SESSION['user_name'];
$username = $_SESSION['user_username'];
$user_phone = $_SESSION['user_phone'] ?? '';
$user_image = $_SESSION['user_image'];
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>داشبورد کاربری | Sport Shoes</title>
  <meta name="description" content="داشبورد کاربری Sport Shoes.">
  <link rel="stylesheet" href="store-assets/store.css">
  <script src="store-assets/data.js" defer></script>
  <script src="store-assets/app.js" defer></script>
</head>
<body data-page="panel">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <main class="store-main dashboard-page">
    <div class="store-container">
      <div class="dashboard-head">
        <div>
          <span class="eyebrow">پنل کاربری</span>
          <h1>داشبورد من</h1>
          <p>خلاصه حساب و سبد خریدت در یک نگاه.</p>
        </div>
        <a class="button secondary" href="products.php">ادامه خرید <span aria-hidden="true">←</span></a>
      </div>
      <div class="dashboard-grid">
        <aside class="dashboard-side">
          <section class="dashboard-card profile-card">
            <div class="profile-head">
              <img class="dashboard-avatar" src="<?= htmlspecialchars($user_image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
              <div>
                <span class="profile-badge">کاربر فعال</span>
                <h2><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h2>
                <p>@<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </div>
            <div class="profile-meta">
              <div><span>شماره تلفن</span><strong><?= htmlspecialchars($user_phone, ENT_QUOTES, 'UTF-8') ?></strong></div>
              <div><span>وضعیت حساب</span><strong>فعال</strong></div>
            </div>
            <a class="button secondary" href="logout.php">خروج از حساب</a>
          </section>
          <section class="dashboard-card quick-card">
            <span class="eyebrow">دسترسی سریع</span>
            <h2>میان‌برها</h2>
            <div class="quick-links">
              <a href="products.php"><span>◈</span><div><strong>همه محصولات</strong><small>دیدن کاتالوگ کامل</small></div></a>
              <a href="contact.php"><span>✉</span><div><strong>پشتیبانی</strong><small>ارسال پیام به تیم</small></div></a>
            </div>
          </section>
        </aside>
        <div class="dashboard-main">
          <section class="dashboard-card">
            <div class="dash-card-head">
              <div><span class="eyebrow">اطلاعات کاربری</span><h2>مشخصات حساب</h2></div>
            </div>
            <div class="info-grid">
              <div><span>نام و نام خانوادگی</span><strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong></div>
              <div><span>نام کاربری</span><strong><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></strong></div>
              <div><span>شماره تلفن</span><strong><?= htmlspecialchars($user_phone, ENT_QUOTES, 'UTF-8') ?></strong></div>
              <div><span>نوع حساب</span><strong>کاربر فروشگاه</strong></div>
            </div>
          </section>
          <section class="dashboard-card cart-card">
            <div class="dash-card-head">
              <div><span class="eyebrow">سبد خرید</span><h2>محصولات انتخابی تو</h2></div>
              <span class="cart-badge"><span data-panel-cart-count>۰</span> کالا</span>
            </div>
            <div class="panel-cart-items" data-panel-cart-items></div>
            <div class="panel-cart-foot">
              <div><span>جمع تقریبی</span><strong data-panel-cart-total>۰ تومان</strong></div>
              <a class="button" href="products.php">افزودن محصول بیشتر <span aria-hidden="true">←</span></a>
            </div>
          </section>
        </div>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
