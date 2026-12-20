<?php
session_start();
include 'includes/db.php';
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin/index.php');
        exit;
    }
    header('Location: user/index.php');
    exit;
}
$name = '';
$username = '';
$phone = '';
$image = '';
$error = '';
if (isset($_POST['username'])) {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $image = trim($_POST['image']);
    if ($name == '' || $username == '' || $phone == '' || $password == '') {
        $error = 'لطفاً فیلدهای ضروری را کامل کنید.';
    } elseif (!preg_match('/^09[0-9]{9}$/', $phone)) {
        $error = 'شماره تلفن باید ۱۱ رقم و با ۰۹ شروع شود.';
    } elseif (strlen($password) < 6) {
        $error = 'رمز عبور باید حداقل ۶ کاراکتر باشد.';
    } elseif ($password != $confirm) {
        $error = 'تکرار رمز عبور درست نیست.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'این نام کاربری قبلاً ثبت شده است.';
        } else {
            if ($image == '') {
                $image = 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=300&q=80';
            }
            mysqli_query($conn, "INSERT INTO users (name, username, phone, password, image) VALUES ('$name', '$username', '$phone', '$password', '$image')");
            $_SESSION['role'] = 'user';
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['user_name'] = $name;
            $_SESSION['user_username'] = $username;
            $_SESSION['user_phone'] = $phone;
            $_SESSION['user_image'] = $image;
            header('Location: user/index.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ثبت‌نام | Sport Shoes</title>
  <meta name="description" content="ساخت حساب کاربری در Sport Shoes.">
  <link rel="stylesheet" href="store-assets/store.css">
</head>
<body class="auth-body">
  <main class="auth-standalone">
    <div class="auth-container auth-container-wide">
      <form class="auth-card" method="post" action="register.php">
        <a class="auth-brand" href="index.php"><span class="brand-mark">S</span><span>Sport Shoes</span></a>
        <span class="eyebrow">عضویت در فروشگاه</span>
        <h1>ساخت حساب جدید</h1>
        <p class="auth-sub">فیلدهای ستاره‌دار ضروری‌اند.</p>
        <div class="auth-grid">
          <div class="form-field">
            <label for="register-name">نام و نام خانوادگی *</label>
            <input class="field" id="register-name" type="text" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="نام شما" autocomplete="name" required minlength="3" autofocus>
          </div>
          <div class="form-field">
            <label for="register-username">نام کاربری *</label>
            <input class="field" id="register-username" type="text" name="username" value="<?= htmlspecialchars($username) ?>" placeholder="مثلاً amir" autocomplete="username" required minlength="3">
          </div>
          <div class="form-field">
            <label for="register-phone">شماره تلفن *</label>
            <input class="field" id="register-phone" type="tel" name="phone" value="<?= htmlspecialchars($phone) ?>" placeholder="09121234567" pattern="09[0-9]{9}" autocomplete="tel" required>
          </div>
          <div class="form-field">
            <label for="register-password">رمز عبور *</label>
            <input class="field" id="register-password" type="password" name="password" placeholder="حداقل ۶ کاراکتر" autocomplete="new-password" required minlength="6">
          </div>
          <div class="form-field">
            <label for="register-confirm">تکرار رمز عبور *</label>
            <input class="field" id="register-confirm" type="password" name="confirm" placeholder="همان رمز را دوباره بنویس" autocomplete="new-password" required minlength="6">
          </div>
          <div class="form-field">
            <label for="register-image">لینک عکس پروفایل (اختیاری)</label>
            <input class="field" id="register-image" type="url" name="image" value="<?= htmlspecialchars($image) ?>" placeholder="https://..." dir="ltr">
          </div>
        </div>
        <button class="button" type="submit">ثبت‌نام <span aria-hidden="true">←</span></button>
        <?php if ($error != '') { ?>
          <p class="form-message error"><?= $error ?></p>
        <?php } ?>
        <p class="auth-switch">حساب کاربری داری؟ <a href="login.php">وارد شو</a></p>
      </form>
      <a class="auth-back" href="index.php">بازگشت به فروشگاه <span aria-hidden="true">←</span></a>
    </div>
  </main>
</body>
</html>
