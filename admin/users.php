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
$error = '';
$message = '';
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
    $taken = mysqli_fetch_row(mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' AND id != " . (int) $id));
    if ($name == '' || $username == '' || $phone == '') {
        $error = 'نام، نام کاربری و شماره تلفن کاربر را کامل کنید.';
    } elseif (!preg_match('/^09[0-9]{9}$/', $phone)) {
        $error = 'شماره تلفن کاربر باید ۱۱ رقم و با ۰۹ شروع شود.';
    } elseif ($taken) {
        $error = 'این نام کاربری قبلاً برای کاربر دیگری ثبت شده است.';
    } elseif ($id == '') {
        if (strlen($password) < 6) {
            $error = 'رمز عبور کاربر جدید باید حداقل ۶ کاراکتر باشد.';
        } else {
            mysqli_query($conn, "INSERT INTO users (name, username, phone, password, image) VALUES ('$name', '$username', '$phone', '$password', '$image')");
            $message = 'کاربر جدید اضافه شد.';
        }
    } elseif ($password == '') {
        mysqli_query($conn, "UPDATE users SET name='$name', username='$username', phone='$phone', image='$image' WHERE id=" . (int) $id);
        $message = 'اطلاعات کاربر ویرایش شد.';
    } elseif (strlen($password) < 6) {
        $error = 'رمز عبور باید حداقل ۶ کاراکتر باشد.';
    } else {
        mysqli_query($conn, "UPDATE users SET name='$name', username='$username', phone='$phone', password='$password', image='$image' WHERE id=" . (int) $id);
        $message = 'اطلاعات کاربر ویرایش شد.';
    }
}
if (isset($_POST['delete_type']) && $_POST['delete_type'] == 'user') {
    $delete_id = (int) $_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $delete_id");
    $message = 'کاربر حذف شد.';
}
$users = array();
$users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
while ($user_row = mysqli_fetch_assoc($users_result)) {
    $users[] = $user_row;
}
$title = 'مدیریت کاربران';
$active = 'users';
include 'includes/header.php';
?>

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
                      <td><div class="admin-product"><img class="round" src="<?= htmlspecialchars($user['image']) ?>" alt=""><span><?= htmlspecialchars($user['name']) ?></span></div></td>
                      <td><?= htmlspecialchars($user['username']) ?></td>
                      <td><?= htmlspecialchars($user['phone']) ?></td>
                      <td>
                        <div class="admin-actions">
                          <button class="admin-btn small" type="button" data-edit-user="<?= $user['id'] ?>">ویرایش</button>
                          <button class="admin-btn small danger" type="button" data-delete-type="user" data-delete-id="<?= $user['id'] ?>" data-delete-name="<?= htmlspecialchars($user['name']) ?>">حذف</button>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                  <?php if (count($users) == 0) { ?><tr><td colspan="4" class="admin-empty">هنوز کاربری ثبت نشده است.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>

<?php include 'includes/footer.php'; ?>
