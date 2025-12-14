<?php
require_once __DIR__ . '/includes/auth.php';

// Always start the session so we can clear it
startSessionOnce();

// Remove user data and cached courses
logoutUser();

// Destroy the session cookie as well
if (session_id() !== '' && ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'] ?? '/',
            'domain' => $params['domain'] ?? '',
            'secure' => (bool) ($params['secure'] ?? false),
            'httponly' => (bool) ($params['httponly'] ?? false),
            'samesite' => $params['samesite'] ?? 'Lax',
        ]
    );
}

session_destroy();

// Redirect back to login page
$basePath = dirname($_SERVER['SCRIPT_NAME'] ?? '', 1);
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
} else {
    $basePath = rtrim($basePath, '/\\');
}
$target = $basePath . '/pages/authentication/login.php';

header('Location: ' . $target);
exit;
