<?php
require_once __DIR__ . '/data/catalog.php';
$catalog = fabius_catalog();
// Temporary Christmas campaign: set false to remove all seasonal markup/assets.
$christmasEnabled = true;
$christmasEnabled = $christmasEnabled && time() < strtotime('2027-01-01 00:00:00 Asia/Kolkata');
$imageBase = 'assets/images/shoot/';
$sitePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$cssAssetUrl = static fn(string $path): string => ($sitePath === '' ? '' : $sitePath) . '/' . ltrim($path, '/');
$assets = [
  'hero_01' => $imageBase . 'home/1Banner_First_Home_Page-2400.jpeg',
  'hero_02' => $imageBase . 'home/hero-resolute-brown-hq.jpg',
  'hero_03' => $imageBase . 'home/hero-resolute-black-hq.jpg',
  'hero_mobile_01' => $imageBase . 'home/hero-resolute-blue-mobile.jpg',
  'hero_mobile_02' => $imageBase . 'home/hero-resolute-brown-mobile.jpg',
  'hero_mobile_03' => $imageBase . 'home/hero-resolute-black-mobile.jpg',
  'promo_men' => $imageBase . 'home/category-men.webp',
  'promo_women' => $imageBase . 'home/category-women.webp',
  'banner' => $imageBase . 'revisions/home-manifesto.jpg',
  'visit_banner' => $imageBase . 'home/visit.webp',
  'feature' => $imageBase . 'home/feature-campaign.webp',
  'feature_watch' => $imageBase . 'home/feature-watch-cutout.webp',
];

$pressFeatures = [
  ['name' => 'Hindustan Times', 'logo' => 'assets/images/press/hindustan-times.png', 'width' => 368, 'height' => 48, 'url' => 'https://www.hindustantimes.com/genesis/meet-fabius-the-indian-luxury-watch-house-bringing-timeless-timepieces-around-lifes-defining-moments-101796032046128-amp.html'],
  ['name' => 'The Wire', 'logo' => 'assets/images/press/the-wire.png', 'width' => 300, 'height' => 100, 'url' => 'https://m.thewire.in/article/ptiprnews/meet-fabius-the-indian-luxury-watch-house-bringing-timeless-timepieces-around-lifes-defining-moments/amp'],
  ['name' => 'The Tribune', 'logo' => 'assets/images/press/the-tribune.png', 'width' => 350, 'height' => 106, 'url' => 'https://www.tribuneindia.com/news/business/meet-fabius-the-indian-luxury-watch-house-bringing-timeless-timepieces-around-lifes-defining-moments/'],
  ['name' => 'ANI', 'logo' => 'assets/images/press/ani.png', 'width' => 307, 'height' => 86, 'url' => 'https://www.aninews.in/news/business/meet-fabius-the-indian-luxury-watch-house-bringing-timeless-timepieces-around-lifes-defining-moments20261130143430/'],
  ['name' => 'Press Trust of India', 'logo' => 'assets/images/press/press-trust-of-india.png', 'width' => 1200, 'height' => 300, 'url' => 'https://www.ptinews.com/press-release/meet-fabius-the-indian-luxury-watch-house-bringing-timeless-timepieces-around-life-s-defining-moments/4307169'],
  ['name' => 'Lokmat Times', 'logo' => 'assets/images/press/lokmat-times.png', 'width' => 348, 'height' => 183, 'url' => 'https://www.lokmattimes.com/business/indian-luxury-watch-house-fabius-launches-timepieces-inspired-by-life-defining-moments-a001-w01/'],
  ['name' => 'UAE Times', 'logo' => 'assets/images/press/uae-times.png', 'width' => 540, 'height' => 75, 'url' => 'https://www.uaetimes.news/news/meet-fabius-the-indian-luxury-watch-house-bringing-timeless-timepieces-around-lifes-defining-moments20261130143425/'],
  ['name' => 'Birmingham All News Network', 'logo' => 'assets/images/press/birmingham.png', 'width' => 540, 'height' => 75, 'url' => 'https://www.birminghamallnewsnetwork.com/news/meet-fabius-the-indian-luxury-watch-house-bringing-timeless-timepieces-around-lifes-defining-moments20261130143425/'],
  ['name' => 'White House News Time', 'logo' => 'assets/images/press/white-house-news-time.png', 'width' => 540, 'height' => 75, 'url' => 'https://www.whitehousenewstime.com/news/meet-fabius-the-indian-luxury-watch-house-bringing-timeless-timepieces-around-lifes-defining-moments20261130143425/'],
];

