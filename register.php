<?php
session_start();
include 'includes/db.php';
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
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
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['user_name'] = $name;
            $_SESSION['user_username'] = $username;
            $_SESSION['user_phone'] = $phone;
            $_SESSION['user_image'] = $image;
            header('Location: index.php');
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
  <script src="store-assets/data.js" defer></script>
  <script src="store-assets/app.js" defer></script>
</head>
<body data-page="register">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <main class="store-main">
    <div class="page-heading">
      <div class="store-container">
        <div class="breadcrumbs"><a href="index.php">خانه</a>　/　ثبت‌نام</div>
        <h1 class="page-title">به Sport Shoes خوش آمدی</h1>
        <p class="section-copy">یک حساب ساده بساز تا نام و عکس تو در صفحه اصلی و پنل کاربری نمایش داده شود.</p>
      </div>
    </div>
    <section class="store-container login-layout">
      <form class="contact-form login-card" method="post" action="register.php">
        <span class="eyebrow">عضویت در فروشگاه</span>
        <h2>ساخت حساب جدید</h2>
        <p class="section-copy">فیلدهای ستاره‌دار ضروری‌اند. اطلاعات ورودت را ساده و امن نگه دار.</p>
        <div class="form-field">
          <label for="register-name">نام و نام خانوادگی *</label>
          <input class="field" id="register-name" type="text" name="name" value="<?= $name ?>" placeholder="نام شما" autocomplete="name" required minlength="3">
        </div>
        <div class="form-field">
          <label for="register-username">نام کاربری *</label>
          <input class="field" id="register-username" type="text" name="username" value="<?= $username ?>" placeholder="مثلاً amir" autocomplete="username" required minlength="3">
        </div>
        <div class="form-field">
          <label for="register-phone">شماره تلفن *</label>
          <input class="field" id="register-phone" type="tel" name="phone" value="<?= $phone ?>" placeholder="09121234567" pattern="09[0-9]{9}" autocomplete="tel" required>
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
          <input class="field" id="register-image" type="url" name="image" value="<?= $image ?>" placeholder="https://..." dir="ltr">
        </div>
        <button class="button" type="submit">ثبت‌نام <span aria-hidden="true">←</span></button>
        <?php if ($error != '') { ?>
          <p class="form-message error"><?= $error ?></p>
        <?php } ?>
        <p class="auth-switch">حساب کاربری داری؟ <a href="login.php">وارد شو</a></p>
      </form>
      <aside class="contact-card login-note">
        <span class="eyebrow">حساب جدید</span>
        <h2>بعد از ثبت‌نام چه می‌شود؟</h2>
        <div class="contact-item"><strong>پروفایل</strong><span>نام، شماره و عکس تو در پنل کاربری نمایش داده می‌شود.</span></div>
        <div class="contact-item"><strong>ورود سریع</strong><span>بعد از ثبت‌نام مستقیم وارد فروشگاه می‌شوی.</span></div>
        <div class="contact-item"><strong>خرید</strong><span>محصولات را ببین و به سبد خرید اضافه کن.</span></div>
        <p class="section-copy">اگر قبلاً حساب داری، از صفحه ورود وارد شو.</p>
      </aside>
    </section>
  </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
