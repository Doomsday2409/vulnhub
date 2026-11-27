<?php
$me = require_login();
$id = (int) ($_GET['id'] ?? 0);

$inv = db()->query("SELECT i.*, u.username FROM invoices i
                    JOIN users u ON u.id = i.user_id WHERE i.id = $id")->fetch();

if (!$inv) {
    http_response_code(404);
    echo '<h1>Factura inexistente</h1>';
    return;
}

$ajena = (int) $inv['user_id'] !== (int) $me['id'];
?>
<h1>Factura #<?= (int) $inv['id'] ?></h1>
<div class="card">
  <p>Cliente: <?= e($inv['username']) ?></p>
  <p>Concepto: <?= e($inv['concept']) ?></p>
  <p>Importe: <?= number_format((float) $inv['amount'], 2) ?> €</p>
  <p><?= nl2br(e($inv['notes'])) ?></p>
</div>

<?php if ($ajena): ?>
  <p class="muted">Estás viendo una factura que no es tuya.</p>
  <?php if ((int) $inv['user_id'] === 2): ?>
    <div class="card">Flag: <span class="flag"><?= flag_code('idor_invoice') ?></span></div>
  <?php endif; ?>
<?php endif; ?>