$heroMap = [
  ['slug' => 'resolute-blue', 'image_url' => $assets['hero_01'], 'mobile_image_url' => $assets['hero_mobile_01']],
  ['slug' => 'resolute-brown', 'image_url' => $assets['hero_02'], 'mobile_image_url' => $assets['hero_mobile_02']],
  ['slug' => 'resolute-black', 'image_url' => $assets['hero_03'], 'mobile_image_url' => $assets['hero_mobile_03']],
];
$heroSlides = array_map(function ($slide) use ($catalog) {
  $product = $catalog[$slide['slug']];
  return $slide + ['tone' => $product['tone'], 'model' => $product['collection'], 'copy' => $product['description']];
}, $heroMap);

$collections = array_map(fn($slug) => ['slug' => $slug, 'image_url' => $catalog[$slug]['collection_image'], 'tone' => $catalog[$slug]['tone'], 'copy' => $catalog[$slug]['description']], ['resolute-black', 'resolute-blue', 'resolute-brown']);
$models = array_map(function ($slug, $product) {
  $modelImage = $product['home_model_image'] ?? ($product['audience'] === 'men'
    ? $product['gallery'][array_key_last($product['gallery'])]
    : $product['model_image']);
  return ['slug' => $slug, 'model_image' => $modelImage] + $product;
}, array_keys($catalog), array_values($catalog));
?>
<!doctype html>
<html lang="en">

<head>
  <?php require __DIR__ . '/includes/gtm-head.php'; ?>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Fabius precision watches, crafted for those who value every moment.">
  <title>Fabius Watches</title>
  <link rel="icon" href="assets/brand/fabius-logo.png" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/motion.css">
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  <link rel="stylesheet" href="assets/css/brand-accents.css">
  <?php if ($christmasEnabled): ?><link rel="stylesheet" href="assets/css/christmas.css?v=1"><?php endif; ?>
</head>

