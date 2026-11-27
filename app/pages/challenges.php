<?php
$rows = db()->query('SELECT * FROM flags ORDER BY
    CASE difficulty WHEN "bajo" THEN 0 ELSE 1 END, id')->fetchAll();
$revealed = $_SESSION['hints'] ?? [];
?>
<h1>Retos</h1>
<p class="muted">Entrega cada flag en el formulario del pie de página. Las pistas se revelan de a una.</p>

<?php foreach ($rows as $r): ?>
  <div class="card" id="c<?= (int) $r['id'] ?>">
    <strong><?= e($r['title']) ?></strong>
    <span class="<?= e($r['difficulty']) ?>">[<?= e($r['difficulty']) ?>]</span>
    <?php if ((int) $r['solved'] === 1): ?><span class="solved">✔ resuelta</span><?php endif; ?>

    <?php $lvl = (int) ($revealed[$r['id']] ?? 0); ?>
    <?php for ($i = 1; $i <= $lvl; $i++): ?>
      <?php $h = $r['hint' . $i]; ?>
      <p class="muted">Pista <?= $i ?>: <?= e($h) ?></p>
    <?php endfor; ?>

    <?php if ($lvl < 3): ?>
      <a href="/hint?id=<?= (int) $r['id'] ?>&level=<?= $lvl + 1 ?>#c<?= (int) $r['id'] ?>">
        <button class="ghost" type="button">Ver pista <?= $lvl + 1 ?></button>
      </a>
    <?php endif; ?>
  </div>
<?php endforeach; ?>