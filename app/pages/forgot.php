<?php
$msg = '';
$link = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $u = db()->query("SELECT * FROM users WHERE username = '$username'")->fetch();

    if ($u) {
        // Token predecible: MD5 de usuario + fecha.
        $token = md5($u['username'] . date('Ymd'));
        db()->prepare('UPDATE users SET reset_token = ? WHERE id = ?')
            ->execute([$token, (int) $u['id']]);

        // Esquema desde el proxy, host desde la cabecera (sigue siendo inyectable).
        $scheme = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? 'http';
        $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $link   = $scheme . '://' . $host . '/reset?user=' . urlencode($u['username']) . '&token=' . $token;
        $msg = 'Enlace de reseteo generado (en producción se enviaría por email):';
    } else {
        $msg = 'Usuario inexistente.';
    }
}
?>
<h1>Recuperar contraseña</h1>
<form method="post" class="card">
  <label>Usuario</label>
  <input name="username" required>
  <button type="submit">Generar enlace</button>
</form>
<?php if ($msg): ?>
  <div class="card"><?= e($msg) ?><?php if ($link): ?><br><a href="<?= e($link) ?>"><?= e($link) ?></a><?php endif; ?></div>
<?php endif; ?>
