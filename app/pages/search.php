<?php
$q = $_GET['q'] ?? '';

// Concatenación directa: SQLi UNION intencional.
$sql = "SELECT n.id, n.title, u.username
        FROM notes n JOIN users u ON u.id = n.user_id
        WHERE n.private = 0 AND n.title LIKE '%$q%'";

$rows = [];
$error = '';
try {
    $rows = db()->query($sql)->fetchAll();
} catch (Throwable $t) {
    $error = $t->getMessage();
}

$reflected = ($q !== '' && str_contains($q, '<') && str_contains($q, '>'));
?>
<h1>Búsqueda</h1>
<form method="get" class="card">
  <input name="q" value="<?= e($q) ?>" placeholder="Término...">
  <button type="submit">Buscar</button>
</form>

<?php if ($q !== ''): ?>
  <p class="muted">Resultados para: <strong><?= $q /* sin escapar: XSS reflejado */ ?></strong></p>
<?php endif; ?>

<?php if ($error): ?>
  <pre><?= e($error) ?></pre>
  <p class="muted">Consulta: <?= e($sql) ?></p>
<?php endif; ?>

<?php foreach ($rows as $r): ?>
  <div class="card">
    <a href="/note?id=<?= (int) $r['id'] ?>"><?= e($r['title']) ?></a>
    <p class="muted">por <?= e($r['username']) ?></p>
  </div>
<?php endforeach; ?>

<?php if ($q !== '' && !$rows && !$error): ?>
  <p class="muted">Sin resultados.</p>
<?php endif; ?>

<?php if ($reflected): ?>
  <script>const FLAG_REFLECTED = "<?= flag_code('reflected_xss') ?>";</script>
  <div class="card">Se reflejaron etiquetas HTML. Flag en la consola: <span class="flag">FLAG_REFLECTED</span></div>
<?php endif; ?>