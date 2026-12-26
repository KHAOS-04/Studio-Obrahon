<?php
/**
 * Admin login: the only admin page that does not require auth.php.
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/config/database.php';

const LOGIN_MAX_FAILURES = 5;
const LOGIN_LOCK_SECONDS = 30;
// Hash of a random string: verified when the username does not exist, so an
// unknown username takes as long as a wrong password (no username probing).
const LOGIN_DUMMY_HASH = '$2y$10$/FWEYj4nwVQHXAjRcmBDse6FTNR.QKpFX2xlZaObhNgOaZZ4FSqzy';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Robots-Tag: noindex, nofollow');

if (!empty($_SESSION['admin_id'])) {
    redirect(base_path('admin/dashboard.php'));
}

$error    = null;
$notice   = null;
$username = '';

/** Seconds left on the throttle lock, 0 when not locked. */
function login_lock_remaining(): int
{
    return max(0, (int) ($_SESSION['login_locked_until'] ?? 0) - time());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_check()) {
        $error = 'Your session timed out. Please try logging in again.';
    } elseif (($wait = login_lock_remaining()) > 0) {
        $error = "Too many failed attempts. Please wait {$wait} seconds and try again.";
    } else {
        $user = null;

        if ($username !== '' && $password !== '') {
            $stmt = db()->prepare('SELECT id, username, password FROM users WHERE username = ?');
            $stmt->execute([$username]);
            $user = $stmt->fetch() ?: null;
        }

        $valid = password_verify($password, $user['password'] ?? LOGIN_DUMMY_HASH) && $user !== null;

        if ($valid) {
            session_regenerate_id(true);
            unset($_SESSION['login_failures'], $_SESSION['login_locked_until']);

            $_SESSION['admin_id']       = (int) $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['last_activity']  = time();
            unset($_SESSION['csrf_token']); // fresh token for the new session

            flash_set('success', 'Welcome back, ' . $user['username'] . '.');
            redirect(base_path('admin/dashboard.php'));
        }

        $failures = (int) ($_SESSION['login_failures'] ?? 0) + 1;

        if ($failures >= LOGIN_MAX_FAILURES) {
            $_SESSION['login_locked_until'] = time() + LOGIN_LOCK_SECONDS;
            $_SESSION['login_failures'] = 0;
            $error = 'Incorrect username or password. Too many failed attempts: please wait '
                . LOGIN_LOCK_SECONDS . ' seconds and try again.';
        } else {
            $_SESSION['login_failures'] = $failures;
            $error = 'Incorrect username or password.';
        }
    }
} else {
    if (isset($_GET['out'])) {
        $notice = 'You have been logged out.';
    }
    if (($wait = login_lock_remaining()) > 0) {
        $error = "Too many failed attempts. Please wait {$wait} seconds and try again.";
    }
}

$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>
    <title>Log in | Studio OBRAHON Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#000000">
    <link rel="icon" type="image/png" href="<?= e(base_path('assets/favicon.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/dist/admin.css')) ?>">
    <script type="module" src="<?= e(asset('assets/dist/admin.js')) ?>"></script>
</head>
<body class="admin-body admin-login">
    <main class="login-shell" id="main">
        <div class="login-card">
            <p class="login-card__wordmark">STUDIO OBRAHON <span class="admin-badge">Admin</span></p>
            <h1 class="admin-title">Log in</h1>

            <?php if ($flash): ?>
                <div class="flash flash--<?= e($flash['type']) ?>" role="status">
                    <span class="flash__label"><?= e(flash_label($flash['type'])) ?></span>
                    <span><?= e($flash['message']) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($notice): ?>
                <div class="flash flash--success" role="status">
                    <span class="flash__label">Done:</span>
                    <span><?= e($notice) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="flash flash--error" role="alert" id="login-error">
                    <span class="flash__label">Error:</span>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form class="form" method="post" action="<?= e(base_path('admin/login.php')) ?>" novalidate>
                <?= csrf_field() ?>

                <div class="field">
                    <label class="field__label" for="username">Username</label>
                    <input class="field__input" type="text" id="username" name="username"
                           value="<?= e($username) ?>" autocomplete="username"
                           autocapitalize="none" spellcheck="false" required maxlength="100"
                           <?= $error ? 'aria-invalid="true" aria-describedby="login-error"' : '' ?>
                           <?= $username === '' ? 'autofocus' : '' ?>>
                </div>

                <div class="field">
                    <label class="field__label" for="password">Password</label>
                    <input class="field__input" type="password" id="password" name="password"
                           autocomplete="current-password" required
                           <?= $error ? 'aria-invalid="true" aria-describedby="login-error"' : '' ?>
                           <?= $username !== '' ? 'autofocus' : '' ?>>
                </div>

                <button class="btn btn--primary login-card__submit" type="submit">Log in</button>
            </form>

            <a class="btn btn--small btn--outline link-back" href="<?= e(base_path('index.php')) ?>">&larr; Back to website</a>
        </div>
    </main>
</body>
</html>
