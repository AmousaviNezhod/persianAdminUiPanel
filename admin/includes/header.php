<?php
$self = basename($_SERVER['SCRIPT_NAME']);
$admin_name = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'مدیر';
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $title ?> | مدیریت Sport Shoes</title>
  <link rel="stylesheet" href="vendor/bootstrap.min.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <a class="admin-brand" href="index.php"><span class="brand-mark">S</span><span>SPORT SHOES<small>پنل مدیریت</small></span></a>
      <nav class="admin-nav">
        <a class="<?= $active == 'dashboard' ? 'active' : '' ?>" href="index.php"><span>▦</span> داشبورد</a>
        <a class="<?= $active == 'products' ? 'active' : '' ?>" href="products.php"><span>◈</span> محصولات</a>
        <a class="<?= $active == 'orders' ? 'active' : '' ?>" href="orders.php"><span>▤</span> سفارش‌ها</a>
        <a class="<?= $active == 'users' ? 'active' : '' ?>" href="users.php"><span>◉</span> کاربران</a>
        <a class="<?= $active == 'messages' ? 'active' : '' ?>" href="messages.php"><span>✉</span> پیام‌ها</a>
      </nav>
      <div class="admin-sidebar-foot">
        <a href="../index.php">مشاهده فروشگاه ↗</a>
        <a href="../logout.php">خروج از پنل</a>
      </div>
    </aside>
    <div class="admin-main">
      <header class="admin-topbar">
        <div><span class="admin-kicker">مدیریت فروشگاه</span><h1><?= $title ?></h1></div>
        <div class="admin-top-actions">
          <span class="admin-user"><span class="admin-avatar">م</span><?= htmlspecialchars($admin_name) ?></span>
          <a class="admin-store-link" href="../index.php">فروشگاه ↗</a>
        </div>
      </header>
      <main class="admin-content">
        <?php if (isset($message) && $message != '') { ?><div class="admin-alert success"><?= $message ?></div><?php } ?>
        <?php if (isset($error) && $error != '') { ?><div class="admin-alert error"><?= $error ?></div><?php } ?>
