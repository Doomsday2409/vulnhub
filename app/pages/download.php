<?php
$file = $_GET['file'] ?? '';
if ($file === '') {
    echo '<h1>Descarga</h1><p class="muted">Falta el parámetro file.</p>';
    return;
}

// Concatenación sin normalizar: path traversal intencional.
$path = UPLOAD_PATH . '/' . $file;

if (!is_file($path)) {
    http_response_code(404);
    echo '<h1>No existe</h1><pre>' . e($path) . '</pre>';
    return;
}

header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: inline; filename="' . basename($path) . '"');
echo file_get_contents($path);