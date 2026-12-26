<?php require __DIR__ . '/auth.php';
/**
 * REORDER: POST only, with CSRF.
 *
 * Mode 1 (↑ / ↓ buttons): id + direction=up|down
 *   Swaps the image with its neighbour in the same category.
 * Mode 2 (drag-and-drop, Stage 6): c=<slug> + order[]=id&order[]=id...
 *   Rewrites display_order 1..n for that category.
 *
 * Both run in a transaction with the category's rows locked, and both write
 * clean positions 1..n, so ties in display_order can never block a move.
 * Responds with JSON when the request asks for it (fetch), otherwise redirects.
 */
require_once dirname(__DIR__) . '/includes/admin-functions.php';

$wantsJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');

/** Finish: JSON for fetch(), flash + redirect for normal form posts. */
function reorder_respond(bool $ok, string $message, string $redirectUrl, bool $wantsJson, int $status = 200): never
{
    if ($wantsJson) {
        http_response_code($ok ? 200 : $status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message]);
        exit;
    }
    if (!$ok) {
        flash_set('error', $message);
    }
    redirect($redirectUrl);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    admin_error_page(405, 'Reorder must use the buttons', 'Nothing was changed. Use the ↑ and ↓ buttons in a category to change the order.',
        admin_url('categories.php'), '← All categories');
}

if (!csrf_check()) {
    reorder_respond(false, 'Your session expired or the form was out of date. Please try again.',
        admin_url('categories.php'), $wantsJson, 403);
}

$pdo = db();

/** Ordered ids of one category, locked for this transaction. */
function locked_category_ids(PDO $pdo, string $categoryName): array
{
    $stmt = $pdo->prepare('SELECT id FROM products WHERE category = ? ORDER BY display_order, id FOR UPDATE');
    $stmt->execute([$categoryName]);

    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

/** Write positions 1..n, updating only rows whose position changed. */
function write_positions(PDO $pdo, array $orderedIds): void
{
    $current = $pdo->prepare('SELECT id, display_order FROM products WHERE id = ?');
    $update  = $pdo->prepare('UPDATE products SET display_order = ? WHERE id = ?');

    foreach (array_values($orderedIds) as $index => $productId) {
        $position = $index + 1;
        $current->execute([$productId]);
        $row = $current->fetch();
        if ($row && (int) $row['display_order'] !== $position) {
            $update->execute([$position, $productId]);
        }
    }
}

/* ---------- Mode 2: full order from drag-and-drop ---------- */
if (isset($_POST['order'])) {
    $slug = is_string($_POST['c'] ?? null) ? $_POST['c'] : '';
    $categoryName = category_name_by_slug($slug);
    $backUrl = $categoryName ? admin_url('manage-category.php', ['c' => $slug]) : admin_url('categories.php');

    $posted = is_array($_POST['order']) ? $_POST['order'] : [];
    $ids = array_map('parse_id', $posted);

    if ($categoryName === null || !$ids || in_array(null, $ids, true) || count(array_unique($ids)) !== count($ids)) {
        reorder_respond(false, 'The new order could not be read. Nothing was changed.', $backUrl, $wantsJson, 422);
    }

    $pdo->beginTransaction();
    try {
        $existing = locked_category_ids($pdo, $categoryName);
        $sortedPosted = $ids;
        $sortedExisting = $existing;
        sort($sortedPosted);
        sort($sortedExisting);

        if ($sortedPosted !== $sortedExisting) {
            $pdo->rollBack();
            reorder_respond(false, 'The category changed in the meantime. Reload the page and try again.', $backUrl, $wantsJson, 409);
        }

        write_positions($pdo, $ids);
        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $ex;
    }

    reorder_respond(true, 'Order saved.', $backUrl, $wantsJson);
}

/* ---------- Mode 1: move one image up or down ---------- */
$id = parse_id($_POST['id'] ?? null);
$direction = $_POST['direction'] ?? '';
$product = $id === null ? null : find_product($id);

if ($product === null || !in_array($direction, ['up', 'down'], true)) {
    reorder_respond(false, 'That move could not be made. Nothing was changed.', admin_url('categories.php'), $wantsJson, 422);
}

$categoryName = (string) $product['category'];
$backUrl = category_view_url($categoryName, $id);

$pdo->beginTransaction();
try {
    $ids = locked_category_ids($pdo, $categoryName);
    $index = array_search($id, $ids, true);
    $neighbour = $direction === 'up' ? $index - 1 : $index + 1;

    if ($index !== false && isset($ids[$neighbour])) {
        [$ids[$index], $ids[$neighbour]] = [$ids[$neighbour], $ids[$index]];
        write_positions($pdo, $ids);
    }
    $pdo->commit();
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $ex;
}

reorder_respond(true, 'Order saved.', $backUrl, $wantsJson);
