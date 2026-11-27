<?php
$rows = db()->query('SELECT title, difficulty, solved, solved_at FROM flags
                     ORDER BY solved DESC, id')->fetchAll();
$total = count($rows);
$done = (int) db()->query('SELECT COUNT(*) FROM flags WHERE solved = 1')->fetchColumn();
$pct = $total ? round($done * 100 / $total) : 0;
?>
<h1>Marcador</h1>
<div class="card">
  <p>Resueltas: <strong><?= $done ?></strong> de <?= $total ?> (<?= $pct ?>%)</p>
  <div style="height:10px;background:#0f1218;border-radius:6px;overflow:hidden;">
    <div style="height:100%;width:<?= $pct ?>%;background:#3b5bdb;"></div>
  </div>
</div>
<?php foreach ($rows as $r): ?>
  <div class="card">
    <?php if ((int) $r['solved'] === 1): ?>
      <span class="solved">✔</span> <?= e($r['title']) ?>
      <span class="muted">(<?= e($r['difficulty']) ?>)</span>
    <?php else: ?>
      <span class="muted">○ <?= e($r['title']) ?> (<?= e($r['difficulty']) ?>)</span>
    <?php endif; ?>
  </div>
<?php endforeach; ?>