<?php
session_start();
require __DIR__ . '/includes/products.php';
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id");
$features = mysqli_query($conn, "SELECT * FROM features ORDER BY id");
$featured = count($products) > 0 ? $products[0] : null;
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
        <?php if ($featured): ?>
          <div class="home-hero-visual">
            <article class="home-featured">
              <a class="home-featured-image" href="product.php?id=<?= $featured['slug'] ?>" aria-label="مشاهده <?= $featured['name'] ?>">
                <img src="<?= $featured['image'] ?>" alt="کفش ورزشی <?= $featured['name'] ?>">
              </a>
              <div class="home-featured-info">
                <div class="product-brand"><?= $featured['brand'] ?> · <?= $featured['category'] ?></div>
                <h2><?= $featured['name'] ?></h2>
                <div class="home-featured-foot">
                  <div class="price"><?= $featured['price_label'] ?></div>
                  <a class="button" href="product.php?id=<?= $featured['slug'] ?>">مشاهده <span aria-hidden="true">←</span></a>
                </div>
              </div>
            </article>
          </div>
        <?php endif; ?>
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
