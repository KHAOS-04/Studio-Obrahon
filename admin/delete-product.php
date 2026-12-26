<?php require __DIR__ . '/auth.php';
/**
 * DELETE: POST only (id + CSRF). A GET such as ?id=3 typed in the address
 * bar deletes nothing and gets 405 Method Not Allowed.
 */
require_once dirname(__DIR__) . '/includes/admin-functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    admin_error_page(
        405,
        'Delete must be confirmed',
        'Nothing was deleted. Images can only be deleted with the Delete button, which asks you to confirm first.',
        admin_url('dashboard.php'),
        '← Back to dashboard'
    );
}

$return = ($_POST['return'] ?? '') === 'dashboard' ? 'dashboard' : 'category';
$fallbackUrl = admin_url('dashboard.php');

require_csrf_or_redirect($fallbackUrl);

$id = parse_id($_POST['id'] ?? null);
$product = $id === null ? null : find_product($id);

if ($product === null) {
    flash_set('error', 'That image no longer exists, so nothing was deleted.');
    redirect($fallbackUrl);
}

$stmt = db()->prepare('DELETE FROM products WHERE id = ?');
$stmt->execute([$id]);

// Remove the file only if no other row uses the same image path
delete_image_if_unused((string) $product['image']);

flash_set('success', 'Image deleted.');
redirect($return === 'dashboard'
    ? admin_url('dashboard.php', [], 'all-images')
    : category_view_url((string) $product['category']));
