<?php
$user = $_GET['user'] ?? '';
$token = $_GET['token'] ?? '';
$msg = '';

$u = db()->query("SELECT * FROM users WHERE username = '$user'")->fetch();

if (!$u || !$u['reset_token'] || !hash_equals((string) $u['reset_token'], $token)) {
    http_response_code(400);
    echo '<h1>Token inválido</h1>';
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    db()->prepare('UPDATE users SET password = ?, reset_token = NULL WHERE id = ?')
        ->execute([md5($_POST['password'] ?? ''), (int) $u['id']]);
    $msg = 'Contraseña restablecida. Flag: ' . flag_code('weak_reset_token');
}
?>
<h1>Restablecer contraseña</h1>
<p class="muted">Usuario: <?= e($u['username']) ?></p>
<?php if ($msg): ?><div class="card"><?= e($msg) ?></div><?php endif; ?>
<form method="post" class="card">
  <label>Nueva contraseña</label>
  <input name="password" type="password" required>
  <button type="submit">Guardar</button>
</form>