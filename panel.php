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
include 'includes/db.php';
$user_id = (int) $_SESSION['user_id'];
$name = $_SESSION['user_name'];
$username = $_SESSION['user_username'];
$user_phone = $_SESSION['user_phone'] ?? '';
$user_image = $_SESSION['user_image'];

$cart_items = array();
$cart_total = 0;
$cart_count = 0;
$cart_result = mysqli_query($conn, "SELECT cart.id, cart.quantity, cart.size, products.name, products.price, products.image FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = $user_id ORDER BY cart.id DESC");
while ($cart_row = mysqli_fetch_assoc($cart_result)) {
    $cart_items[] = $cart_row;
    $cart_total += $cart_row['price'] * $cart_row['quantity'];
    $cart_count += $cart_row['quantity'];
}

$orders = array();
$orders_result = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC");
while ($order_row = mysqli_fetch_assoc($orders_result)) {
    $orders[] = $order_row;
}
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
      <?php if (isset($_GET['ordered'])): ?>
        <div class="dashboard-alert success">درخواست خرید شما ثبت شد. پس از بررسی موجودی و تأیید، با شما تماس می‌گیریم.</div>
      <?php endif; ?>
      <div class="dashboard-head">
        <div>
          <span class="eyebrow">پنل کاربری</span>
          <h1>داشبورد من</h1>
          <p>خلاصه حساب، سبد خرید و درخواست‌های خریدت در یک نگاه.</p>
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

          <section class="dashboard-card cart-card" id="cart">
            <div class="dash-card-head">
              <div><span class="eyebrow">سبد خرید</span><h2>محصولات انتخابی تو</h2></div>
              <span class="cart-badge"><?= $cart_count ?> کالا</span>
            </div>
            <?php if (count($cart_items) == 0): ?>
              <div class="panel-cart-empty">سبد خریدت خالیه. از صفحه محصولات یکی انتخاب کن.</div>
            <?php else: ?>
              <div class="panel-cart-items">
                <?php foreach ($cart_items as $item): ?>
                  <div class="panel-cart-item">
                    <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                    <div class="panel-cart-info">
                      <strong><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                      <span><?= $item['size'] != '' ? 'سایز ' . htmlspecialchars($item['size'], ENT_QUOTES, 'UTF-8') . ' · ' : '' ?><?= $item['quantity'] ?> عدد</span>
                    </div>
                    <div class="panel-cart-qty">
                      <a href="cart.php?decrease=<?= $item['id'] ?>" aria-label="کم کردن تعداد">−</a>
                      <span><?= $item['quantity'] ?></span>
                      <a href="cart.php?increase=<?= $item['id'] ?>" aria-label="زیاد کردن تعداد">＋</a>
                    </div>
                    <b><?= number_format($item['price'] * $item['quantity']) ?> تومان</b>
                    <a class="panel-cart-remove" href="cart.php?remove=<?= $item['id'] ?>" aria-label="حذف <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">×</a>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <div class="panel-cart-foot">
              <div><span>جمع تقریبی</span><strong><?= number_format($cart_total) ?> تومان</strong></div>
              <div class="panel-cart-actions">
                <?php if ($cart_count > 0): ?>
                  <a class="button secondary" href="products.php">افزودن بیشتر</a>
                  <a class="button" href="cart.php?checkout=1">ثبت درخواست خرید <span aria-hidden="true">←</span></a>
                <?php else: ?>
                  <a class="button" href="products.php">مشاهده محصولات <span aria-hidden="true">←</span></a>
                <?php endif; ?>
              </div>
            </div>
          </section>

          <section class="dashboard-card" id="orders">
            <div class="dash-card-head">
              <div><span class="eyebrow">سفارش‌های من</span><h2>درخواست‌های خرید</h2></div>
              <span class="cart-badge"><?= count($orders) ?> درخواست</span>
            </div>
            <?php if (count($orders) == 0): ?>
              <div class="panel-cart-empty">هنوز درخواست خریدی ثبت نکرده‌ای. بعد از ثبت سبد خرید، اینجا وضعیت آن را می‌بینی.</div>
            <?php else: ?>
              <div class="order-list">
                <?php foreach ($orders as $order): ?>
                  <div class="order-card">
                    <div class="order-head">
                      <div>
                        <strong>درخواست #<?= $order['id'] ?></strong>
                        <span>بررسی موجودی و تأیید توسط فروشگاه</span>
                      </div>
                      <span class="order-status <?= $order['status'] == 'تأیید شد' ? 'approved' : ($order['status'] == 'لغو شد' ? 'canceled' : 'pending') ?>"><?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="order-items">
                      <?php $items_result = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = " . (int) $order['id']); ?>
                      <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                        <div>
                          <span><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?><?= $item['size'] != '' ? ' · سایز ' . htmlspecialchars($item['size'], ENT_QUOTES, 'UTF-8') : '' ?> × <?= $item['quantity'] ?></span>
                          <b><?= number_format($item['price'] * $item['quantity']) ?> تومان</b>
                        </div>
                      <?php endwhile; ?>
                    </div>
                    <div class="order-total"><span>جمع کل</span><strong><?= number_format($order['total']) ?> تومان</strong></div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </section>
        </div>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
