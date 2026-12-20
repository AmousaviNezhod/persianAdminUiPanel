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
if (isset($_POST['delete_type']) && $_POST['delete_type'] == 'message') {
    $delete_id = (int) $_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM messages WHERE id = $delete_id");
    $message = 'پیام حذف شد.';
}
$messages_result = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
$messages_count = mysqli_num_rows($messages_result);
$title = 'پیام‌های کاربران';
$active = 'messages';
include 'includes/header.php';
?>

          <section class="admin-card">
            <div class="admin-card-head">
              <div><h2>پیام‌های تماس</h2><p><?= $messages_count ?> پیام دریافت شده است.</p></div>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead><tr><th>فرستنده</th><th>موضوع</th><th>پیام</th><th>عملیات</th></tr></thead>
                <tbody>
                  <?php while ($item = mysqli_fetch_assoc($messages_result)) { ?>
                    <tr>
                      <td><div class="admin-sender"><strong><?= htmlspecialchars($item['name']) ?></strong><span><?= htmlspecialchars($item['email']) ?></span><span><?= htmlspecialchars($item['phone']) ?></span></div></td>
                      <td><?= htmlspecialchars($item['subject']) ?></td>
                      <td class="admin-message-text"><?= htmlspecialchars($item['message']) ?></td>
                      <td><button class="admin-btn small danger" type="button" data-delete-type="message" data-delete-id="<?= $item['id'] ?>" data-delete-name="پیام <?= htmlspecialchars($item['name']) ?>">حذف</button></td>
                    </tr>
                  <?php } ?>
                  <?php if ($messages_count == 0) { ?><tr><td colspan="4" class="admin-empty">هنوز پیامی دریافت نشده است.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>

<?php include 'includes/footer.php'; ?>
