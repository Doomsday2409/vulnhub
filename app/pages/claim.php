<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /challenges');
    exit;
}

$flag = trim($_POST['flag'] ?? '');
$st = db()->prepare('SELECT * FROM flags WHERE code = ?');
$st->execute([$flag]);
$row = $st->fetch();

if (!$row) {
    $msg = 'Flag incorrecta.';
} elseif ((int) $row['solved'] === 1) {
    $msg = 'Ya estaba resuelta: ' . $row['title'];
} else {
    db()->prepare('UPDATE flags SET solved = 1, solved_at = ? WHERE id = ?')
        ->execute([date('c'), (int) $row['id']]);
    $msg = '¡Correcto! Resuelta: ' . $row['title'];
}

$total = (int) db()->query('SELECT COUNT(*) FROM flags')->fetchColumn();
$done  = (int) db()->query('SELECT COUNT(*) FROM flags WHERE solved = 1')->fetchColumn();
?>
<h1>Resultado</h1>
<div class="card"><?= e($msg) ?></div>
<p>Progreso: <?= $done ?> / <?= $total ?></p>
<p><a href="/challenges">Volver a los retos</a></p>