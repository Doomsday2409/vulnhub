<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Faltan datos.';
    } else {
        try {
            $st = db()->prepare('INSERT INTO users (username,email,password) VALUES (?,?,?)');
            $st->execute([$username, $email, md5($password)]);
            $_SESSION['uid'] = (int) db()->lastInsertId();
            setcookie('role', 'user', time() + 3600, '/');
            header('Location: /profile?id=' . $_SESSION['uid']);
            exit;
        } catch (Throwable $t) {
            $error = $t->getMessage();
        }
    }
}
?>
<h1>Registro</h1>
<?php if ($error): ?><div class="card"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="card">
  <label>Usuario</label><input name="username" required>
  <label>Email</label><input name="email" type="text">
  <label>Contraseña</label><input name="password" type="password" required>
  <button type="submit">Crear cuenta</button>
</form>