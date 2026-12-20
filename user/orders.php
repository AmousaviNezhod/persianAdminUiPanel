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
$orders_result = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC");
$orders_count = mysqli_num_rows($orders_result);
$prefix = '../';
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>درخواست‌های خرید | Sport Shoes</title>
  <meta name="description" content="درخواست‌های خرید حساب کاربری Sport Shoes.">
  <link rel="stylesheet" href="../store-assets/store.css">
  <script src="../store-assets/data.js" defer></script>
  <script src="../store-assets/app.js" defer></script>
</head>
<body data-page="panel">
  <?php include '../includes/header.php'; ?>
  <main class="store-main dashboard-page">
    <div class="store-container">
      <?php if (isset($_GET['ordered'])): ?>
        <div class="dashboard-alert success">درخواست خرید شما ثبت شد. پس از بررسی موجودی و تأیید، با شما تماس می‌گیریم.</div>
      <?php endif; ?>
      <div class="dashboard-head">
        <div>
          <span class="eyebrow">پنل کاربری</span>
          <h1>درخواست‌های خرید</h1>
          <p>وضعیت درخواست‌های خریدت را اینجا ببین.</p>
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
              <a href="cart.php"><span>♧</span><div><strong>سبد خرید</strong><small>محصولات انتخابی</small></div></a>
              <a href="../products.php"><span>◈</span><div><strong>همه محصولات</strong><small>دیدن کاتالوگ کامل</small></div></a>
            </div>
          </section>
        </aside>
        <div class="dashboard-main">
          <section class="dashboard-card" id="orders">
            <div class="dash-card-head">
              <div><span class="eyebrow">سفارش‌های من</span><h2>درخواست‌های خرید</h2></div>
              <span class="cart-badge"><?= $orders_count ?> درخواست</span>
            </div>
            <?php if ($orders_count == 0): ?>
              <div class="panel-cart-empty">هنوز درخواست خریدی ثبت نکرده‌ای. بعد از ثبت سبد خرید، اینجا وضعیت آن را می‌بینی.</div>
            <?php else: ?>
              <div class="order-list">
                <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                  <?php
                  $status_class = 'pending';
                  if ($order['status'] == 'تأیید شد') {
                      $status_class = 'approved';
                  }
                  if ($order['status'] == 'لغو شد') {
                      $status_class = 'canceled';
                  }
                  ?>
                  <div class="order-card">
                    <div class="order-head">
                      <div>
                        <strong>درخواست #<?= $order['id'] ?></strong>
                        <span>بررسی موجودی و تأیید توسط فروشگاه</span>
                      </div>
                      <span class="order-status <?= $status_class ?>"><?= htmlspecialchars($order['status']) ?></span>
                    </div>
                    <div class="order-items">
                      <?php $items_result = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = " . (int) $order['id']); ?>
                      <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                        <div>
                          <span><?= htmlspecialchars($item['name']) ?><?= $item['size'] != '' ? ' · سایز ' . htmlspecialchars($item['size']) : '' ?> × <?= $item['quantity'] ?></span>
                          <b><?= number_format($item['price'] * $item['quantity']) ?> تومان</b>
                        </div>
                      <?php endwhile; ?>
                    </div>
                    <div class="order-total"><span>جمع کل</span><strong><?= number_format($order['total']) ?> تومان</strong></div>
                  </div>
                <?php endwhile; ?>
              </div>
            <?php endif; ?>
          </section>
        </div>
      </div>
    </div>
  </main>
  <?php include '../includes/footer.php'; ?>
</body>
</html>
