<?php
/**
 * Admin gate. First line of every admin page except login.php:
 *     require __DIR__ . '/auth.php';
 *
 * - Starts the session (via includes/functions.php) if none is active.
 * - Sends anyone without $_SESSION['admin_id'] to login.php.
 * - Ends sessions idle for more than 2 hours, with a "Session expired" flash.
 * - Marks admin responses as no-store so the Back button after logout
 *   re-requests the page (and is redirected) instead of showing a cached copy.
 * Produces no HTML output.
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';

const ADMIN_IDLE_TIMEOUT = 2 * 60 * 60; // seconds

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Robots-Tag: noindex, nofollow');

if (empty($_SESSION['admin_id'])) {
    redirect(base_path('admin/login.php'));
}

$lastActivity = (int) ($_SESSION['last_activity'] ?? 0);

if ($lastActivity > 0 && (time() - $lastActivity) > ADMIN_IDLE_TIMEOUT) {
    unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['last_activity']);
    session_regenerate_id(true);
    flash_set('info', 'Session expired. Please log in again.');
    redirect(base_path('admin/login.php'));
}

$_SESSION['last_activity'] = time();
