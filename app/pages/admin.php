<?php
// Control de acceso basado en cookie sin firmar.
$role = $_COOKIE['role'] ?? '';
if ($role !== 'admin') {
    http_response_code(403);
    echo '<h1>403</h1><p class="muted">Solo administradores. Rol actual: '
        . e($role ?: 'ninguno') . '</p>';
    return;
}

$users = db()->query('SELECT id, username, email, role FROM users ORDER BY id')->fetchAll();
?>
<h1>Panel de administración</h1>
<p>Flag: <span class="flag"><?= flag_code('cookie_role_tamper') ?></span></p>

<table class="card" style="width:100%;border-collapse:collapse;">
  <tr><th align="left">id</th><th align="left">usuario</th><th align="left">email</th><th align="left">rol</th></tr>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= (int) $u['id'] ?></td>
      <td><?= e($u['username']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['role']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>