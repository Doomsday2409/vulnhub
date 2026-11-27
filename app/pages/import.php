<?php
$me = require_login();
$msg = '';
$parsed = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['xml']['tmp_name'])) {
    $xml = file_get_contents($_FILES['xml']['tmp_name']);

    // Entidades externas habilitadas: XXE intencional.
    $prev = libxml_use_internal_errors(true);
    $doc = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOENT | LIBXML_DTDLOAD);
    libxml_use_internal_errors($prev);

    if ($doc === false) {
        $msg = 'XML inválido.';
    } else {
        $parsed = (string) $doc->title . ' :: ' . (string) $doc->body;
        $st = db()->prepare('INSERT INTO notes (user_id,title,body) VALUES (?,?,?)');
        $st->execute([(int) $me['id'], (string) $doc->title, (string) $doc->body]);
        $msg = 'Nota importada.';
    }
}
?>
<h1>Importar nota (XML)</h1>
<form method="post" enctype="multipart/form-data" class="card">
  <input type="file" name="xml" accept=".xml" required>
  <button type="submit">Importar</button>
  <p class="muted">Formato: &lt;note&gt;&lt;title/&gt;&lt;body/&gt;&lt;/note&gt;</p>
</form>
<?php if ($msg): ?><div class="card"><?= e($msg) ?></div><?php endif; ?>
<?php if ($parsed): ?><pre><?= e($parsed) ?></pre><?php endif; ?>