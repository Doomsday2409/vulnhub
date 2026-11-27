<?php
$error = '';
$sqlShown = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Concatenación directa: SQLi intencional.
    $sqlShown = "SELECT * FROM users WHERE username = '$username' AND password = '" . md5($password) . "'";
    try {
        $row = db()->query($sqlShown)->fetch();
    } catch (Throwable $t) {
        $row = null;
        $error = $t->getMessage();
    }

    if (!empty($row['id'])) {
        $_SESSION['uid'] = (int) $row['id'];
        setcookie('role', (string) $row['role'], time() + 3600, '/');
        header('Location: /profile?id=' . (int) $row['id']);
        exit;
    }
    if ($error === '') {
        $error = 'Credenciales inválidas';
    }
}
?>
<h1>Entrar</h1>
<?php if ($error): ?><div class="card"><strong>Error:</strong> <?= e($error) ?></div><?php endif; ?>
<form method="post" class="card">
  <label>Usuario</label>
  <input name="username" autocomplete="off" required>
  <label>Contraseña</label>
  <input name="password" type="password" autocomplete="off">
  <button type="submit">Entrar</button>
  <p class="muted"><a href="/forgot">¿Olvidaste la contraseña?</a></p>
</form>
<?php if ($sqlShown): ?>
  <p class="muted">Consulta ejecutada:</p>
  <pre><?= e($sqlShown) ?></pre>
<?php endif; ?>