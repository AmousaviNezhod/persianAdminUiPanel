<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}
if ($_SESSION['role'] == 'user') {
    header('Location: panel.php');
    exit;
}
if ($_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

$error = '';
$message = '';

$page = isset($_POST['page']) ? $_POST['page'] : (isset($_GET['page']) ? $_GET['page'] : 'dashboard');
if (!in_array($page, array('dashboard', 'products', 'orders', 'users', 'messages'))) {
    $page = 'dashboard';
}

if (isset($_POST['save_product'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $brand = trim($_POST['brand']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $old_price = trim($_POST['old_price']);
    $stock = trim($_POST['stock']);
    $tag = trim($_POST['tag']);
    $image = trim($_POST['image']);
    $color = trim($_POST['color']);
    $sizes = trim($_POST['sizes']);
    $description = trim($_POST['description']);
    if ($name == '' || $price == '' || $image == '' || $description == '') {
        $error = 'نام، قیمت، لینک تصویر و توضیحات را کامل کنید.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'قیمت باید یک عدد بزرگ‌تر از صفر باشد.';
    } elseif ($old_price != '' && (!is_numeric($old_price) || $old_price < 0)) {
        $error = 'قیمت قبلی باید یک عدد معتبر باشد.';
    } else {
        $price = (int) $price;
        if ($old_price == '') {
            $old_price_value = 'NULL';
            $old_price_label_value = 'NULL';
        } else {
            $old_price = (int) $old_price;
            $old_price_value = $old_price;
            $old_price_label_value = "'" . number_format($old_price) . " تومان'";
        }
        $stock = (int) $stock;
        if ($stock < 0) {
            $stock = 0;
        }
        $price_label = number_format($price) . ' تومان';
        if ($brand == '') {
            $brand = 'Sport Shoes';
        }
        if ($color == '') {
            $color = 'مشکی';
        }
        if ($sizes == '') {
            $sizes = '40,41,42,43';
        }
        if ($tag == '') {
            $tag = $stock > 0 ? 'موجود' : 'ناموجود';
        }
        if ($id == '') {
            $slug = 'shoe-' . time();
            mysqli_query($conn, "INSERT INTO products (slug, name, brand, category, price, old_price, price_label, old_price_label, stock, tag, image, color, sizes, description) VALUES ('$slug', '$name', '$brand', '$category', $price, $old_price_value, '$price_label', $old_price_label_value, $stock, '$tag', '$image', '$color', '$sizes', '$description')");
            $message = 'محصول جدید اضافه شد.';
        } else {
            $id = (int) $id;
            mysqli_query($conn, "UPDATE products SET name='$name', brand='$brand', category='$category', price=$price, old_price=$old_price_value, price_label='$price_label', old_price_label=$old_price_label_value, stock=$stock, tag='$tag', image='$image', color='$color', sizes='$sizes', description='$description' WHERE id=$id");
            $message = 'محصول با موفقیت ویرایش شد.';
        }
    }
}

if (isset($_POST['save_user'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $image = trim($_POST['image']);
    if ($image == '') {
        $image = 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=300&q=80';
    }
    if ($name == '' || $username == '' || $phone == '') {
        $error = 'نام، نام کاربری و شماره تلفن کاربر را کامل کنید.';
    } elseif (!preg_match('/^09[0-9]{9}$/', $phone)) {
        $error = 'شماره تلفن کاربر باید ۱۱ رقم و با ۰۹ شروع شود.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' AND id != " . (int) $id);
        if (mysqli_num_rows($check) > 0) {
            $error = 'این نام کاربری قبلاً برای کاربر دیگری ثبت شده است.';
        } elseif ($id == '') {
            if (strlen($password) < 6) {
                $error = 'رمز عبور کاربر جدید باید حداقل ۶ کاراکتر باشد.';
            } else {
                mysqli_query($conn, "INSERT INTO users (name, username, phone, password, image) VALUES ('$name', '$username', '$phone', '$password', '$image')");
                $message = 'کاربر جدید اضافه شد.';
            }
        } else {
            $id = (int) $id;
            if ($password == '') {
                mysqli_query($conn, "UPDATE users SET name='$name', username='$username', phone='$phone', image='$image' WHERE id=$id");
                $message = 'اطلاعات کاربر ویرایش شد.';
            } elseif (strlen($password) < 6) {
                $error = 'رمز عبور باید حداقل ۶ کاراکتر باشد.';
            } else {
                mysqli_query($conn, "UPDATE users SET name='$name', username='$username', phone='$phone', password='$password', image='$image' WHERE id=$id");
                $message = 'اطلاعات کاربر ویرایش شد.';
            }
        }
    }
}

if (isset($_POST['toggle_slider'])) {
    $product_id = (int) $_POST['product_id'];
    $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id"));
    if (!$product) {
        $error = 'محصول پیدا نشد.';
    } else {
        $exists = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM slider WHERE product_id = $product_id"));
        if ($exists) {
            mysqli_query($conn, "DELETE FROM slider WHERE product_id = $product_id");
            $message = 'محصول از اسلایدر حذف شد.';
        } else {
            $count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM slider"));
            if ($count['total'] >= 5) {
                $error = 'حداکثر ۵ محصول می‌تواند در اسلایدر باشد.';
            } else {
                mysqli_query($conn, "INSERT INTO slider (product_id) VALUES ($product_id)");
                $message = 'محصول به اسلایدر اضافه شد.';
            }
        }
    }
}

if (isset($_POST['delete_type'])) {
    $delete_type = $_POST['delete_type'];
    $delete_id = (int) $_POST['delete_id'];
    if ($delete_type == 'product') {
        mysqli_query($conn, "DELETE FROM slider WHERE product_id = $delete_id");
        mysqli_query($conn, "DELETE FROM products WHERE id = $delete_id");
        $message = 'محصول حذف شد.';
    }
    if ($delete_type == 'user') {
        mysqli_query($conn, "DELETE FROM users WHERE id = $delete_id");
        $message = 'کاربر حذف شد.';
    }
    if ($delete_type == 'message') {
        mysqli_query($conn, "DELETE FROM messages WHERE id = $delete_id");
        $message = 'پیام حذف شد.';
    }
}

if (isset($_POST['order_status'])) {
    $order_id = (int) $_POST['order_id'];
    $status = $_POST['status'];
    if ($order_id > 0 && in_array($status, array('در انتظار بررسی', 'تأیید شد', 'لغو شد'))) {
        mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$order_id");
        $message = 'وضعیت سفارش به‌روز شد.';
    }
}

$product_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"));
$order_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"));
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"));
$message_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM messages"));
$low_stock_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE stock > 0 AND stock < 10"));

$categories = array();
$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id");
while ($category_row = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $category_row;
}

$products = array();
$product_query = "SELECT * FROM products";
if (isset($_GET['q']) && trim($_GET['q']) != '') {
    $q = trim($_GET['q']);
    $product_query .= " WHERE name LIKE '%$q%' OR brand LIKE '%$q%'";
}
$product_query .= " ORDER BY id DESC";
$products_result = mysqli_query($conn, $product_query);
while ($product_row = mysqli_fetch_assoc($products_result)) {
    $products[] = $product_row;
}

$users = array();
$users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
while ($user_row = mysqli_fetch_assoc($users_result)) {
    $users[] = $user_row;
}

$messages = array();
$messages_result = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
while ($message_row = mysqli_fetch_assoc($messages_result)) {
    $messages[] = $message_row;
}

$orders = array();
$orders_result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
while ($order_row = mysqli_fetch_assoc($orders_result)) {
    $orders[] = $order_row;
}

$slider_products = array();
$slider_ids = array();
$slider_result = mysqli_query($conn, "SELECT products.* FROM slider JOIN products ON slider.product_id = products.id ORDER BY products.id");
while ($slider_row = mysqli_fetch_assoc($slider_result)) {
    $slider_products[] = $slider_row;
    $slider_ids[] = $slider_row['id'];
}

$titles = array('dashboard' => 'داشبورد', 'products' => 'مدیریت محصولات', 'orders' => 'مدیریت سفارش‌ها', 'users' => 'مدیریت کاربران', 'messages' => 'پیام‌های کاربران');
$title = $titles[$page];
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $title ?> | مدیریت Sport Shoes</title>
  <link rel="stylesheet" href="admin/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="admin/admin.css">
</head>
<body class="admin-body">
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <a class="admin-brand" href="admin.php"><span class="brand-mark">S</span><span>SPORT SHOES<small>پنل مدیریت</small></span></a>
      <nav class="admin-nav">
        <a class="<?= $page == 'dashboard' ? 'active' : '' ?>" href="admin.php"><span>▦</span> داشبورد</a>
        <a class="<?= $page == 'products' ? 'active' : '' ?>" href="admin.php?page=products"><span>◈</span> محصولات</a>
        <a class="<?= $page == 'orders' ? 'active' : '' ?>" href="admin.php?page=orders"><span>▤</span> سفارش‌ها</a>
        <a class="<?= $page == 'users' ? 'active' : '' ?>" href="admin.php?page=users"><span>◉</span> کاربران</a>
        <a class="<?= $page == 'messages' ? 'active' : '' ?>" href="admin.php?page=messages"><span>✉</span> پیام‌ها</a>
      </nav>
      <div class="admin-sidebar-foot">
        <a href="index.php">مشاهده فروشگاه ↗</a>
        <a href="logout.php">خروج از پنل</a>
      </div>
    </aside>
    <div class="admin-main">
      <header class="admin-topbar">
        <div><span class="admin-kicker">مدیریت فروشگاه</span><h1><?= $title ?></h1></div>
        <div class="admin-top-actions">
          <span class="admin-user"><span class="admin-avatar">م</span><?= htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8') ?></span>
          <a class="admin-store-link" href="index.php">فروشگاه ↗</a>
        </div>
      </header>
      <main class="admin-content">
        <?php if ($message != '') { ?><div class="admin-alert success"><?= $message ?></div><?php } ?>
        <?php if ($error != '') { ?><div class="admin-alert error"><?= $error ?></div><?php } ?>

        <?php if ($page == 'dashboard') { ?>
          <div class="admin-stats">
            <div class="admin-stat"><span class="admin-stat-icon">◈</span><div><span>محصولات</span><strong><?= $product_count['total'] ?></strong></div></div>
            <div class="admin-stat"><span class="admin-stat-icon green">◉</span><div><span>کاربران</span><strong><?= $user_count['total'] ?></strong></div></div>
            <div class="admin-stat"><span class="admin-stat-icon green">▤</span><div><span>سفارش‌ها</span><strong><?= $order_count['total'] ?></strong></div></div>
            <div class="admin-stat"><span class="admin-stat-icon blue">✉</span><div><span>پیام‌ها</span><strong><?= $message_count['total'] ?></strong></div></div>
            <div class="admin-stat"><span class="admin-stat-icon red">!</span><div><span>موجودی کم</span><strong><?= $low_stock_count['total'] ?></strong></div></div>
          </div>
          <section class="admin-card admin-orders-preview">
            <div class="admin-card-head">
              <div><h2>آخرین درخواست‌های خرید</h2><p>سفارش‌های ثبت‌شده کاربران برای بررسی و تماس.</p></div>
              <a class="admin-btn ghost" href="admin.php?page=orders">همه سفارش‌ها</a>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead><tr><th>سفارش</th><th>مشتری</th><th>تلفن</th><th>مبلغ</th><th>وضعیت</th></tr></thead>
                <tbody>
                  <?php foreach (array_slice($orders, 0, 5) as $order) { ?>
                    <tr>
                      <td>#<?= $order['id'] ?></td>
                      <td><?= htmlspecialchars($order['name'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= number_format($order['total']) ?> تومان</td>
                      <td><span class="admin-badge <?= $order['status'] == 'تأیید شد' ? 'ok' : ($order['status'] == 'لغو شد' ? 'off' : 'wait') ?>"><?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    </tr>
                  <?php } ?>
                  <?php if (count($orders) == 0) { ?><tr><td colspan="5" class="admin-empty">هنوز درخواست خریدی ثبت نشده است.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>
          <div class="admin-grid">
            <section class="admin-card">
              <div class="admin-card-head">
                <div><h2>آخرین محصولات</h2><p>محصولاتی که تازه‌تر در کاتالوگ ثبت شده‌اند.</p></div>
                <a class="admin-btn ghost" href="admin.php?page=products">مدیریت محصولات</a>
              </div>
              <div class="admin-table-wrap">
                <table class="admin-table">
                  <thead><tr><th>محصول</th><th>دسته</th><th>قیمت</th><th>موجودی</th></tr></thead>
                  <tbody>
                    <?php foreach (array_slice($products, 0, 5) as $product) { ?>
                      <tr>
                        <td><div class="admin-product"><img src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""><span><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></span></div></td>
                        <td><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($product['price_label'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="admin-badge <?= $product['stock'] > 0 ? 'ok' : 'off' ?>"><?= $product['stock'] > 0 ? $product['stock'] . ' جفت' : 'ناموجود' ?></span></td>
                      </tr>
                    <?php } ?>
                    <?php if (count($products) == 0) { ?><tr><td colspan="4" class="admin-empty">هنوز محصولی ثبت نشده است.</td></tr><?php } ?>
                  </tbody>
                </table>
              </div>
            </section>
            <section class="admin-card">
              <div class="admin-card-head">
                <div><h2>آخرین پیام‌ها</h2><p>پیام‌های دریافت‌شده از فرم تماس.</p></div>
                <a class="admin-btn ghost" href="admin.php?page=messages">همه پیام‌ها</a>
              </div>
              <div class="admin-message-list">
                <?php foreach (array_slice($messages, 0, 4) as $item) { ?>
                  <div class="admin-message-item">
                    <div><strong><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></strong><span><?= htmlspecialchars($item['subject'], ENT_QUOTES, 'UTF-8') ?></span></div>
                    <p><?= htmlspecialchars($item['message'], ENT_QUOTES, 'UTF-8') ?></p>
                  </div>
                <?php } ?>
                <?php if (count($messages) == 0) { ?><div class="admin-empty">هنوز پیامی دریافت نشده است.</div><?php } ?>
              </div>
            </section>
          </div>
        <?php } ?>

        <?php if ($page == 'products') { ?>
          <section class="admin-card">
            <div class="admin-card-head">
              <div><h2>کاتالوگ محصولات</h2><p><?= count($products) ?> محصول نمایش داده می‌شود.</p></div>
              <div class="admin-tools">
                <form class="admin-search" method="get" action="admin.php">
                  <input type="hidden" name="page" value="products">
                  <input type="search" name="q" value="<?= isset($q) ? htmlspecialchars($q, ENT_QUOTES, 'UTF-8') : '' ?>" placeholder="جست‌وجوی نام یا برند...">
                  <button class="admin-btn ghost" type="submit">جست‌وجو</button>
                </form>
                <button class="admin-btn primary" type="button" data-new-product>＋ محصول جدید</button>
              </div>
            </div>
            <div class="admin-slider-box">
              <div class="admin-slider-head"><strong>محصولات اسلایدر</strong><span><?= count($slider_products) ?> از ۵ محصول</span></div>
              <div class="admin-slider-list">
                <?php foreach ($slider_products as $slider_product) { ?>
                  <span><?= htmlspecialchars($slider_product['name'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php } ?>
                <?php if (count($slider_products) == 0) { ?><small>هنوز محصولی برای اسلایدر انتخاب نشده است.</small><?php } ?>
              </div>
              <p>از ستون «اسلایدر» محصولات را انتخاب یا حذف کن. حداکثر ۵ محصول.</p>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead><tr><th>محصول</th><th>دسته</th><th>قیمت</th><th>موجودی</th><th>وضعیت</th><th>اسلایدر</th><th>عملیات</th></tr></thead>
                <tbody>
                  <?php foreach ($products as $product) { ?>
                    <tr>
                      <td><div class="admin-product"><img src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""><span><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?><small><?= htmlspecialchars($product['brand'], ENT_QUOTES, 'UTF-8') ?></small></span></div></td>
                      <td><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($product['price_label'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= $product['stock'] ?></td>
                      <td><span class="admin-badge <?= $product['stock'] > 0 ? 'ok' : 'off' ?>"><?= $product['stock'] > 0 ? 'فعال' : 'ناموجود' ?></span></td>
                      <td>
                        <form method="post" action="admin.php" class="admin-slider-form">
                          <input type="hidden" name="page" value="products">
                          <input type="hidden" name="toggle_slider" value="1">
                          <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                          <?php if (in_array($product['id'], $slider_ids)): ?>
                            <button class="admin-btn small danger" type="submit">حذف از اسلایدر</button>
                          <?php elseif (count($slider_products) >= 5): ?>
                            <button class="admin-btn small" type="button" disabled>ظرفیت پر است</button>
                          <?php else: ?>
                            <button class="admin-btn small" type="submit">افزودن به اسلایدر</button>
                          <?php endif; ?>
                        </form>
                      </td>
                      <td>
                        <div class="admin-actions">
                          <button class="admin-btn small" type="button" data-edit-product="<?= $product['id'] ?>">ویرایش</button>
                          <button class="admin-btn small danger" type="button" data-delete-type="product" data-delete-id="<?= $product['id'] ?>" data-delete-name="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">حذف</button>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                  <?php if (count($products) == 0) { ?><tr><td colspan="7" class="admin-empty">محصولی پیدا نشد.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php } ?>

        <?php if ($page == 'users') { ?>
          <section class="admin-card">
            <div class="admin-card-head">
              <div><h2>کاربران فروشگاه</h2><p><?= count($users) ?> کاربر ثبت شده است.</p></div>
              <button class="admin-btn primary" type="button" data-new-user>＋ کاربر جدید</button>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead><tr><th>کاربر</th><th>نام کاربری</th><th>شماره تلفن</th><th>عملیات</th></tr></thead>
                <tbody>
                  <?php foreach ($users as $user) { ?>
                    <tr>
                      <td><div class="admin-product"><img class="round" src="<?= htmlspecialchars($user['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""><span><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></span></div></td>
                      <td><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($user['phone'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td>
                        <div class="admin-actions">
                          <button class="admin-btn small" type="button" data-edit-user="<?= $user['id'] ?>">ویرایش</button>
                          <button class="admin-btn small danger" type="button" data-delete-type="user" data-delete-id="<?= $user['id'] ?>" data-delete-name="<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>">حذف</button>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                  <?php if (count($users) == 0) { ?><tr><td colspan="4" class="admin-empty">هنوز کاربری ثبت نشده است.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php } ?>

        <?php if ($page == 'orders') { ?>
          <section class="admin-card">
            <div class="admin-card-head">
              <div><h2>سفارش‌ها و درخواست‌های خرید</h2><p><?= count($orders) ?> درخواست ثبت شده است. بعد از بررسی موجودی، وضعیت را تغییر بده.</p></div>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead><tr><th>سفارش</th><th>مشتری</th><th>محصولات</th><th>مبلغ</th><th>وضعیت</th><th>تغییر وضعیت</th></tr></thead>
                <tbody>
                  <?php foreach ($orders as $order) { ?>
                    <tr>
                      <td>#<?= $order['id'] ?></td>
                      <td><div class="admin-sender"><strong><?= htmlspecialchars($order['name'], ENT_QUOTES, 'UTF-8') ?></strong><span><?= htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8') ?></span></div></td>
                      <td>
                        <div class="admin-order-items">
                          <?php $order_items_result = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = " . (int) $order['id']); ?>
                          <?php while ($order_item = mysqli_fetch_assoc($order_items_result)) { ?>
                            <div><span><?= htmlspecialchars($order_item['name'], ENT_QUOTES, 'UTF-8') ?><?= $order_item['size'] != '' ? ' · سایز ' . htmlspecialchars($order_item['size'], ENT_QUOTES, 'UTF-8') : '' ?> × <?= $order_item['quantity'] ?></span><b><?= number_format($order_item['price'] * $order_item['quantity']) ?> تومان</b></div>
                          <?php } ?>
                        </div>
                      </td>
                      <td><?= number_format($order['total']) ?> تومان</td>
                      <td><span class="admin-badge <?= $order['status'] == 'تأیید شد' ? 'ok' : ($order['status'] == 'لغو شد' ? 'off' : 'wait') ?>"><?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                      <td>
                        <form class="admin-status-form" method="post" action="admin.php">
                          <input type="hidden" name="page" value="orders">
                          <input type="hidden" name="order_status" value="1">
                          <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                          <select name="status" class="form-select form-select-sm">
                            <?php foreach (array('در انتظار بررسی', 'تأیید شد', 'لغو شد') as $status_option) { ?>
                              <option value="<?= $status_option ?>"<?= $order['status'] == $status_option ? ' selected' : '' ?>><?= $status_option ?></option>
                            <?php } ?>
                          </select>
                          <button class="admin-btn small primary" type="submit">ثبت</button>
                        </form>
                      </td>
                    </tr>
                  <?php } ?>
                  <?php if (count($orders) == 0) { ?><tr><td colspan="6" class="admin-empty">هنوز سفارشی ثبت نشده است.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php } ?>

        <?php if ($page == 'messages') { ?>
          <section class="admin-card">
            <div class="admin-card-head">
              <div><h2>پیام‌های تماس</h2><p><?= count($messages) ?> پیام دریافت شده است.</p></div>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead><tr><th>فرستنده</th><th>موضوع</th><th>پیام</th><th>عملیات</th></tr></thead>
                <tbody>
                  <?php foreach ($messages as $item) { ?>
                    <tr>
                      <td><div class="admin-sender"><strong><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></strong><span><?= htmlspecialchars($item['email'], ENT_QUOTES, 'UTF-8') ?></span><span><?= htmlspecialchars($item['phone'], ENT_QUOTES, 'UTF-8') ?></span></div></td>
                      <td><?= htmlspecialchars($item['subject'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td class="admin-message-text"><?= htmlspecialchars($item['message'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><button class="admin-btn small danger" type="button" data-delete-type="message" data-delete-id="<?= $item['id'] ?>" data-delete-name="پیام <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">حذف</button></td>
                    </tr>
                  <?php } ?>
                  <?php if (count($messages) == 0) { ?><tr><td colspan="4" class="admin-empty">هنوز پیامی دریافت نشده است.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php } ?>
      </main>
    </div>
  </div>

  <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content admin-modal">
        <div class="modal-header"><h2 class="modal-title" id="productModalTitle">محصول جدید</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button></div>
        <form method="post" action="admin.php">
          <input type="hidden" name="save_product" value="1">
          <input type="hidden" name="page" value="products">
          <input type="hidden" name="id" id="product-id">
          <div class="modal-body">
            <div class="admin-form-grid">
              <label>نام محصول<input class="form-control" type="text" name="name" id="product-name" required></label>
              <label>برند<input class="form-control" type="text" name="brand" id="product-brand"></label>
              <label>دسته‌بندی<select class="form-select" name="category" id="product-category">
                <?php foreach ($categories as $category_item) { ?><option value="<?= htmlspecialchars($category_item['name'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($category_item['name'], ENT_QUOTES, 'UTF-8') ?></option><?php } ?>
              </select></label>
              <label>قیمت (تومان)<input class="form-control ltr" type="number" name="price" id="product-price" min="1" required></label>
              <label>قیمت قبلی (اختیاری)<input class="form-control ltr" type="number" name="old_price" id="product-old-price" min="0"></label>
              <label>موجودی<input class="form-control ltr" type="number" name="stock" id="product-stock" min="0"></label>
              <label>برچسب<input class="form-control" type="text" name="tag" id="product-tag" placeholder="مثلاً پرفروش"></label>
              <label>رنگ<input class="form-control" type="text" name="color" id="product-color"></label>
              <label class="full">لینک تصویر<input class="form-control ltr" type="text" name="image" id="product-image" required></label>
              <label>سایزها (با ویرگول)<input class="form-control ltr" type="text" name="sizes" id="product-sizes" placeholder="40,41,42,43"></label>
              <label class="full">توضیحات<textarea class="form-control" name="description" id="product-description" rows="3" required></textarea></label>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="admin-btn ghost" data-bs-dismiss="modal">انصراف</button><button type="submit" class="admin-btn primary">ذخیره محصول</button></div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content admin-modal">
        <div class="modal-header"><h2 class="modal-title" id="userModalTitle">کاربر جدید</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button></div>
        <form method="post" action="admin.php">
          <input type="hidden" name="save_user" value="1">
          <input type="hidden" name="page" value="users">
          <input type="hidden" name="id" id="user-id">
          <div class="modal-body">
            <div class="admin-form-grid">
              <label>نام و نام خانوادگی<input class="form-control" type="text" name="name" id="user-name" required></label>
              <label>نام کاربری<input class="form-control ltr" type="text" name="username" id="user-username" required></label>
              <label>شماره تلفن<input class="form-control ltr" type="tel" name="phone" id="user-phone" placeholder="09121234567" required></label>
              <label>رمز عبور<input class="form-control ltr" type="password" name="password" id="user-password" autocomplete="new-password"></label>
              <label class="full">لینک عکس پروفایل<input class="form-control ltr" type="text" name="image" id="user-image"></label>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="admin-btn ghost" data-bs-dismiss="modal">انصراف</button><button type="submit" class="admin-btn primary">ذخیره کاربر</button></div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content admin-modal">
        <div class="modal-header"><h2 class="modal-title">تأیید حذف</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button></div>
        <form method="post" action="admin.php">
          <input type="hidden" name="page" value="<?= $page ?>">
          <input type="hidden" name="delete_type" id="delete-type">
          <input type="hidden" name="delete_id" id="delete-id">
          <div class="modal-body"><p class="admin-delete-text">آیا از حذف <strong id="delete-name"></strong> مطمئن هستید؟ این کار قابل برگشت نیست.</p></div>
          <div class="modal-footer"><button type="button" class="admin-btn ghost" data-bs-dismiss="modal">انصراف</button><button type="submit" class="admin-btn danger">حذف</button></div>
        </form>
      </div>
    </div>
  </div>

  <script src="admin/vendor/bootstrap.bundle.min.js"></script>
  <script>
    const adminProducts = <?= json_encode(array_values($products), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    const adminUsers = <?= json_encode(array_values($users), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    const productModal = new bootstrap.Modal(document.getElementById('productModal'));
    const userModal = new bootstrap.Modal(document.getElementById('userModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    function openProduct() {
      document.getElementById('product-id').value = '';
      document.getElementById('productModalTitle').textContent = 'محصول جدید';
      document.getElementById('product-name').value = '';
      document.getElementById('product-brand').value = '';
      document.getElementById('product-category').selectedIndex = 0;
      document.getElementById('product-price').value = '';
      document.getElementById('product-old-price').value = '';
      document.getElementById('product-stock').value = '10';
      document.getElementById('product-tag').value = 'موجود';
      document.getElementById('product-color').value = 'مشکی';
      document.getElementById('product-image').value = '';
      document.getElementById('product-sizes').value = '40,41,42,43';
      document.getElementById('product-description').value = '';
      productModal.show();
    }

    function editProduct(id) {
      const product = adminProducts.find(function (item) { return Number(item.id) === Number(id); });
      if (!product) return;
      document.getElementById('product-id').value = product.id;
      document.getElementById('productModalTitle').textContent = 'ویرایش محصول';
      document.getElementById('product-name').value = product.name;
      document.getElementById('product-brand').value = product.brand;
      document.getElementById('product-category').value = product.category;
      document.getElementById('product-price').value = product.price;
      document.getElementById('product-old-price').value = product.old_price || '';
      document.getElementById('product-stock').value = product.stock;
      document.getElementById('product-tag').value = product.tag || '';
      document.getElementById('product-color').value = product.color || '';
      document.getElementById('product-image').value = product.image;
      document.getElementById('product-sizes').value = product.sizes || '';
      document.getElementById('product-description').value = product.description;
      productModal.show();
    }

    function openUser() {
      document.getElementById('user-id').value = '';
      document.getElementById('userModalTitle').textContent = 'کاربر جدید';
      document.getElementById('user-name').value = '';
      document.getElementById('user-username').value = '';
      document.getElementById('user-phone').value = '';
      document.getElementById('user-password').value = '';
      document.getElementById('user-password').required = true;
      document.getElementById('user-image').value = '';
      userModal.show();
    }

    function editUser(id) {
      const user = adminUsers.find(function (item) { return Number(item.id) === Number(id); });
      if (!user) return;
      document.getElementById('user-id').value = user.id;
      document.getElementById('userModalTitle').textContent = 'ویرایش کاربر';
      document.getElementById('user-name').value = user.name;
      document.getElementById('user-username').value = user.username;
      document.getElementById('user-phone').value = user.phone;
      document.getElementById('user-password').value = '';
      document.getElementById('user-password').required = false;
      document.getElementById('user-image').value = user.image;
      userModal.show();
    }

    document.querySelectorAll('[data-new-product]').forEach(function (button) { button.addEventListener('click', openProduct); });
    document.querySelectorAll('[data-edit-product]').forEach(function (button) { button.addEventListener('click', function () { editProduct(button.dataset.editProduct); }); });
    document.querySelectorAll('[data-new-user]').forEach(function (button) { button.addEventListener('click', openUser); });
    document.querySelectorAll('[data-edit-user]').forEach(function (button) { button.addEventListener('click', function () { editUser(button.dataset.editUser); }); });
    document.querySelectorAll('[data-delete-type]').forEach(function (button) {
      button.addEventListener('click', function () {
        document.getElementById('delete-type').value = button.dataset.deleteType;
        document.getElementById('delete-id').value = button.dataset.deleteId;
        document.getElementById('delete-name').textContent = button.dataset.deleteName;
        deleteModal.show();
      });
    });
  </script>
</body>
</html>
