<?php
session_start();
include 'includes/db.php';
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$username = '';
$error = '';
if (isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if ($username == '' || $password == '') {
        $error = 'نام کاربری و رمز عبور را وارد کنید.';
    } else {
        $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'"));
        if ($user && $user['password'] == $password) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['user_phone'] = $user['phone'];
            $_SESSION['user_image'] = $user['image'];
            header('Location: index.php');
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
  <script src="store-assets/data.js" defer></script>
  <script src="store-assets/app.js" defer></script>
</head>
<body data-page="login">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <main class="store-main auth-page">
    <div class="auth-container">
      <form class="auth-card" method="post" action="login.php">
        <span class="eyebrow">خوش برگشتی</span>
        <h1>ورود به حساب</h1>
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
    </div>
  </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
