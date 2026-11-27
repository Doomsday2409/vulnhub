<?php
header('Content-Type: application/json; charset=utf-8');

// Si viene del proxy (navegador), se considera externo.
$viaProxy = !empty($_SERVER['HTTP_X_FORWARDED_FOR']);

if ($viaProxy) {
    http_response_code(403);
    echo json_encode(['error' => 'recurso interno'], JSON_PRETTY_PRINT);
    return;
}

echo json_encode([
    'service' => 'internal-metrics',
    'uptime'  => '13d 04h',
    'flag'    => flag_code('ssrf_internal'),
], JSON_PRETTY_PRINT);
