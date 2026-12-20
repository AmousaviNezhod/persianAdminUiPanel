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
        $old_price_value = $old_price == '' ? 'NULL' : (int) $old_price;
        $old_price_label_value = $old_price == '' ? 'NULL' : "'" . number_format((int) $old_price) . " تومان'";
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
            mysqli_query($conn, "INSERT INTO products (slug, name, brand, category, price, old_price, price_label, old_price_label, stock, tag, image, color, sizes, description) VALUES ('shoe-" . time() . "', '$name', '$brand', '$category', $price, $old_price_value, '$price_label', $old_price_label_value, $stock, '$tag', '$image', '$color', '$sizes', '$description')");
            $message = 'محصول جدید اضافه شد.';
        } else {
            mysqli_query($conn, "UPDATE products SET name='$name', brand='$brand', category='$category', price=$price, old_price=$old_price_value, price_label='$price_label', old_price_label=$old_price_label_value, stock=$stock, tag='$tag', image='$image', color='$color', sizes='$sizes', description='$description' WHERE id=" . (int) $id);
            $message = 'محصول با موفقیت ویرایش شد.';
        }
    }
}
if (isset($_POST['toggle_slider'])) {
    $product_id = (int) $_POST['product_id'];
    $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id"));
    if (!$product) {
        $error = 'محصول پیدا نشد.';
    } else {
        $exists = mysqli_fetch_row(mysqli_query($conn, "SELECT id FROM slider WHERE product_id = $product_id"));
        if ($exists) {
            mysqli_query($conn, "DELETE FROM slider WHERE product_id = $product_id");
            $message = 'محصول از اسلایدر حذف شد.';
        } else {
            $count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM slider"))[0];
            if ($count >= 5) {
                $error = 'حداکثر ۵ محصول می‌تواند در اسلایدر باشد.';
            } else {
                mysqli_query($conn, "INSERT INTO slider (product_id) VALUES ($product_id)");
                $message = 'محصول به اسلایدر اضافه شد.';
            }
        }
    }
}
if (isset($_POST['delete_type']) && $_POST['delete_type'] == 'product') {
    $delete_id = (int) $_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM slider WHERE product_id = $delete_id");
    mysqli_query($conn, "DELETE FROM products WHERE id = $delete_id");
    $message = 'محصول حذف شد.';
}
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
$slider_products = array();
$slider_ids = array();
$slider_result = mysqli_query($conn, "SELECT products.* FROM slider JOIN products ON slider.product_id = products.id ORDER BY products.id");
while ($slider_row = mysqli_fetch_assoc($slider_result)) {
    $slider_products[] = $slider_row;
    $slider_ids[] = $slider_row['id'];
}
$title = 'مدیریت محصولات';
$active = 'products';
include 'includes/header.php';
?>

          <section class="admin-card">
            <div class="admin-card-head">
              <div><h2>کاتالوگ محصولات</h2><p><?= count($products) ?> محصول نمایش داده می‌شود.</p></div>
              <div class="admin-tools">
                <form class="admin-search" method="get" action="products.php">
                  <input type="search" name="q" value="<?= isset($q) ? htmlspecialchars($q) : '' ?>" placeholder="جست‌وجوی نام یا برند...">
                  <button class="admin-btn ghost" type="submit">جست‌وجو</button>
                </form>
                <button class="admin-btn primary" type="button" data-new-product>＋ محصول جدید</button>
              </div>
            </div>
            <div class="admin-slider-box">
              <div class="admin-slider-head"><strong>محصولات اسلایدر</strong><span><?= count($slider_products) ?> از ۵ محصول</span></div>
              <div class="admin-slider-list">
                <?php foreach ($slider_products as $slider_product) { ?>
                  <span><?= htmlspecialchars($slider_product['name']) ?></span>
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
                      <td><div class="admin-product"><img src="<?= htmlspecialchars($product['image']) ?>" alt=""><span><?= htmlspecialchars($product['name']) ?><small><?= htmlspecialchars($product['brand']) ?></small></span></div></td>
                      <td><?= htmlspecialchars($product['category']) ?></td>
                      <td><?= htmlspecialchars($product['price_label']) ?></td>
                      <td><?= $product['stock'] ?></td>
                      <td><span class="admin-badge <?= $product['stock'] > 0 ? 'ok' : 'off' ?>"><?= $product['stock'] > 0 ? 'فعال' : 'ناموجود' ?></span></td>
                      <td>
                        <form method="post" action="products.php" class="admin-slider-form">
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
                          <button class="admin-btn small danger" type="button" data-delete-type="product" data-delete-id="<?= $product['id'] ?>" data-delete-name="<?= htmlspecialchars($product['name']) ?>">حذف</button>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                  <?php if (count($products) == 0) { ?><tr><td colspan="7" class="admin-empty">محصولی پیدا نشد.</td></tr><?php } ?>
                </tbody>
              </table>
            </div>
          </section>

<?php include 'includes/footer.php'; ?>
