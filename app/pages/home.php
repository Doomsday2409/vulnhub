<?php
/** @var bool|null $notFound */
$notes = db()->query(
    'SELECT n.*, u.username FROM notes n JOIN users u ON u.id = n.user_id
     WHERE n.private = 0 ORDER BY n.id DESC'
)->fetchAll();
?>
<?php if (!empty($notFound)): ?>
  <h1>404</h1><p class="muted">Ruta inexistente.</p>
<?php endif; ?>

<h1>Bitácora del equipo</h1>
<p class="muted">Notas públicas del equipo de desarrollo.</p>

<form action="/search" method="get" class="card">
  <input name="q" placeholder="Buscar en las notas...">
  <button type="submit">Buscar</button>
</form>

<?php foreach ($notes as $n): ?>
  <article class="card">
    <h2><a href="/note?id=<?= (int) $n['id'] ?>"><?= e($n['title']) ?></a></h2>
    <p class="muted">por <?= e($n['username']) ?> · <?= e($n['created_at']) ?></p>
    <p><?= nl2br(e(mb_substr($n['body'], 0, 180))) ?></p>
  </article>
<?php endforeach; ?>