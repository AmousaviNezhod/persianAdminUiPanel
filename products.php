<?php
session_start();
include 'includes/db.php';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';
$where = "WHERE 1";
if ($q != '') {
    $where .= " AND (name LIKE '%$q%' OR brand LIKE '%$q%' OR description LIKE '%$q%')";
}
if ($category != '') {
    $where .= " AND category = '$category'";
}
$order = "ORDER BY id";
if ($sort == 'cheap') {
    $order = "ORDER BY price ASC";
}
if ($sort == 'expensive') {
    $order = "ORDER BY price DESC";
}
$products_result = mysqli_query($conn, "SELECT * FROM products $where $order");
$product_count = mysqli_num_rows($products_result);
$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id");
$categories = array();
while ($category_row = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $category_row;
}
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>محصولات | Sport Shoes</title>
  <meta name="description" content="تمام کفش‌های ورزشی Sport Shoes را ببینید.">
  <link rel="stylesheet" href="store-assets/store.css">
  <script src="store-assets/data.js" defer></script>
  <script src="store-assets/app.js" defer></script>
</head>
<body data-page="products">
  <?php require __DIR__ . '/includes/header.php'; ?>
  <main class="store-main">
    <div class="page-heading">
      <div class="store-container">
        <div class="breadcrumbs"><a href="index.php">خانه</a>　/　محصولات</div>
        <h1 class="page-title">پیدا کردن جفت بعدی</h1>
        <p class="section-copy">مدل‌های منتخب برای دویدن، تمرین، طبیعت‌گردی و روزهای معمولی.</p>
      </div>
    </div>
    <div class="store-container" style="padding:32px 0 70px">
      <form class="products-toolbar" method="get" action="products.php">
        <div class="filter-search">
          <input class="field" id="catalog-search" type="search" name="q" value="<?= $q ?>" placeholder="جست‌وجوی نام، برند یا توضیحات..." aria-label="جست‌وجوی محصولات">
          <button class="button secondary" type="submit">جست‌وجو</button>
        </div>
        <select class="select" name="category" onchange="this.form.submit()" aria-label="فیلتر دسته‌بندی">
          <option value="">همه دسته‌ها</option>
          <?php foreach ($categories as $category_item) { ?>
            <option value="<?= $category_item['name'] ?>"<?= $category == $category_item['name'] ? ' selected' : '' ?>><?= $category_item['name'] ?></option>
          <?php } ?>
        </select>
        <select class="select" name="sort" onchange="this.form.submit()" aria-label="ترتیب نمایش">
          <option value="">جدیدترین</option>
          <option value="cheap"<?= $sort == 'cheap' ? ' selected' : '' ?>>ارزان‌ترین</option>
          <option value="expensive"<?= $sort == 'expensive' ? ' selected' : '' ?>>گران‌ترین</option>
        </select>
      </form>
      <p class="section-copy" style="margin:0 0 18px"><?= $product_count ?> محصول پیدا شد<?php if ($category != '') { ?> در دسته «<?= $category ?>»<?php } ?><?php if ($q != '') { ?> برای «<?= $q ?>»<?php } ?>.</p>
      <?php if ($product_count == 0) { ?>
        <div class="empty-state">
          <h2>محصولی پیدا نشد</h2>
          <p>فیلترها را عوض کن یا همه محصولات را ببین.</p>
          <a class="button" href="products.php">حذف فیلترها <span aria-hidden="true">←</span></a>
        </div>
      <?php } else { ?>
        <div class="product-grid">
          <?php while ($product = mysqli_fetch_assoc($products_result)) { ?>
            <article class="product-card">
              <a class="product-image" href="product.php?id=<?= $product['slug'] ?>" aria-label="مشاهده <?= $product['name'] ?>">
                <img src="<?= $product['image'] ?>" alt="کفش ورزشی <?= $product['name'] ?>" loading="lazy">
              </a>
              <button class="product-heart" type="button" aria-label="افزودن <?= $product['name'] ?> به علاقه‌مندی‌ها">♡</button>
              <div class="product-brand"><?= $product['brand'] ?> · <?= $product['category'] ?></div>
              <h3 class="product-name"><a href="product.php?id=<?= $product['slug'] ?>"><?= $product['name'] ?></a></h3>
              <div class="product-row">
                <div class="price"><?= $product['price_label'] ?><?php if ($product['old_price_label']) { ?> <span class="old-price"><?= $product['old_price_label'] ?></span><?php } ?></div>
                <div class="product-actions">
                  <button class="quick-view-button" type="button" data-quick-view="<?= $product['slug'] ?>" aria-label="مشاهده سریع <?= $product['name'] ?>">نمایش سریع</button>
                  <a class="add-cart" href="cart/add.php?slug=<?= $product['slug'] ?>&back=<?= urlencode($_SERVER['REQUEST_URI']) ?>" aria-label="افزودن به سبد خرید">＋</a>
                </div>
              </div>
            </article>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </main>
  <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
