<?php require __DIR__ . '/auth.php';
/**
 * /admin/ entry: stops Apache listing the folder's files and
 * sends signed-in admins to the dashboard (others go to login via auth.php).
 */
redirect(base_path('admin/dashboard.php'));
