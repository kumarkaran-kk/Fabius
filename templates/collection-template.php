<?php
require_once dirname(__DIR__) . '/data/catalog.php';
$collectionKey = $collectionKey ?? (($audience ?? 'men') === 'women' ? 'women' : 'men');
$configs = [
  'men' => ['title' => "Men's Watches", 'display' => "Men's", 'hero_label' => 'Fabius Collection · Resolute', 'intro' => 'Architectural mechanics, decisive proportions and enduring materials.', 'hero' => 'assets/images/shoot/home/hero-03.webp', 'label' => 'Resolute', 'word' => 'presence', 'statement' => 'Exposed mechanics meet confident silhouettes in automatic timepieces created for individuals who lead with purpose and wear their convictions with confidence.', 'meaning' => 'Resolute represents a spirit that is firm, determined and unwavering. It reflects individuals who remain committed to their purpose, face challenges with courage and move forward with conviction.', 'values' => 'Determination · Courage · Conviction · Persistence'],
  'women' => ['title' => "Women's Watches", 'display' => "Women's", 'hero_label' => 'Fabius Collection · Lumina', 'intro' => 'Radiant details, refined proportions and effortless contemporary elegance come together in a collection designed to celebrate individual style.', 'hero' => 'assets/images/shoot/revisions/collections-lumina-hero.jpg', 'label' => 'Lumina', 'word' => 'radiance', 'statement' => 'Mother-of-pearl dials and thoughtfully refined details bring a subtle luminosity to quartz timepieces designed to complement every moment.', 'meaning' => 'Lumina represents light, illumination and radiance. It symbolises clarity, hope and the ability to bring light to the path ahead. The name reflects a spirit of positivity, inner strength and effortless elegance.', 'values' => 'Light · Clarity · Hope · Wisdom'],
];
$config = $configs[$collectionKey] ?? $configs['men'];
$products = match ($collectionKey) {
  'men', 'women' => fabius_products_for($collectionKey),
  'automatic' => fabius_products_by_movement('Automatic'),
  'quartz' => fabius_products_by_movement('Quartz'),
  default => [],
};
?>
<!doctype html>
<html lang="en">
<head>
  <?php require dirname(__DIR__) . '/includes/gtm-head.php'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Fabius <?= htmlspecialchars($config['title']) ?> collection."><title>Fabius <?= htmlspecialchars($config['title']) ?></title>
  <link rel="icon" href="assets/brand/fabius-logo.png" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Libre+Baskerville:ital,wght@0,400;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/pdp.css"><link rel="stylesheet" href="assets/css/header.css"><link rel="stylesheet" href="assets/css/collection.css"><link rel="stylesheet" href="assets/css/collection-hero-premium.css"><link rel="stylesheet" href="assets/css/collection-spotlight.css"><link rel="stylesheet" href="assets/css/collections-hub.css">
  <?php if ($collectionKey === 'men'): ?><link rel="stylesheet" href="assets/css/mens-collection.css"><?php endif; ?>
  <link rel="stylesheet" href="assets/css/footer.css">
  <link rel="stylesheet" href="assets/css/brand-accents.css">
</head>
<body><?php $pageType = 'collection'; require dirname(__DIR__) . '/includes/header.php'; ?>
<main class="collection-page collection-page--<?= htmlspecialchars($collectionKey) ?>">
  <section class="collection-hero"><img src="<?= htmlspecialchars($config['hero']) ?>" alt="<?= htmlspecialchars($config['title']) ?> campaign"><div></div><header><span><?= htmlspecialchars($config['hero_label'] ?? 'Fabius Collection') ?></span><h1><?= htmlspecialchars($config['display']) ?><br><em>Watches</em></h1><p><?= htmlspecialchars($config['intro']) ?></p><a href="#collection-products">Explore&nbsp; ↓</a></header></section>
  <section class="collection-statement"><span><?= htmlspecialchars($config['label']) ?></span><h2>Designed for<br><em><?= htmlspecialchars($config['word']) ?></em></h2><p><?= htmlspecialchars($config['statement']) ?></p><?php if (!empty($config['meaning'])): ?><div class="collection-meaning"><h3>The Meaning Behind the Name</h3><p><?= htmlspecialchars($config['meaning']) ?></p><strong><?= htmlspecialchars($config['values']) ?></strong></div><?php endif; ?></section>
  <section class="collection-products" id="collection-products"><header><span>Discover</span><h2><?= $collectionKey === 'limited' ? 'A Future Chapter' : 'The Collection' ?></h2></header>
    <?php if ($products): ?><div class="collection-product-grid"><?php foreach ($products as $product): ?><?php
      $cardImage = $product['collection_card_image'] ?? ($collectionKey === 'men'
        ? $product['gallery'][array_key_last($product['gallery'])]
        : $product['model_image']);
    ?><a href="product.php?slug=<?= urlencode($product['slug']) ?>" class="collection-product"><div><img src="<?= htmlspecialchars($cardImage) ?>" alt="Fabius <?= htmlspecialchars($product['name']) ?> watch"></div><small><?= htmlspecialchars($product['subtitle']) ?></small><h3>Fabius <?= htmlspecialchars($product['name']) ?></h3><p class="catalog-price"><span>Price</span><strong><?= htmlspecialchars($product['price']) ?></strong></p><b>View&nbsp; →</b></a><?php endforeach; ?></div>
    <?php else: ?><div class="collection-empty"><span>By Invitation of Time</span><p>No limited-edition timepiece has been announced. Explore the current collections while the next exceptional chapter takes shape.</p><a href="collections.php">Explore Collections&nbsp; →</a></div><?php endif; ?>
  </section>
  <section class="collection-portal" style="--portal-background:url('/<?= htmlspecialchars(ltrim($config['hero'], '/')) ?>')"><span>Official Retail Partner</span><h2>Continue your<br><em>acquisition</em></h2><p>Purchasing is completed securely through our official retail portal.</p><a href="https://www.indiekonnect.com/" target="_blank" rel="noopener noreferrer">Visit IndieKonnect&nbsp; ↗</a></section>
</main><?php require dirname(__DIR__) . '/includes/footer.php'; ?><script src="assets/js/pdp.js"></script>
</body></html>
