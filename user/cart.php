<?php
session_start();
if (!isset($_SESSION['role'])) {
    header('Location: ../login.php');
    exit;
}
if ($_SESSION['role'] == 'admin') {
    header('Location: ../admin/index.php');
    exit;
}
include '../includes/db.php';
$user_id = (int) $_SESSION['user_id'];
$cart_result = mysqli_query($conn, "SELECT cart.id, cart.quantity, cart.size, products.name, products.price, products.image FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = $user_id ORDER BY cart.id DESC");
$cart_total = 0;
$cart_count = 0;
while ($row = mysqli_fetch_assoc($cart_result)) {
    $cart_total += $row['price'] * $row['quantity'];
    $cart_count += $row['quantity'];
}
$prefix = '../';
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>سبد خرید | Sport Shoes</title>
  <meta name="description" content="سبد خرید حساب کاربری Sport Shoes.">
  <link rel="stylesheet" href="../store-assets/store.css">
  <script src="../store-assets/data.js" defer></script>
  <script src="../store-assets/app.js" defer></script>
</head>
<body data-page="panel">
  <?php include '../includes/header.php'; ?>
  <main class="store-main dashboard-page">
    <div class="store-container">
      <div class="dashboard-head">
        <div>
          <span class="eyebrow">پنل کاربری</span>
          <h1>سبد خرید</h1>
          <p>محصولات انتخابی تو، تعداد و جمع تقریبی خرید.</p>
        </div>
        <a class="button secondary" href="index.php">داشبورد من</a>
      </div>
      <div class="dashboard-grid">
        <aside class="dashboard-side">
          <section class="dashboard-card quick-card">
            <span class="eyebrow">دسترسی سریع</span>
            <h2>میان‌برها</h2>
            <div class="quick-links">
              <a href="index.php"><span>▦</span><div><strong>داشبورد من</strong><small>خلاصه حساب</small></div></a>
              <a href="orders.php"><span>▤</span><div><strong>درخواست‌های خرید</strong><small>وضعیت سفارش‌ها</small></div></a>
              <a href="../products.php"><span>◈</span><div><strong>همه محصولات</strong><small>دیدن کاتالوگ کامل</small></div></a>
            </div>
          </section>
        </aside>
        <div class="dashboard-main">
          <section class="dashboard-card cart-card" id="cart">
            <div class="dash-card-head">
              <div><span class="eyebrow">سبد خرید</span><h2>محصولات انتخابی تو</h2></div>
              <span class="cart-badge"><?= $cart_count ?> کالا</span>
            </div>
            <?php if ($cart_count == 0): ?>
              <div class="panel-cart-empty">سبد خریدت خالیه. از صفحه محصولات یکی انتخاب کن.</div>
            <?php else: ?>
              <div class="panel-cart-items">
                <?php mysqli_data_seek($cart_result, 0); ?>
                <?php while ($item = mysqli_fetch_assoc($cart_result)): ?>
                  <div class="panel-cart-item">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="">
                    <div class="panel-cart-info">
                      <strong><?= htmlspecialchars($item['name']) ?></strong>
                      <span><?= $item['size'] != '' ? 'سایز ' . htmlspecialchars($item['size']) . ' · ' : '' ?><?= $item['quantity'] ?> عدد</span>
                    </div>
                    <div class="panel-cart-qty">
                      <a href="../cart/decrease.php?id=<?= $item['id'] ?>" aria-label="کم کردن تعداد">−</a>
                      <span><?= $item['quantity'] ?></span>
                      <a href="../cart/increase.php?id=<?= $item['id'] ?>" aria-label="زیاد کردن تعداد">＋</a>
                    </div>
                    <b><?= number_format($item['price'] * $item['quantity']) ?> تومان</b>
                    <a class="panel-cart-remove" href="../cart/remove.php?id=<?= $item['id'] ?>" aria-label="حذف <?= htmlspecialchars($item['name']) ?>">×</a>
                  </div>
                <?php endwhile; ?>
              </div>
            <?php endif; ?>
            <div class="panel-cart-foot">
              <div><span>جمع تقریبی</span><strong><?= number_format($cart_total) ?> تومان</strong></div>
              <div class="panel-cart-actions">
                <?php if ($cart_count > 0): ?>
                  <a class="button secondary" href="../products.php">افزودن بیشتر</a>
                  <a class="button" href="../cart/checkout.php">ثبت درخواست خرید <span aria-hidden="true">←</span></a>
                <?php else: ?>
                  <a class="button" href="../products.php">مشاهده محصولات <span aria-hidden="true">←</span></a>
                <?php endif; ?>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </main>
  <?php include '../includes/footer.php'; ?>
</body>
</html>
