<?php
$url = $_GET['url'] ?? '';
$body = null;
$meta = '';

if ($url !== '') {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 5,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $body = curl_exec($ch);
    $meta = 'HTTP ' . curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($body === false) {
        $body = curl_error($ch);
    }
    curl_close($ch);
}
?>
<h1>Vista previa de URL</h1>
<form method="get" class="card">
  <input name="url" value="<?= e($url) ?>" placeholder="https://example.com">
  <button type="submit">Cargar</button>
</form>
<?php if ($body !== null): ?>
  <p class="muted"><?= e($meta) ?></p>
  <pre><?= e(mb_substr((string) $body, 0, 4000)) ?></pre>
<?php endif; ?>