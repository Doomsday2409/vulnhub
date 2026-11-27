<?php
declare(strict_types=1);

// Errores visibles a propósito (A05 / fuga de información).
error_reporting(E_ALL);
ini_set('display_errors', '1');

require __DIR__ . '/config.php';
require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/seed.php';

if (!is_dir(BASE_PATH . '/data')) {
    @mkdir(BASE_PATH . '/data', 0777, true);
}
if (!is_dir(UPLOAD_PATH)) {
    @mkdir(UPLOAD_PATH, 0777, true);
}

seed_if_empty();

session_start();
