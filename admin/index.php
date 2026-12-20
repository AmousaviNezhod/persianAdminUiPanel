<?php
session_start();
include '../includes/db.php';
if (!isset($_SESSION['role'])) {
    header('Location: ../login.php');
    exit;
}
if ($_SESSION['role'] == 'user') {
    header('Location: ../user/index.php');
    exit;
}
$product_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
$order_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$user_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$message_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM messages"))[0];
$low_stock_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products WHERE stock > 0 AND stock < 10"))[0];
$latest_orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC LIMIT 5");
$latest_products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 5");
$latest_messages = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC LIMIT 4");
$title = 'داشبورد';
$active = 'dashboard';
include 'includes/header.php';
?>

          <div class="admin-stats">
            <div class="admin-stat"><span class="admin-stat-icon">◈</span><div><span>محصولات</span><strong><?= $product_count ?></strong></div></div>
            <div class="admin-stat"><span class="admin-stat-icon green">◉</span><div><span>کاربران</span><strong><?= $user_count ?></strong></div></div>
            <div class="admin-stat"><span class="admin-stat-icon green">▤</span><div><span>سفارش‌ها</span><strong><?= $order_count ?></strong></div></div>
            <div class="admin-stat"><span class="admin-stat-icon blue">✉</span><div><span>پیام‌ها</span><strong><?= $message_count ?></strong></div></div>
            <div class="admin-stat"><span class="admin-stat-icon red">!</span><div><span>موجودی کم</span><strong><?= $low_stock_count ?></strong></div></div>
          </div>
          <section class="admin-card admin-orders-preview">
            <div class="admin-card-head">
              <div><h2>آخرین درخواست‌های خرید</h2><p>سفارش‌های ثبت‌شده کاربران برای بررسی و تماس.</p></div>
              <a class="admin-btn ghost" href="orders.php">همه سفارش‌ها</a>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead><tr><th>سفارش</th><th>مشتری</th><th>تلفن</th><th>مبلغ</th><th>وضعیت</th></tr></thead>
                <tbody>
                  <?php while ($order = mysqli_fetch_assoc($latest_orders)) { ?>
                    <?php
                    $status_class = 'wait';
                    if ($order['status'] == 'تأیید شد') {
                        $status_class = 'ok';
                    }
                    if ($order['status'] == 'لغو شد') {
                        $status_class = 'off';
                    }
                    ?>
                    <tr>
                      <td>#<?= $order['id'] ?></td>
                      <td><?= htmlspecialchars($order['name']) ?></td>
                      <td><?= htmlspecialchars($order['phone']) ?></td>
                      <td><?= number_format($order['total']) ?> تومان</td>
                      <td><span class="admin-badge <?= $status_class ?>"><?= htmlspecialchars($order['status']) ?></span></td>
                    </tr>
                  <?php } ?>
                  <?php if (mysqli_num_rows($latest_orders) == 0) { ?><tr><td colspan="5" class="admin-empty">هنوز درخواست خریدی ثبت نشده است.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>
          <div class="admin-grid">
            <section class="admin-card">
              <div class="admin-card-head">
                <div><h2>آخرین محصولات</h2><p>محصولاتی که تازه‌تر در کاتالوگ ثبت شده‌اند.</p></div>
                <a class="admin-btn ghost" href="products.php">مدیریت محصولات</a>
              </div>
              <div class="admin-table-wrap">
                <table class="admin-table">
                  <thead><tr><th>محصول</th><th>دسته</th><th>قیمت</th><th>موجودی</th></tr></thead>
                  <tbody>
                    <?php while ($product = mysqli_fetch_assoc($latest_products)) { ?>
                      <tr>
                        <td><div class="admin-product"><img src="<?= htmlspecialchars($product['image']) ?>" alt=""><span><?= htmlspecialchars($product['name']) ?></span></div></td>
                        <td><?= htmlspecialchars($product['category']) ?></td>
                        <td><?= htmlspecialchars($product['price_label']) ?></td>
                        <td><span class="admin-badge <?= $product['stock'] > 0 ? 'ok' : 'off' ?>"><?= $product['stock'] > 0 ? $product['stock'] . ' جفت' : 'ناموجود' ?></span></td>
                      </tr>
                    <?php } ?>
                    <?php if (mysqli_num_rows($latest_products) == 0) { ?><tr><td colspan="4" class="admin-empty">هنوز محصولی ثبت نشده است.</td></tr><?php } ?>
                  </tbody>
                </table>
              </div>
            </section>
            <section class="admin-card">
              <div class="admin-card-head">
                <div><h2>آخرین پیام‌ها</h2><p>پیام‌های دریافت‌شده از فرم تماس.</p></div>
                <a class="admin-btn ghost" href="messages.php">همه پیام‌ها</a>
              </div>
              <div class="admin-message-list">
                <?php while ($item = mysqli_fetch_assoc($latest_messages)) { ?>
                  <div class="admin-message-item">
                    <div><strong><?= htmlspecialchars($item['name']) ?></strong><span><?= htmlspecialchars($item['subject']) ?></span></div>
                    <p><?= htmlspecialchars($item['message']) ?></p>
                  </div>
                <?php } ?>
                <?php if (mysqli_num_rows($latest_messages) == 0) { ?><div class="admin-empty">هنوز پیامی دریافت نشده است.</div><?php } ?>
              </div>
            </section>
          </div>

<?php include 'includes/footer.php'; ?>
