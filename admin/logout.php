<?php
/**
 * Logout: POST only, with a valid CSRF token.
 * A GET (typed URL, prefetch, link) never ends the session.
 */
declare(strict_types=1);

require __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    redirect(base_path('admin/dashboard.php'));
}

if (!csrf_check()) {
    flash_set('error', 'Logout could not be confirmed. Please use the Log out button again.');
    redirect(base_path('admin/dashboard.php'));
}

// Clear session data, delete the cookie with the same parameters, destroy.
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $params['path'],
        'domain'   => $params['domain'],
        'secure'   => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?: 'Lax',
    ]);
}

session_destroy();

redirect(base_path('admin/login.php?out=1'));
