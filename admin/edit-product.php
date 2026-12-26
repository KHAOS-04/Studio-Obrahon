<?php require __DIR__ . '/auth.php';
/**
 * UPDATE: edit a product image.
 * GET  ?id=<id>  shows the form prefilled from the row (404 if missing).
 * POST validates like create; the image is optional (kept if no file chosen).
 */
require_once dirname(__DIR__) . '/includes/admin-functions.php';

$id = parse_id($_GET['id'] ?? null);
if ($id === null) {
    admin_error_page(404, 'Image not found', 'That link does not point to a valid image.', admin_url('dashboard.php'), '← Back to dashboard');
}

$product = find_product($id);
if ($product === null) {
    admin_error_page(404, 'Image not found', 'This image does not exist. It may have been deleted.', admin_url('dashboard.php'), '← Back to dashboard');
}

$values = product_form_from_row($product);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post_body_too_large()) {
        $errors['image'] = 'The upload was too large for the server. Choose an image up to 5 MB.';
    } else {
        require_csrf_or_redirect(admin_url('edit-product.php', ['id' => $id]));

        [$values, $errors, $data] = product_validate($_POST);
        $file     = $_FILES['image'] ?? null;
        $newImage = null;

        if (upload_was_sent($file)) {
            if ($errors) {
                $errors['image'] = 'Fix the other fields, then choose the new image again.';
            } else {
                try {
                    $newImage = handle_image_upload($file);
                } catch (UploadError $ex) {
                    $errors['image'] = $ex->getMessage();
                }
            }
        }

        if (!$errors) {
            $oldImage = (string) $product['image'];
            $data['image'] = $newImage ?? $oldImage;

            $categoryChanged = $data['category'] !== $product['category'];
            if ($data['display_order'] === null
                || ($categoryChanged && $data['display_order'] === (int) $product['display_order'])) {
                // Empty, or moved to another category with its old position: put it at the end there
                $data['display_order'] = $categoryChanged
                    ? next_display_order($data['category'], $id)
                    : (int) $product['display_order'];
            }

            try {
                $stmt = db()->prepare(
                    'UPDATE products
                        SET product_name = ?, category = ?, description = ?, price = ?,
                            image = ?, is_featured = ?, display_order = ?
                      WHERE id = ?'
                );
                $stmt->execute([
                    $data['product_name'],
                    $data['category'],
                    $data['description'],
                    $data['price'],
                    $data['image'],
                    $data['is_featured'],
                    $data['display_order'],
                    $id,
                ]);
            } catch (PDOException $ex) {
                if ($newImage !== null) {
                    delete_image_if_unused($newImage);
                }
                throw $ex;
            }

            // Replaced: remove the old file unless another row still uses it
            if ($newImage !== null && $oldImage !== $newImage) {
                delete_image_if_unused($oldImage);
            }

            flash_set('success', 'Changes saved.');
            redirect(category_view_url($data['category'], $id));
        }
    }
}

$adminTitle   = 'Edit ' . $product['product_name'];
$adminPageKey = '';
$mode         = 'edit';
$formAction   = admin_url('edit-product.php', ['id' => $id]);
$cancelUrl    = category_view_url((string) $product['category'], $id);

require dirname(__DIR__) . '/includes/admin-header.php';
?>

<p class="admin-breadcrumb"><a href="<?= e($cancelUrl) ?>">&larr; <?= e($product['category']) ?></a></p>
<h1 class="admin-title">Edit image</h1>
<p class="admin-lede">Editing <strong><?= e($product['product_name']) ?></strong>, added <?= e(date('j M Y', strtotime((string) $product['created_at']))) ?>.</p>

<?php require dirname(__DIR__) . '/includes/product-form.php'; ?>

<div class="admin-danger-zone">
    <h2 class="admin-subtitle">Delete this image</h2>
    <p class="muted">This removes it from the public Products page and deletes the file.</p>
    <?= delete_button($id, (string) $product['product_name']) ?>
</div>

<?php require dirname(__DIR__) . '/includes/admin-footer.php'; ?>
