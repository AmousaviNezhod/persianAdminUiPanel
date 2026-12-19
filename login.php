<?php
session_start();
include 'includes/db.php';
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin.php');
        exit;
    }
    if ($_SESSION['role'] == 'user') {
        header('Location: panel.php');
        exit;
    }
}
$username = '';
$error = '';
if (isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if ($username == '' || $password == '') {
        $error = 'نام کاربری و رمز عبور را وارد کنید.';
    } else {
        $admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admins WHERE username = '$username'"));
        if ($admin && $admin['password'] == $password) {
            $_SESSION['role'] = 'admin';
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: admin.php');
            exit;
        }
        $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'"));
        if ($user && $user['password'] == $password) {
            $_SESSION['role'] = 'user';
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['user_phone'] = $user['phone'];
            $_SESSION['user_image'] = $user['image'];
            header('Location: panel.php');
            exit;
        }
        $error = 'نام کاربری یا رمز عبور اشتباه است.';
    }
}
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ورود | Sport Shoes</title>
  <meta name="description" content="ورود به حساب کاربری Sport Shoes.">
  <link rel="stylesheet" href="store-assets/store.css">
</head>
<body class="auth-body">
  <main class="auth-standalone">
    <div class="auth-container">
      <form class="auth-card" method="post" action="login.php">
        <a class="auth-brand" href="index.php"><span class="brand-mark">S</span><span>Sport Shoes</span></a>
        <span class="eyebrow">ورود به فروشگاه</span>
        <h1>خوش برگشتی</h1>
        <p class="auth-sub">نام کاربری و رمز عبور خود را وارد کن.</p>
        <div class="form-field">
          <label for="login-username">نام کاربری</label>
          <input class="field" id="login-username" type="text" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" placeholder="نام کاربری" autocomplete="username" required autofocus>
        </div>
        <div class="form-field">
          <label for="login-password">رمز عبور</label>
          <input class="field" id="login-password" type="password" name="password" placeholder="رمز عبور" autocomplete="current-password" required>
        </div>
        <button class="button" type="submit">ورود به حساب <span aria-hidden="true">←</span></button>
        <?php if ($error != '') { ?>
          <p class="form-message error"><?= $error ?></p>
        <?php } ?>
        <p class="auth-switch">حساب کاربری نداری؟ <a href="register.php">ثبت‌نام کن</a></p>
      </form>
      <a class="auth-back" href="index.php">بازگشت به فروشگاه <span aria-hidden="true">←</span></a>
    </div>
  </main>
</body>
</html>
