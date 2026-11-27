<?php
$id = $_GET['id'] ?? '0';

$note = db()->query(
    "SELECT n.*, u.username FROM notes n JOIN users u ON u.id = n.user_id WHERE n.id = " . (int) $id
)->fetch();

if (!$note) {
    http_response_code(404);
    echo '<h1>Nota no encontrada</h1>';
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && current_user()) {
    $st = db()->prepare('INSERT INTO comments (note_id,user_id,body) VALUES (?,?,?)');
    $st->execute([(int) $note['id'], (int) current_user()['id'], $_POST['body'] ?? '']);
    header('Location: /note?id=' . (int) $note['id']);
    exit;
}

$comments = db()->query('SELECT c.*, u.username FROM comments c
                         JOIN users u ON u.id = c.user_id
                         WHERE c.note_id = ' . (int) $note['id'] . ' ORDER BY c.id')->fetchAll();

$hasScript = (bool) db()->query("SELECT COUNT(*) FROM comments
                                 WHERE note_id = " . (int) $note['id'] . "
                                 AND body LIKE '%<script%'")->fetchColumn();
?>
<h1><?= e($note['title']) ?></h1>
<p class="muted">por <?= e($note['username']) ?> · <?= e($note['created_at']) ?></p>
<div class="card"><?= nl2br(e($note['body'])) ?></div>

<h2>Comentarios</h2>
<?php foreach ($comments as $c): ?>
  <div class="card">
    <p class="muted"><?= e($c['username']) ?> · <?= e($c['created_at']) ?></p>
    <div><?= $c['body'] /* sin escapar: XSS almacenado */ ?></div>
  </div>
<?php endforeach; ?>

<?php if ($hasScript): ?>
  <script>const FLAG_STORED = "<?= flag_code('stored_xss') ?>";</script>
  <div class="card">Hay un comentario con script. Flag: <span class="flag">FLAG_STORED</span></div>
<?php endif; ?>

<?php if (current_user()): ?>
  <form method="post" class="card">
    <label>Comentar</label>
    <textarea name="body" rows="3" required></textarea>
    <button type="submit">Enviar</button>
  </form>
<?php else: ?>
  <p class="muted"><a href="/login">Entra</a> para comentar.</p>
<?php endif; ?>