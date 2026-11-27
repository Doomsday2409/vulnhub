<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$path = rtrim($path, '/');
if ($path === '') {
    $path = '/';
}

// Deja que el servidor embebido sirva estáticos y listados de directorio.
if ($path !== '/') {
    $fs = PUBLIC_PATH . $path;
    if (is_dir($fs)) {
        return false;
    }
    if (is_file($fs) && pathinfo($fs, PATHINFO_EXTENSION) !== 'php') {
        return false;
    }
}

$routes = [
    '/'            => 'home.php',
    '/login'       => 'login.php',
    '/register'    => 'register.php',
    '/logout'      => 'logout.php',
    '/search'      => 'search.php',
    '/note'        => 'note.php',
    '/profile'     => 'profile.php',
    '/invoice'     => 'invoice.php',
    '/admin'       => 'admin.php',
    '/upload'      => 'upload.php',
    '/download'    => 'download.php',
    '/ping'        => 'ping.php',
    '/fetch'       => 'fetch.php',
    '/account'     => 'account.php',
    '/forgot'      => 'forgot.php',
    '/reset'       => 'reset.php',
    '/import'      => 'import.php',
    '/redirect'    => 'redirect.php',
    '/api/whoami'  => 'api_whoami.php',
    '/claim'       => 'claim.php',
    '/challenges'  => 'challenges.php',
    '/hint'        => 'hint.php',
    '/scoreboard'  => 'scoreboard.php',
    '/internal/metrics' => 'internal.php',
];

if (!isset($routes[$path])) {
    http_response_code(404);
    render('home.php', ['title' => 'No encontrado', 'notFound' => true]);
    exit;
}

require BASE_PATH . '/app/pages/' . $routes[$path];
