<?php
session_start();
require __DIR__ . '/includes/products.php';
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id");
$features = mysqli_query($conn, "SELECT * FROM features ORDER BY id");
$slider_products = array();
$slider_result = mysqli_query($conn, "SELECT products.* FROM slider JOIN products ON slider.product_id = products.id ORDER BY products.id");
while ($slider_row = mysqli_fetch_assoc($slider_result)) {
    $slider_products[] = $slider_row;
}
if (count($slider_products) == 0 && count($products) > 0) {
    $slider_products[] = $products[0];
}
$back = urlencode($_SERVER['REQUEST_URI']);
?>
<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sport Shoes</title>
  <meta name="description" content="کفش‌های ورزشی انتخاب‌شده برای دویدن، تمرین و زندگی روزمره.">
  <link rel="stylesheet" href="store-assets/store.css">
  <script src="store-assets/data.js" defer></script>
  <script src="store-assets/app.js" defer></script>
</head>
<body data-page="home">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <main class="store-main">
    <section class="home-hero">
      <div class="store-container home-hero-grid">
        <div class="home-hero-copy">
          <span class="eyebrow">SPORT SHOES · انتخاب برای حرکت</span>
          <h1>کفش مناسب، برای مسیری که <span>خودت انتخاب می‌کنی.</span></h1>
          <p>از دویدن صبحگاهی تا قدم‌زدن در شهر؛ مدل‌هایی ساده و کاربردی که برای راحتی و استایل روزمره انتخاب شده‌اند.</p>
          <div class="home-hero-actions">
            <a class="button" href="products.php">دیدن محصولات <span aria-hidden="true">←</span></a>
            <a class="button secondary" href="about.php">داستان ما</a>
          </div>
          <div class="home-hero-tags">
            <?php while ($category = mysqli_fetch_assoc($categories)): ?>
              <a href="products.php?category=<?= $category['name'] ?>"><?= $category['name'] ?></a>
            <?php endwhile; ?>
          </div>
        </div>
        <div class="home-hero-visual">
          <div class="home-slider" data-home-slider>
            <?php $slide_index = 0; ?>
            <?php foreach ($slider_products as $slider_product): ?>
              <article class="home-featured home-slide<?= $slide_index == 0 ? ' active' : '' ?>">
                <a class="home-featured-image" href="product.php?id=<?= $slider_product['slug'] ?>" aria-label="مشاهده <?= $slider_product['name'] ?>">
                  <img src="<?= $slider_product['image'] ?>" alt="کفش ورزشی <?= $slider_product['name'] ?>">
                </a>
                <div class="home-featured-info">
                  <div class="product-brand"><?= $slider_product['brand'] ?> · <?= $slider_product['category'] ?></div>
                  <h2><?= $slider_product['name'] ?></h2>
                  <div class="home-featured-foot">
                    <div class="price"><?= $slider_product['price_label'] ?></div>
                    <a class="button" href="product.php?id=<?= $slider_product['slug'] ?>">مشاهده <span aria-hidden="true">←</span></a>
                  </div>
                </div>
              </article>
              <?php $slide_index++; ?>
            <?php endforeach; ?>
          </div>
          <?php if (count($slider_products) > 1): ?>
            <div class="home-slider-controls">
              <button type="button" data-slider-prev aria-label="محصول قبلی">‹</button>
              <div class="home-slider-dots">
                <?php for ($i = 0; $i < count($slider_products); $i++): ?>
                  <button type="button" class="<?= $i == 0 ? 'active' : '' ?>" data-slider-dot="<?= $i ?>" aria-label="نمایش محصول <?= $i + 1 ?>"></button>
                <?php endfor; ?>
              </div>
              <button type="button" data-slider-next aria-label="محصول بعدی">›</button>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
      <section class="store-container home-welcome" aria-label="حساب کاربری">
        <div class="home-welcome-profile">
          <img src="<?= htmlspecialchars($_SESSION['user_image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?>">
          <div>
            <strong><?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?></strong>
            <span>حسابت فعاله؛ سبد خرید و درخواست‌هایت را در داشبورد ببین.</span>
          </div>
        </div>
        <a class="button secondary" href="panel.php">داشبورد من <span aria-hidden="true">←</span></a>
      </section>
    <?php endif; ?>

    <section class="home-products" aria-labelledby="featured-title">
      <div class="store-container">
        <div class="section-head">
          <div>
            <span class="eyebrow">انتخاب‌های این هفته</span>
            <h2 class="section-title" id="featured-title">مدل‌هایی که بیشتر می‌پسندید</h2>
            <p class="section-copy">هر مدل را بر اساس راحتی، کیفیت ساخت و استفاده واقعی انتخاب کرده‌ایم.</p>
          </div>
          <a href="products.php" class="text-link">مشاهده همه محصولات ←</a>
        </div>
        <div class="product-grid">
          <?php foreach ($products as $product): ?>
            <article class="product-card">
              <a class="product-image" href="product.php?id=<?= $product['slug'] ?>" aria-label="مشاهده <?= $product['name'] ?>">
                <img src="<?= $product['image'] ?>" alt="کفش ورزشی <?= $product['name'] ?>" loading="lazy">
              </a>
              <button class="product-heart" type="button" aria-label="افزودن <?= $product['name'] ?> به علاقه‌مندی‌ها">♡</button>
              <div class="product-brand"><?= $product['brand'] ?> · <?= $product['category'] ?></div>
              <h3 class="product-name"><a href="product.php?id=<?= $product['slug'] ?>"><?= $product['name'] ?></a></h3>
              <div class="product-row"><div class="price"><?= $product['price_label'] ?><?php if ($product['old_price_label']): ?> <span class="old-price"><?= $product['old_price_label'] ?></span><?php endif; ?></div>
                <div class="product-actions">
                  <button class="quick-view-button" type="button" data-quick-view="<?= $product['slug'] ?>" aria-label="مشاهده سریع <?= $product['name'] ?>">نمایش سریع</button>
                  <a class="add-cart" href="cart.php?add=<?= $product['slug'] ?>&back=<?= $back ?>" aria-label="افزودن به سبد خرید">＋</a>
                </div></div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="store-container home-features" aria-label="خدمات Sport Shoes">
      <div>
        <span class="eyebrow">SPORT SHOES SERVICE</span>
        <h2 class="section-title">خریدی مطمئن، از انتخاب تا قدم اول</h2>
      </div>
      <?php while ($feature = mysqli_fetch_assoc($features)): ?>
        <div class="home-feature">
          <span class="home-feature-icon"><?= $feature['icon'] ?></span>
          <div><strong><?= $feature['title'] ?></strong><span><?= $feature['description'] ?></span></div>
        </div>
      <?php endwhile; ?>
    </section>

    <section class="home-cta">
      <div class="store-container">
        <div class="home-cta-inner">
          <div>
            <span class="eyebrow">انتخاب بعدی نزدیک است</span>
            <h2>یک جفت برای مسیر خودت پیدا کن</h2>
            <p>مدل‌ها را مقایسه کن و چیزی را انتخاب کن که به حرکت تو می‌آید.</p>
          </div>
          <a class="button" href="products.php">رفتن به فروشگاه <span aria-hidden="true">←</span></a>
        </div>
      </div>
    </section>
  </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
