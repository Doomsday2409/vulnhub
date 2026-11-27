<?php
// Servicio interno, solo accesible desde loopback.
header('Content-Type: application/json');

if (($_SERVER['REQUEST_URI'] ?? '/') !== '/metrics') {
    http_response_code(404);
    echo json_encode(['error' => 'not found']);
    return;
}

echo json_encode([
    'service'   => 'internal-metrics',
    'uptime'    => '13d 04h',
    'flag'      => 'FLAG{ssrf_internal}',
], JSON_PRETTY_PRINT);