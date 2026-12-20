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
if (isset($_POST['order_status'])) {
    $order_id = (int) $_POST['order_id'];
    $status = $_POST['status'];
    if ($order_id > 0 && in_array($status, array('در انتظار بررسی', 'تأیید شد', 'لغو شد'))) {
        mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$order_id");
        $message = 'وضعیت سفارش به‌روز شد.';
    }
}
$orders_result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
$orders_count = mysqli_num_rows($orders_result);
$title = 'مدیریت سفارش‌ها';
$active = 'orders';
include 'includes/header.php';
?>

          <section class="admin-card">
            <div class="admin-card-head">
              <div><h2>سفارش‌ها و درخواست‌های خرید</h2><p><?= $orders_count ?> درخواست ثبت شده است. بعد از بررسی موجودی، وضعیت را تغییر بده.</p></div>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead><tr><th>سفارش</th><th>مشتری</th><th>محصولات</th><th>مبلغ</th><th>وضعیت</th><th>تغییر وضعیت</th></tr></thead>
                <tbody>
                  <?php while ($order = mysqli_fetch_assoc($orders_result)) { ?>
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
                      <td><div class="admin-sender"><strong><?= htmlspecialchars($order['name']) ?></strong><span><?= htmlspecialchars($order['phone']) ?></span></div></td>
                      <td>
                        <div class="admin-order-items">
                          <?php $order_items_result = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = " . (int) $order['id']); ?>
                          <?php while ($order_item = mysqli_fetch_assoc($order_items_result)) { ?>
                            <div><span><?= htmlspecialchars($order_item['name']) ?><?= $order_item['size'] != '' ? ' · سایز ' . htmlspecialchars($order_item['size']) : '' ?> × <?= $order_item['quantity'] ?></span><b><?= number_format($order_item['price'] * $order_item['quantity']) ?> تومان</b></div>
                          <?php } ?>
                        </div>
                      </td>
                      <td><?= number_format($order['total']) ?> تومان</td>
                      <td><span class="admin-badge <?= $status_class ?>"><?= htmlspecialchars($order['status']) ?></span></td>
                      <td>
                        <form class="admin-status-form" method="post" action="orders.php">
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
                  <?php if ($orders_count == 0) { ?><tr><td colspan="6" class="admin-empty">هنوز سفارشی ثبت نشده است.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>

<?php include 'includes/footer.php'; ?>
