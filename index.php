<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/partials.php';
require_once __DIR__ . '/config/database.php';

/* Selected Products: featured rows, newest change first. If none are
   featured, fall back to the three newest rows. Never hardcoded. */
$stmt = db()->prepare(
    'SELECT id, product_name, category, description, price, image
       FROM products
      WHERE is_featured = 1
      ORDER BY updated_at DESC, id DESC
      LIMIT 3'
);
$stmt->execute();
$selected = $stmt->fetchAll();

if (!$selected) {
    $stmt = db()->prepare(
        'SELECT id, product_name, category, description, price, image
           FROM products
          ORDER BY created_at DESC, id DESC
          LIMIT 3'
    );
    $stmt->execute();
    $selected = $stmt->fetchAll();
}

$pageTitle       = 'Home';
$pageKey         = 'home';
$pageDescription = 'Studio OBRAHON is a creative packaging and branding studio in Kalibo, Aklan, Philippines. We create packaging people don’t want to throw away.';

$heroImage = 'assets/images/hero/New_HeroPhoto.png'; // Hero photo: change this path to swap the picture

require __DIR__ . '/includes/header.php';
?>

<!-- 1. Hero: "The box arrives" -->
<section class="hero" aria-labelledby="hero-title">
    <div class="container hero__grid">
        <div class="hero__copy">
            <?= render_deco('up', 'This side up', 'hero__deco hero__deco--up deco--extra', -5) ?>
            <p class="eyebrow hero__eyebrow">Packaging &amp; branding studio &middot; Kalibo, Aklan</p>
            <h1 class="display-hero hero__title" id="hero-title" data-split>
                We create packaging people don&rsquo;t want to throw away.
            </h1>
            <p class="lead hero__lead">
                Your product deserves more than a plain box. We design packaging that catches attention,
                tells your story, and makes your brand impossible to forget.
            </p>
            <div class="button-row hero__actions">
                <a class="btn btn--primary" href="<?= e(base_path('products.php')) ?>" data-press>Explore Products</a>
                <a class="btn btn--outline" href="<?= e(base_path('studio.php#inquiry')) ?>" data-flip="orange" data-cursor="Start">Start a Project</a>
            </div>
        </div>

        <figure class="hero__media" data-parallax>
            <!-- Die-cut card: tilts toward the cursor on fine pointers (tilt.js) -->
            <div class="hero__card" data-tilt="6">
                <img class="hero__img" src="<?= e(base_path($heroImage)) ?>" <?= image_size_attrs($heroImage) ?>
                     alt="Two kraft-paper meal boxes shaped like airplanes, one holding a burger, fries, nuggets and ketchup, the other a sub sandwich, fries, chips and a muffin"
                     fetchpriority="high" decoding="async">
            </div>
            <span class="sticker sticker--violet sticker--display hero__sticker" style="--r: -6deg" aria-hidden="true" data-sticker>Custom made</span>
            <?= render_deco('stamp', 'Packed in Kalibo', 'hero__deco hero__deco--stamp deco--extra', -9) ?>
            <?= render_deco('fragile', 'Fragile', 'hero__deco hero__deco--fragile deco--extra', 7) ?>
        </figure>
    </div>
</section>

<!-- 2. Studio statement: "Packaging is part of the product" -->
<section class="section section--white belief" aria-labelledby="belief-label">
    <div class="container">
        <div class="deco-anchor">
            <h2 class="eyebrow belief__label" id="belief-label">Our belief</h2>
            <?= render_deco('tag', 'Packed with intent', 'deco--side', 4) ?>
        </div>
        <?php /* Highlighted phrases are marked in the markup, so they show without JS too */ ?>
        <p class="belief__text" data-reveal="words">
            Packaging should do more than <span class="hl hl--aqua">protect a product.</span> It should
            <span class="hl hl--violet">represent the brand</span> and create a
            <span class="hl hl--orange">positive first impression.</span>
        </p>
    </div>
</section>

<!-- 3. Marquee -->
<?= render_marquee('home-marquee') ?>

<!-- 4. What We Do -->
<section class="section section--white services" aria-labelledby="services-title">
    <div class="container">
        <div class="section-head">
            <div class="deco-anchor">
                <h2 class="display-section" id="services-title" data-split>What we do</h2>
                <?= render_deco('tape', 'Handle with care', 'deco--above-l deco--extra', -4) ?>
            </div>
            <span class="sticker sticker--aqua section-head__sticker" style="--r: 5deg" aria-hidden="true" data-sticker>Four services</span>
        </div>
        <?= render_services('violet') ?>
        <p class="services__more">
            <a class="btn btn--chip" href="<?= e(base_path('studio.php')) ?>">How we work, from first call to final delivery</a>
        </p>
    </div>
</section>

<!-- 5. Selected Products (database) -->
<section class="section section--aqua selected" aria-labelledby="selected-title">
    <div class="container">
        <div class="section-head section-head--split">
            <div class="deco-anchor">
                <h2 class="display-section" id="selected-title" data-split>Selected products</h2>
                <?= render_deco('up', 'This side up', 'deco--above-r', 5) ?>
                <?= render_deco('stamp', 'Fragile', 'deco--above-l deco--extra', -10) ?>
            </div>
            <a class="btn btn--dark" href="<?= e(base_path('products.php')) ?>">See all products</a>
        </div>

        <?php if (!$selected): ?>
            <p class="lead muted">New designs coming soon.</p>
        <?php else: ?>
            <ul class="selected__grid" role="list">
                <?php foreach ($selected as $product): ?>
                    <?php $slug = category_slug_by_name((string) $product['category']); ?>
                    <li class="selected__item" data-reveal="card">
                        <article class="product-card" data-cursor="View" data-tilt="6" aria-labelledby="product-<?= (int) $product['id'] ?>-title">
                            <div class="product-card__media">
                                <img src="<?= e(base_path($product['image'])) ?>" <?= image_size_attrs($product['image']) ?>
                                     alt="" loading="lazy" decoding="async">
                            </div>
                            <div class="product-card__body">
                                <p class="sticker sticker--violet product-card__category"><?= e($product['category']) ?></p>
                                <h3 class="product-card__title" id="product-<?= (int) $product['id'] ?>-title"><?= e($product['product_name']) ?></h3>
                                <?php if (!empty($product['description'])): ?>
                                    <p class="product-card__desc"><?= e($product['description']) ?></p>
                                <?php endif; ?>
                                <div class="product-card__footer">
                                    <p class="product-card__price"><?= e(price_label($product['price'])) ?></p>
                                    <a class="btn btn--chip" href="<?= e(base_path('products.php' . ($slug ? '#gallery-' . $slug : ''))) ?>">
                                        View in catalog<span class="visually-hidden">: <?= e($product['product_name']) ?></span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>

<!-- 6. Closing CTA: the moving "Start a Project" wall (one link to the inquiry form) -->
<?= render_cta_wall('home-cta', 'violet') ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
