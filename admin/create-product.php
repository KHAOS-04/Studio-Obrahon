<?php require __DIR__ . '/auth.php';
/**
 * CREATE: add a product image.
 * GET  ?c=<slug>  shows the form with that category preselected.
 * POST validates every field server-side, stores the upload, INSERTs, redirects.
 */
require_once dirname(__DIR__) . '/includes/admin-functions.php';

$presetSlug = isset($_GET['c']) && is_string($_GET['c']) ? $_GET['c'] : null;
$values     = product_form_defaults($presetSlug);
$errors     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post_body_too_large()) {
        $errors['image'] = 'The upload was too large for the server. Choose an image up to 5 MB.';
    } else {
        require_csrf_or_redirect(admin_url('create-product.php', $presetSlug ? ['c' => $presetSlug] : []));

        [$values, $errors, $data] = product_validate($_POST);
        $file = $_FILES['image'] ?? null;

        if (!upload_was_sent($file)) {
            $errors['image'] = 'Choose an image to upload (JPG, PNG or WebP, up to 5 MB).';
        } elseif ($errors) {
            // Browsers cannot keep a chosen file after a failed submit
            $errors['image'] = 'Fix the other fields, then choose the image again.';
        } else {
            try {
                $data['image'] = handle_image_upload($file);
            } catch (UploadError $ex) {
                $errors['image'] = $ex->getMessage();
            }
        }

        if (!$errors) {
            $data['display_order'] ??= next_display_order($data['category']);

            try {
                $stmt = db()->prepare(
                    'INSERT INTO products (product_name, category, description, price, image, is_featured, display_order)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $data['product_name'],
                    $data['category'],
                    $data['description'],
                    $data['price'],
                    $data['image'],
                    $data['is_featured'],
                    $data['display_order'],
                ]);
            } catch (PDOException $ex) {
                delete_image_if_unused($data['image']); // don't leave an orphan file
                throw $ex;
            }

            $newId = (int) db()->lastInsertId();
            flash_set('success', 'Image added to ' . $data['category'] . '.');
            redirect(category_view_url($data['category'], $newId));
        }
    }
}

$adminTitle   = 'Add image';
$adminPageKey = 'add';
$mode         = 'create';
$formAction   = admin_url('create-product.php', $values['category'] !== '' ? ['c' => $values['category']] : []);
$cancelUrl    = $values['category'] !== ''
    ? admin_url('manage-category.php', ['c' => $values['category']])
    : admin_url('categories.php');

require dirname(__DIR__) . '/includes/admin-header.php';
?>

<p class="admin-breadcrumb"><a href="<?= e($cancelUrl) ?>">&larr; Back</a></p>
<h1 class="admin-title">
    Add image<?= $values['category'] !== '' ? ' to ' . e(category_name_by_slug($values['category'])) : '' ?>
</h1>

<?php require dirname(__DIR__) . '/includes/product-form.php'; ?>

<?php require dirname(__DIR__) . '/includes/admin-footer.php'; ?>
