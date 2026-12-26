<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/partials.php';
require_once __DIR__ . '/config/database.php';

/* Public READ view of the products table, grouped by the six categories
   in config order, each group in display_order. */
$stmt = db()->prepare('SELECT * FROM products ORDER BY category, display_order, id');
$stmt->execute();

$groups = [];
foreach (categories() as $slug => $category) {
    $groups[$slug] = [];
}
foreach ($stmt->fetchAll() as $row) {
    $slug = category_slug_by_name((string) $row['category']);
    if ($slug !== null) {
        $groups[$slug][] = $row;
    }
}

$pageTitle       = 'Products';
$pageKey         = 'products';
$pageDescription = 'Browse Studio OBRAHON packaging by category: customized cups, custom cans, food packaging, packaging sets, cup holders and sleeves, and more.';

require __DIR__ . '/includes/header.php';
?>

<!-- 1. Intro -->
<section class="section page-intro" aria-labelledby="products-title">
    <div class="container">
        <p class="eyebrow page-intro__eyebrow">The catalog</p>
        <div class="deco-anchor">
            <h1 class="display-hero page-intro__title" id="products-title" data-split>Packaging, reimagined.</h1>
            <?= render_deco('stamp', 'Sealed', 'deco--below-r deco--extra', -8) ?>
        </div>
        <p class="lead page-intro__lead">Packaging that gives every product personality and distinction.</p>
        <span class="sticker sticker--aqua page-intro__sticker" style="--r: 6deg" aria-hidden="true" data-sticker>Open a box</span>
    </div>
</section>

<!-- 2. Category covers: "Lift the lids" -->
<section class="section--white catalog" aria-labelledby="catalog-title" data-catalog>
    <div class="container">
        <h2 class="visually-hidden" id="catalog-title">Categories</h2>
        <p class="catalog__hint js-only" id="catalog-hint">Choose a category to open its gallery.</p>

        <?php
        // Decorative packaging sticker per tile (aria-hidden, words cycle)
        $tileStickers = ['Open me', 'Fragile', 'This side up', 'Handle with care', 'Sealed', 'Made in Kalibo'];
        $tileIndex = 0;
        ?>
        <ul class="cover-grid" role="list">
            <?php foreach (categories() as $slug => $category): ?>
                <?php $count = count($groups[$slug]); ?>
                <li class="cover-grid__item">
                    <?php /* Link without JS (jumps to the gallery); main.js swaps it for a
                             <button aria-expanded aria-controls> that opens and closes it. */ ?>
                    <a class="cover-card" href="#gallery-<?= e($slug) ?>" data-cover="<?= e($slug) ?>"
                       aria-controls="gallery-<?= e($slug) ?>" data-flip>
                        <span class="cover-card__lid" aria-hidden="true"></span>
                        <span class="sticker sticker--white cover-card__sticker" style="--r: <?= $tileIndex % 2 ? 6 : -6 ?>deg" aria-hidden="true"><?= e($tileStickers[$tileIndex++ % count($tileStickers)]) ?></span>
                        <img class="cover-card__img" src="<?= e(base_path($category['cover'])) ?>"
                             <?= image_size_attrs($category['cover']) ?> alt="" loading="lazy" decoding="async">
                        <span class="cover-card__body">
                            <span class="cover-card__name"><?= e($category['name']) ?></span>
                            <span class="cover-card__meta">
                                <span class="cover-card__count"><?= e(design_count_label($count)) ?></span>
                                <span class="cover-card__open" aria-hidden="true">Open</span>
                            </span>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- 3. Galleries: "What's inside" (all visible without JS) -->
