<?php
$id = (int) ($_GET['id'] ?? 0);
$user = db()->query("SELECT * FROM users WHERE id = $id")->fetch();

if (!$user) {
    http_response_code(404);
    echo '<h1>Usuario inexistente</h1>';
    return;
}

$me = current_user();
$isAdminRole = $user['role'] === 'admin';
?>
<h1>Perfil: <?= e($user['username']) ?></h1>
<p class="muted">Email: <?= e($user['email']) ?></p>
<div class="card"><?= nl2br(e($user['bio'])) ?></div>

<p>
  Rol: <strong><?= e($user['role']) ?></strong>
  <?php if ($isAdminRole): ?><span class="solved">[ADMIN]</span><?php endif; ?>
</p>

<?php if ($me && (int) $me['id'] === (int) $user['id'] && $isAdminRole): ?>
  <div class="card">
    Escalaste privilegios en base de datos. Flag: <span class="flag"><?= flag_code('mass_assignment') ?></span>
  </div>
<?php endif; ?>

<p><a href="/invoice?id=<?= (int) $user['id'] ?>">Ver factura</a></p>
<p class="muted">Perfil cargado con id <?= $id ?>.</p>