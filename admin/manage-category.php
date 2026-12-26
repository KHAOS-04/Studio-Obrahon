<?php require __DIR__ . '/auth.php';
/**
 * READ: every image in one category, in display order, with
 * Preview / Edit / Delete and ↑ / ↓ move buttons.
 */
require_once dirname(__DIR__) . '/includes/admin-functions.php';

$slug = isset($_GET['c']) && is_string($_GET['c']) ? $_GET['c'] : '';
$categoryName = category_name_by_slug($slug);

if ($categoryName === null) {
    admin_error_page(404, 'Category not found', 'There is no category at this address. Choose one of the six categories.',
        admin_url('categories.php'), '← All categories');
}

$stmt = db()->prepare('SELECT * FROM products WHERE category = ? ORDER BY display_order, id');
$stmt->execute([$categoryName]);
$products = $stmt->fetchAll();
$last = count($products) - 1;

$adminTitle   = $categoryName;
$adminPageKey = 'categories';

require dirname(__DIR__) . '/includes/admin-header.php';
?>

<p class="admin-breadcrumb"><a href="<?= e(admin_url('categories.php')) ?>">&larr; All categories</a></p>

<div class="admin-heading-row">
    <h1 class="admin-title"><?= e($categoryName) ?></h1>
    <a class="btn btn--primary" href="<?= e(admin_url('create-product.php', ['c' => $slug])) ?>">+ Add image to <?= e($categoryName) ?></a>
</div>
<p class="admin-lede">
    <?= count($products) ?> <?= count($products) === 1 ? 'image' : 'images' ?>, shown on the public Products page in this order.
</p>

<?php if (!$products): ?>
    <div class="admin-panel">
        <p>No images in <?= e($categoryName) ?> yet.</p>
        <p class="admin-panel__actions"><a class="btn btn--outline" href="<?= e(admin_url('create-product.php', ['c' => $slug])) ?>">Add the first image</a></p>
    </div>
<?php else: ?>
    <ol class="tile-grid" role="list" data-sortable data-category="<?= e($slug) ?>">
        <?php foreach ($products as $i => $product): ?>
            <?php $pid = (int) $product['id']; $title = (string) $product['product_name']; ?>
            <li class="tile" id="product-<?= $pid ?>" data-id="<?= $pid ?>">
                <div class="tile__media">
                    <?= admin_thumb($product['image'], $title, 'tile__img') ?>
                    <span class="tile__position" aria-hidden="true"><?= $i + 1 ?></span>
                    <?php if ((int) $product['is_featured'] === 1): ?>
                        <span class="admin-badge tile__featured">Featured</span>
                    <?php endif; ?>
                </div>

                <div class="tile__body">
                    <h2 class="tile__title"><?= e($title) ?></h2>
                    <p class="tile__meta">
                        <?= e(price_label($product['price'])) ?> &middot; Order <?= (int) $product['display_order'] ?>
                    </p>

                    <div class="tile__actions">
                        <a class="btn btn--outline btn--small" href="<?= e(base_path($product['image'])) ?>" target="_blank" rel="noopener"
                           data-preview
                           data-title="<?= e($title) ?>"
                           data-category="<?= e($categoryName) ?>"
                           data-description="<?= e($product['description'] ?? '') ?>"
                           data-price="<?= e(price_label($product['price'])) ?>">
                            Preview<span class="visually-hidden"> <?= e($title) ?></span>
                        </a>
                        <a class="btn btn--outline btn--small" href="<?= e(admin_url('edit-product.php', ['id' => $pid])) ?>">
                            Edit<span class="visually-hidden"> <?= e($title) ?></span>
                        </a>
                        <?= delete_button($pid, $title) ?>
                    </div>

                    <div class="tile__move" role="group" aria-label="Change position of <?= e($title) ?>">
                        <?php foreach (['up' => ['↑', 'Move up', $i === 0], 'down' => ['↓', 'Move down', $i === $last]] as $dir => [$arrow, $label, $disabled]): ?>
                            <form class="inline-form" method="post" action="<?= e(admin_url('reorder-product.php')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $pid ?>">
                                <input type="hidden" name="direction" value="<?= $dir ?>">
                                <button class="btn btn--outline btn--small btn--icon" type="submit"<?= $disabled ? ' disabled' : '' ?>>
                                    <span aria-hidden="true"><?= $arrow ?></span>
                                    <span class="visually-hidden"><?= e($label . ': ' . $title) ?></span>
                                </button>
                            </form>
                        <?php endforeach; ?>
                    </div>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>

<?php /* Preview dialog: filled and opened by admin.js. Without JS, Preview opens the image file. */ ?>
<dialog class="lightbox" id="preview-dialog" aria-labelledby="preview-title">
    <div class="lightbox__inner">
        <img class="lightbox__img" alt="" data-preview-img>
        <div class="lightbox__body">
            <p class="sticker sticker--violet lightbox__category" data-preview-category></p>
            <h2 class="lightbox__title" id="preview-title" data-preview-title></h2>
            <p class="lightbox__desc" data-preview-desc></p>
            <p class="lightbox__price" data-preview-price></p>
        </div>
        <form method="dialog">
            <button class="lightbox__close btn btn--outline btn--small" type="submit">Close<span class="visually-hidden"> preview</span></button>
        </form>
    </div>
</dialog>

<?php require dirname(__DIR__) . '/includes/admin-footer.php'; ?>
