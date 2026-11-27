<?php
$me = require_login();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'password') {
        // Sin token CSRF intencional.
        $new = $_POST['password'] ?? '';
        $st = db()->prepare('UPDATE users SET password = ? WHERE id = ?');
        $st->execute([md5($new), (int) $me['id']]);
        $msg = 'Contraseña actualizada. Flag: ' . flag_code('csrf_password_change');
    }

    if ($action === 'profile') {
        // Asignación masiva: se recorre todo el POST.
        $fields = $_POST;
        unset($fields['action'], $fields['username'], $fields['password']);
        $set = [];
        $vals = [];
        foreach ($fields as $k => $v) {
            $set[] = "$k = ?";
            $vals[] = $v;
        }
        $vals[] = (int) $me['id'];
        $sql = 'UPDATE users SET ' . implode(', ', $set) . ' WHERE id = ?';
        try {
            $st = db()->prepare($sql);
            $st->execute($vals);
            $msg = 'Perfil guardado.';
        } catch (Throwable $t) {
            $msg = 'Error: ' . $t->getMessage() . ' — ' . $sql;
        }
    }
}
?>
<h1>Mi cuenta</h1>
<?php if ($msg): ?><div class="card"><?= e($msg) ?></div><?php endif; ?>

<div class="card">
  <h2>Perfil</h2>
  <form method="post">
    <input type="hidden" name="action" value="profile">
    <label>Email</label>
    <input name="email" value="<?= e($me['email']) ?>">
    <label>Bio</label>
    <textarea name="bio" rows="4"><?= e($me['bio']) ?></textarea>
    <button type="submit">Guardar</button>
  </form>
</div>

<div class="card">
  <h2>Cambiar contraseña</h2>
  <form method="post">
    <input type="hidden" name="action" value="password">
    <label>Nueva contraseña</label>
    <input name="password" type="password" required>
    <button type="submit">Actualizar</button>
  </form>
</div>