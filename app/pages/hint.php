<?php
$id = (int) ($_GET['id'] ?? 0);
$level = min(3, max(1, (int) ($_GET['level'] ?? 1)));
$_SESSION['hints'][$id] = max($level, (int) ($_SESSION['hints'][$id] ?? 0));
header('Location: /challenges#c' . $id);