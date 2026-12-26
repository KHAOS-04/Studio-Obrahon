<?php require __DIR__ . '/auth.php';
/**
 * READ: dashboard. Stat tiles, the 5 most recent images, and the full
 * "All gallery images" list (every row, with Edit and Delete), filterable
 * by category.
 * (No strict_types declare: it must be the first statement, and auth.php is.)
 */
require_once dirname(__DIR__) . '/includes/admin-functions.php';

$pdo = db();

// ---- Stat tiles ----
$stmt = $pdo->prepare(
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(is_featured = 1), 0) AS featured,
            COALESCE(SUM(created_at >= NOW() - INTERVAL 7 DAY), 0) AS recent
       FROM products'
);
$stmt->execute();
$stats = $stmt->fetch();

$tiles = [
    ['label' => 'Categories',         'value' => count(categories())],
    ['label' => 'Total images',       'value' => (int) $stats['total']],
    ['label' => 'Featured',           'value' => (int) $stats['featured']],
    ['label' => 'Added in last 7 days', 'value' => (int) $stats['recent']],
];

// ---- 5 most recent ----
$stmt = $pdo->prepare('SELECT id, product_name, category, image, created_at FROM products ORDER BY created_at DESC, id DESC LIMIT 5');
$stmt->execute();
$recent = $stmt->fetchAll();

// ---- All gallery images (optional category filter) ----
$filterSlug = isset($_GET['category']) && is_string($_GET['category']) ? $_GET['category'] : '';
$filterName = $filterSlug === '' ? null : category_name_by_slug($filterSlug);
if ($filterName === null) {
    $filterSlug = '';
}

// Sort in the six categories' configured order, then display order
$categoryNames = array_column(categories(), 'name');
$orderField = 'FIELD(category, ' . implode(', ', array_fill(0, count($categoryNames), '?')) . ')';

if ($filterName !== null) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY display_order, id");
    $stmt->execute([$filterName]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY {$orderField}, display_order, id");
    $stmt->execute($categoryNames);
}
$all = $stmt->fetchAll();

$adminTitle   = 'Dashboard';
$adminPageKey = 'dashboard';

require dirname(__DIR__) . '/includes/admin-header.php';
?>

<div class="admin-heading-row">
    <h1 class="admin-title">Dashboard</h1>
    <div class="button-row">
        <a class="btn btn--outline" href="<?= e(admin_url('categories.php')) ?>">Categories</a>
        <a class="btn btn--primary" href="<?= e(admin_url('create-product.php')) ?>">+ Add image</a>
    </div>
</div>

<section aria-labelledby="stats-title">
    <h2 class="visually-hidden" id="stats-title">Overview</h2>
    <dl class="stat-tiles">
        <?php foreach ($tiles as $tile): ?>
            <div class="stat-tile">
                <dt class="stat-tile__label"><?= e($tile['label']) ?></dt>
                <dd class="stat-tile__value"><?= (int) $tile['value'] ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>

<section class="admin-section" aria-labelledby="recent-title">
    <h2 class="admin-subtitle" id="recent-title">Recently added</h2>
    <?php if (!$recent): ?>
        <p class="muted">No images yet.</p>
    <?php else: ?>
        <ul class="recent-list" role="list">
            <?php foreach ($recent as $row): ?>
                <li class="recent-list__item">
                    <?= admin_thumb($row['image'], '', 'recent-list__img') ?>
                    <div class="recent-list__text">
                        <p class="recent-list__title"><?= e($row['product_name']) ?></p>
                        <p class="recent-list__meta">
                            <?= e($row['category']) ?> &middot;
                            <time datetime="<?= e(date('c', strtotime((string) $row['created_at']))) ?>"><?= e(date('j M Y, g:i A', strtotime((string) $row['created_at']))) ?></time>
                        </p>
                    </div>
                    <a class="btn btn--outline btn--small" href="<?= e(admin_url('edit-product.php', ['id' => (int) $row['id']])) ?>">
                        Edit<span class="visually-hidden"> <?= e($row['product_name']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<section class="admin-section" id="all-images" aria-labelledby="all-title" tabindex="-1">
    <div class="admin-heading-row">
        <h2 class="admin-subtitle" id="all-title">
            All gallery images<?= $filterName ? ': ' . e($filterName) : '' ?>
            <span class="admin-count">(<?= count($all) ?>)</span>
        </h2>

        <form class="filter-form" method="get" action="<?= e(admin_url('dashboard.php')) ?>#all-images">
            <label class="field__label" for="filter-category">Category</label>
            <select class="field__input field__input--compact" id="filter-category" name="category" data-autosubmit>
                <option value="">All categories</option>
                <?php foreach (categories() as $slug => $category): ?>
                    <option value="<?= e($slug) ?>"<?= $filterSlug === $slug ? ' selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn--outline btn--small" type="submit">Filter</button>
        </form>
    </div>

    <?php if (!$all): ?>
        <p class="muted">No images<?= $filterName ? ' in ' . e($filterName) : '' ?>.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <caption class="visually-hidden">
                    All gallery images<?= $filterName ? ' in ' . e($filterName) : '' ?>, with edit and delete actions
                </caption>
                <thead>
                    <tr>
                        <th scope="col"><span class="visually-hidden">Image</span></th>
                        <th scope="col">Title</th>
                        <th scope="col">Category</th>
                        <th scope="col">Price</th>
                        <th scope="col">Featured</th>
                        <th scope="col">Order</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all as $row): ?>
                        <tr>
                            <td><?= admin_thumb($row['image'], '', 'admin-table__thumb') ?></td>
                            <th scope="row" class="admin-table__title"><?= e($row['product_name']) ?></th>
                            <td>
                                <a href="<?= e(category_view_url((string) $row['category'])) ?>"><?= e($row['category']) ?></a>
                            </td>
                            <td><?= e(price_label($row['price'])) ?></td>
                            <td><?= (int) $row['is_featured'] === 1 ? 'Yes' : 'No' ?></td>
                            <td><?= (int) $row['display_order'] ?></td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn btn--outline btn--small" href="<?= e(admin_url('edit-product.php', ['id' => (int) $row['id']])) ?>">
                                        Edit<span class="visually-hidden"> <?= e($row['product_name']) ?></span>
                                    </a>
                                    <?= delete_button((int) $row['id'], (string) $row['product_name'], 'dashboard') ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/includes/admin-footer.php'; ?>
