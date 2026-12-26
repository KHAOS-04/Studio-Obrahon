<?php require __DIR__ . '/auth.php';
/**
 * READ: the six fixed categories with a live image count each.
 */
require_once dirname(__DIR__) . '/includes/admin-functions.php';

$stmt = db()->prepare('SELECT category, COUNT(*) AS total FROM products GROUP BY category');
$stmt->execute();
$counts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$adminTitle   = 'Categories';
$adminPageKey = 'categories';

require dirname(__DIR__) . '/includes/admin-header.php';
?>

<div class="admin-heading-row">
    <h1 class="admin-title">Categories</h1>
    <a class="btn btn--primary" href="<?= e(admin_url('create-product.php')) ?>">+ Add image</a>
</div>
<p class="admin-lede">The six categories are fixed. Open one to add, edit, delete or reorder its images.</p>

<ul class="category-cards" role="list">
    <?php foreach (categories() as $slug => $category): ?>
        <?php $total = (int) ($counts[$category['name']] ?? 0); ?>
        <li>
            <a class="category-card" href="<?= e(admin_url('manage-category.php', ['c' => $slug])) ?>">
                <img class="category-card__img" src="<?= e(base_path($category['cover'])) ?>" alt=""
                     loading="lazy" decoding="async" width="400" height="300">
                <span class="category-card__body">
                    <span class="category-card__name"><?= e($category['name']) ?></span>
                    <span class="category-card__count"><?= $total ?> <?= $total === 1 ? 'image' : 'images' ?></span>
                </span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<?php require dirname(__DIR__) . '/includes/admin-footer.php'; ?>
