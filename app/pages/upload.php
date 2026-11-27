<?php
$me = require_login();
$msg = '';
$url = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['file']['name'])) {
    $name = $_FILES['file']['name'];
    $dest = UPLOAD_PATH . '/' . $name;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        $msg = 'Subido: ' . $name;
        $url = '/uploads/' . $name;
        if (str_ends_with(strtolower($name), '.php')) {
            $msg .= ' — el servidor detecta un script PHP, ábrelo.';
        }
    } else {
        $msg = 'Fallo al mover el archivo.';
    }
}
?>
<h1>Subir archivo</h1>
<form method="post" enctype="multipart/form-data" class="card">
  <input type="file" name="file" required>
  <button type="submit">Subir</button>
  <p class="muted">Sin validación de extensión ni MIME.</p>
</form>

<?php if ($msg): ?>
  <div class="card"><?= e($msg) ?><?php if ($url): ?> · <a href="<?= e($url) ?>">abrir</a><?php endif; ?></div>
<?php endif; ?>

<p class="muted">Listado del directorio: <a href="/uploads/">/uploads/</a></p>