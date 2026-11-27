<?php
$host = $_GET['host'] ?? $_POST['host'] ?? '';
$out = null;

if ($host !== '') {
    chdir(BASE_PATH);
    // Sin escapeshellarg: inyección de comandos intencional.
    $out = shell_exec('ping -c 1 -W 1 ' . $host . ' 2>&1');
}
?>
<h1>Comprobación de host</h1>
<form method="get" class="card">
  <input name="host" value="<?= e($host) ?>" placeholder="127.0.0.1">
  <button type="submit">Hacer ping</button>
</form>
<?php if ($out !== null): ?>
  <pre><?= e((string) $out) ?></pre>
<?php endif; ?>