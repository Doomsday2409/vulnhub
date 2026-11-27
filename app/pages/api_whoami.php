<?php
header('Content-Type: application/json; charset=utf-8');

$raw = $_SERVER['HTTP_X_TOKEN'] ?? ($_GET['token'] ?? '');
$data = base64url_decode((string) $raw);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'token ausente o ilegible']);
    return;
}

// La firma solo se valida si viene.
if (!empty($data['sig'])) {
    $expected = md5(($data['user'] ?? '') . TOKEN_SECRET);
    if (!hash_equals($expected, (string) $data['sig'])) {
        http_response_code(401);
        echo json_encode(['error' => 'firma inválida']);
        return;
    }
}

$out = [
    'user' => $data['user'] ?? null,
    'role' => $data['role'] ?? 'user',
    'firmado' => !empty($data['sig']),
];

if (($data['role'] ?? '') === 'admin') {
    $out['flag'] = flag_code('token_forge_no_sig');
}

echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);