<div class="galleries">
    <?php foreach (categories() as $slug => $category): ?>
        <?php $items = $groups[$slug]; ?>
        <section class="gallery" id="gallery-<?= e($slug) ?>" aria-labelledby="gallery-<?= e($slug) ?>-title" data-gallery="<?= e($slug) ?>">
            <div class="container">
                <div class="gallery__head">
                    <div class="deco-anchor">
                        <h2 class="gallery__title" id="gallery-<?= e($slug) ?>-title" tabindex="-1"><?= e($category['name']) ?></h2>
                        <?= render_deco('tape', 'What’s inside', 'deco--above-r', 3) ?>
                    </div>
                    <p class="gallery__count"><?= e(design_count_label(count($items))) ?></p>
                    <button class="btn btn--outline btn--small gallery__close js-only" type="button" data-gallery-close>
                        Close<span class="visually-hidden"> <?= e($category['name']) ?></span>
                    </button>
                </div>

                <?php if (!$items): ?>
                    <div class="gallery__empty">
                        <span class="stamp gallery__empty-stamp" aria-hidden="true">Still packing</span>
                        <p class="gallery__empty-text">New designs coming soon.</p>
                        <span class="deco-tape gallery__empty-tape" aria-hidden="true">Handle with care</span>
                    </div>
                <?php else: ?>
                    <ul class="masonry" role="list">
                        <?php foreach ($items as $item): ?>
                            <?php $title = (string) $item['product_name']; ?>
                            <li class="masonry__item" data-reveal="item">
                                <div class="shot" data-tilt="5">
                                    <a class="shot__link" href="<?= e(base_path($item['image'])) ?>" data-lightbox data-cursor="View"
                                       data-title="<?= e($title) ?>"
                                       data-category="<?= e($category['name']) ?>"
                                       data-description="<?= e($item['description'] ?? '') ?>"
                                       data-price="<?= e(price_label($item['price'])) ?>"
                                       data-ask="<?= e(inquiry_url($title)) ?>">
                                        <img class="shot__img" src="<?= e(base_path($item['image'])) ?>"
                                             <?= image_size_attrs($item['image']) ?> alt="" loading="lazy" decoding="async">
                                        <span class="visually-hidden">View larger: </span>
                                        <span class="shot__caption">
                                            <span class="shot__title"><?= e($title) ?></span>
                                            <?php if (!empty($item['description'])): ?>
                                                <span class="shot__desc"><?= e($item['description']) ?></span>
                                            <?php endif; ?>
                                        </span>
                                    </a>
                                    <p class="shot__meta">
                                        <span class="shot__price"><?= e(price_label($item['price'])) ?></span>
                                        <a class="shot__ask" href="<?= e(inquiry_url($title)) ?>">
                                            Ask about this design<span class="visually-hidden">: <?= e($title) ?></span>
                                        </a>
                                    </p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<!-- 4. Closing CTA: the moving wall, merged with the old "something different" panel -->
<?= render_cta_wall(
    'products-cta',
    'aqua',
    'Have something different in mind?',
    'Tell us about your custom packaging requirement, and let’s discuss your project.'
) ?>

<!-- Lightbox shell: opened by main.js; without JS each image link opens the file -->
<dialog class="lightbox" id="lightbox" aria-labelledby="lightbox-title">
    <div class="lightbox__inner">
        <img class="lightbox__img" alt="" data-lb-img>
        <div class="lightbox__body">
            <p class="sticker sticker--violet lightbox__category" data-lb-category></p>
            <h2 class="lightbox__title" id="lightbox-title" data-lb-title></h2>
            <p class="lightbox__desc" data-lb-desc></p>
            <p class="lightbox__price" data-lb-price></p>
            <a class="btn btn--primary lightbox__ask" href="<?= e(inquiry_url()) ?>" data-lb-ask>Ask about this design</a>
            <div class="lightbox__nav">
                <button class="btn btn--outline btn--circle" type="button" data-lb-prev data-icon="prev"><span aria-hidden="true">&larr;</span><span class="visually-hidden">Previous image</span></button>
                <p class="lightbox__position" data-lb-position aria-live="polite"></p>
                <button class="btn btn--outline btn--circle" type="button" data-lb-next data-icon="next"><span aria-hidden="true">&rarr;</span><span class="visually-hidden">Next image</span></button>
            </div>
        </div>
        <form method="dialog">
            <button class="lightbox__close btn btn--outline btn--circle" type="submit" data-icon="close"><span aria-hidden="true">&#x2715;</span><span class="visually-hidden">Close image</span></button>
        </form>
    </div>
</dialog>

<?php require __DIR__ . '/includes/footer.php'; ?>
