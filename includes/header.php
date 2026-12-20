<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/products-json.php';
$prefix = isset($prefix) ? $prefix : '';
$currentPage = $prefix == '' ? basename($_SERVER['SCRIPT_NAME']) : '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$logged_in = $role == 'user';
$is_admin = $role == 'admin';
$cart_count = 0;
if ($logged_in) {
    $cart_row = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(quantity) FROM cart WHERE user_id = " . (int) $_SESSION['user_id']));
    $cart_count = (int) $cart_row[0];
}
$navItems = [
    'index.php' => ['home', 'خانه'],
    'products.php' => ['products', 'محصولات'],
    'about.php' => ['about', 'درباره ما'],
    'contact.php' => ['contact', 'تماس با ما'],
];
?>
<header class="store-header">
  <nav class="store-container store-nav" aria-label="ناوبری اصلی">
    <a href="<?= $prefix ?>index.php" class="store-brand"><span class="brand-mark">S</span> Sport Shoes</a>
    <div class="store-links">
      <?php foreach ($navItems as $href => [$page, $label]): ?>
        <a href="<?= $prefix . $href ?>" data-nav="<?= $page ?>"<?= $currentPage === $href ? ' class="active" aria-current="page"' : '' ?>><?= $label ?></a>
      <?php endforeach; ?>
    </div>
    <div class="store-actions">
      <a class="icon-button search-action" href="<?= $prefix ?>products.php#catalog-search" aria-label="جست‌وجوی محصولات">⌕</a>
      <a class="icon-button" href="<?= $logged_in ? $prefix . 'user/cart.php' : $prefix . 'login.php' ?>" aria-label="سبد خرید">♧<span class="cart-count"><?= $cart_count ?></span></a>
      <?php if ($is_admin): ?>
        <a class="login-link admin-link" href="<?= $prefix ?>admin/index.php">پنل ادمین</a>
        <a class="login-link logout-link" href="<?= $prefix ?>logout.php">خروج</a>
      <?php elseif ($logged_in): ?>
        <a class="user-chip" href="<?= $prefix ?>user/index.php" aria-label="پنل کاربری <?= htmlspecialchars($_SESSION['user_name']) ?>">
          <img class="user-avatar" src="<?= htmlspecialchars($_SESSION['user_image']) ?>" alt="<?= htmlspecialchars($_SESSION['user_name']) ?>">
          <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
        </a>
        <a class="login-link logout-link" href="<?= $prefix ?>logout.php">خروج</a>
      <?php else: ?>
        <a class="login-link" href="<?= $prefix ?>login.php">ورود</a>
        <a class="login-link register-link" href="<?= $prefix ?>register.php">ثبت‌نام</a>
      <?php endif; ?>
      <button class="icon-button mobile-menu" type="button" data-mobile-menu aria-label="باز کردن منو">☰</button>
    </div>
  </nav>
</header>
<button class="mobile-nav-backdrop" type="button" data-mobile-menu-close data-mobile-menu-backdrop aria-label="بستن منوی ناوبری"></button>
<aside class="mobile-nav-sheet" data-mobile-drawer role="dialog" aria-modal="true" aria-label="منوی اصلی" aria-hidden="true">
  <div class="mobile-nav-handle" aria-hidden="true"></div>
  <div class="mobile-nav-sheet-head"><a href="<?= $prefix ?>index.php" class="store-brand"><span class="brand-mark">S</span> Sport Shoes</a><button class="mobile-nav-close" type="button" data-mobile-menu-close aria-label="بستن منو">×</button></div>
  <nav class="mobile-nav-links" aria-label="صفحات فروشگاه">
    <?php foreach ($navItems as $href => [$page, $label]): ?>
      <a href="<?= $prefix . $href ?>" data-nav="<?= $page ?>"<?= $currentPage === $href ? ' class="active" aria-current="page"' : '' ?>><span><?= $label ?></span><span class="mobile-nav-arrow" aria-hidden="true">←</span></a>
    <?php endforeach; ?>
    <?php if ($is_admin): ?>
      <a href="<?= $prefix ?>admin/index.php" data-nav="admin"><span>پنل مدیریت</span><span class="mobile-nav-arrow" aria-hidden="true">←</span></a>
      <a href="<?= $prefix ?>logout.php"><span>خروج از حساب</span><span class="mobile-nav-arrow" aria-hidden="true">←</span></a>
    <?php elseif ($logged_in): ?>
      <a href="<?= $prefix ?>user/index.php" data-nav="panel"><span>پنل کاربری</span><span class="mobile-nav-arrow" aria-hidden="true">←</span></a>
      <a href="<?= $prefix ?>logout.php"><span>خروج از حساب</span><span class="mobile-nav-arrow" aria-hidden="true">←</span></a>
    <?php else: ?>
      <a href="<?= $prefix ?>login.php" data-nav="login"><span>ورود به حساب</span><span class="mobile-nav-arrow" aria-hidden="true">←</span></a>
      <a href="<?= $prefix ?>register.php" data-nav="register"><span>ثبت‌نام</span><span class="mobile-nav-arrow" aria-hidden="true">←</span></a>
    <?php endif; ?>
  </nav>
  <p class="mobile-nav-note">برای حرکت ساخته شده.</p>
</aside>