<body>
  <?php $pageType = 'home';
  require __DIR__ . '/includes/header.php'; ?>

  <main id="top">
    <section class="hero" aria-label="Featured watches">
      <?php foreach ($heroSlides as $index => $slide): ?>
        <article class="hero-slide<?= $index === 0 ? ' is-active' : '' ?>" data-slug="<?= htmlspecialchars($slide['slug']) ?>" style="--hero:url('<?= htmlspecialchars($cssAssetUrl($slide['image_url']), ENT_QUOTES) ?>');--hero-mobile:url('<?= htmlspecialchars($cssAssetUrl($slide['mobile_image_url']), ENT_QUOTES) ?>')">
          <div class="hero-copy">
            <span class="eyebrow hero-brand">Fabius</span>
            <h1><?= htmlspecialchars($slide['tone']) ?></h1>
            <h2><?= htmlspecialchars($slide['model']) ?></h2>
            <p><?= htmlspecialchars($slide['copy']) ?></p>
            <a class="button button-light" href="product.php?slug=<?= urlencode($slide['slug']) ?>">Discover</a>
          </div>
        </article>
      <?php endforeach; ?>
      <div class="hero-dots" role="tablist" aria-label="Choose featured watch">
        <?php foreach ($heroSlides as $index => $slide): ?><button class="<?= $index === 0 ? 'is-active' : '' ?>" data-hero="<?= $index ?>" aria-label="Show <?= htmlspecialchars($slide['tone']) ?> watch"></button><?php endforeach; ?>
      </div>
    </section>

    <section class="category-grid section-pad reveal">
      <a class="category-card category-card--men" href="mens-watches.php"><img src="<?= $assets['promo_men'] ?>" alt="Man wearing a blue Fabius watch"><span>More</span></a>
      <a class="category-card" href="womens-watches.php"><img src="<?= $assets['promo_women'] ?>" alt="Woman wearing a rose-gold Fabius watch" width="1400" height="933" loading="lazy" decoding="async"><span>More</span></a>
    </section>

    <section class="manifesto dark-visual reveal" id="manifesto" style="--background:url('<?= htmlspecialchars($cssAssetUrl($assets['banner']), ENT_QUOTES) ?>')">
      <h2><strong>Crafted</strong> <em>for</em><br><strong>those</strong> <em>who</em> <strong>value</strong><br><em>Every</em> <strong>moment</strong></h2>
    </section>

    <section class="collections section-pad" id="collections">
      <header class="section-heading reveal"><span>Discover</span>
        <h2><em>Our</em> Collections</h2>
      </header>
      <div class="collection-stage reveal">
        <?php foreach ($collections as $index => $item): ?>
          <article class="collection-slide<?= $index === 0 ? ' is-active' : '' ?>">
            <div class="collection-photo"><img src="<?= htmlspecialchars($item['image_url']) ?>" alt="Fabius Resolute <?= htmlspecialchars($item['tone']) ?> watch"></div>
            <div class="collection-copy"><span class="eyebrow">Collection</span>
              <h3>Resolute<br><?= htmlspecialchars($item['tone']) ?></h3>
              <p><?= htmlspecialchars($item['copy']) ?></p><a class="button" href="product.php?slug=<?= urlencode($item['slug']) ?>">View</a>
            </div>
          </article>
        <?php endforeach; ?>
        <div class="collection-controls"><button data-collection="prev" aria-label="Previous collection">←</button>
          <div class="progress"><i></i><i></i><i></i></div><button data-collection="next" aria-label="Next collection">→</button>
        </div>
      </div>
    </section>

    <section class="models" id="models">
      <header class="section-heading reveal"><span>Explore</span>
        <h2><em>Our</em> Models</h2>
      </header>
      <div class="model-grid">
        <?php foreach ($models as $model): ?>
          <a class="model-card reveal" href="product.php?slug=<?= urlencode($model['slug']) ?>" data-model-name="FABIUS <?= htmlspecialchars(strtoupper($model['name'])) ?>" data-product='<?= htmlspecialchars(json_encode($model['product_data'], JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>'><img src="<?= htmlspecialchars($model['model_image']) ?>" alt="Fabius <?= htmlspecialchars($model['name']) ?> watch"><span><?= htmlspecialchars($model['name']) ?></span></a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="feature" id="story">
      <div class="feature-image reveal"><img src="<?= $assets['feature'] ?>" alt="Fabius Lumina gold watch campaign"></div>
      <img class="feature-watch" src="<?= $assets['feature_watch'] ?>" alt="Fabius Lumina Gold watch" loading="lazy" decoding="async">
      <div class="feature-copy reveal">
        <h2>An Expression of Time<br>by Fabius</h2>
        <p>Every detail reflects our pursuit of precision, thoughtful design and timeless sophistication.</p><a class="button" href="house-of-fabius.php">Our Story</a>
      </div>
    </section>

    <section class="press-coverage section-pad" aria-labelledby="press-coverage-title">
      <div class="press-coverage__header reveal">
        <span class="press-coverage__kicker">Featured On</span>
        <h2 id="press-coverage-title">FABIUS in the Spotlight</h2>
        <p class="press-coverage__subtitle">A Story Beyond the Dial.</p>
        <p class="press-coverage__intro">As FABIUS continues to shape its journey in contemporary Indian luxury watchmaking, its vision, design philosophy and approach to timeless craftsmanship are finding their way into conversations across media and publications.</p>
      </div>
      <div class="press-coverage__carousel reveal">
        <button class="press-coverage__arrow" type="button" data-press="prev" aria-label="Show previous media features"><span aria-hidden="true">&#8592;</span></button>
        <div class="press-coverage__viewport">
          <div class="press-coverage__grid" aria-label="Media publications featuring FABIUS" aria-live="polite">
            <?php foreach ($pressFeatures as $feature): ?>
              <a class="press-coverage__card" href="<?= htmlspecialchars($feature['url'], ENT_QUOTES) ?>" target="_blank" rel="noopener noreferrer" aria-label="Read the FABIUS feature on <?= htmlspecialchars($feature['name']) ?> (opens in a new tab)">
                <span class="press-coverage__logo">
                  <img src="<?= htmlspecialchars($feature['logo']) ?>" alt="<?= htmlspecialchars($feature['name']) ?>" width="<?= $feature['width'] ?>" height="<?= $feature['height'] ?>" loading="eager" decoding="async">
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <button class="press-coverage__arrow" type="button" data-press="next" aria-label="Show next media features"><span aria-hidden="true">&#8594;</span></button>
      </div>
    </section>

    <section class="reviews section-pad">
      <header class="section-heading reveal">
        <h2>Customer Reviews</h2>
      </header>
      <div class="review-box reveal"><button class="review-arrow" data-review="prev" aria-label="Previous review">←</button>
        <div class="review-content">
          <blockquote>“The Resolute has a confident presence without feeling excessive. The skeleton dial makes every glance at the time feel considered.”</blockquote>
          <p class="review-meta">Resolute Collection</p>
        </div><button class="review-arrow" data-review="next" aria-label="Next review">→</button>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/includes/footer.php'; ?>
  <?php if ($christmasEnabled): require __DIR__ . '/includes/christmas.php'; endif; ?>
  <script src="assets/js/script.js"></script>
  <?php if ($christmasEnabled): ?><script src="assets/js/christmas.js?v=3" defer></script><?php endif; ?>
</body>

</html>
