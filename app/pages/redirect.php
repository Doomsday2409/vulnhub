<?php
$url = $_GET['url'] ?? '/';
// Sin lista blanca: redirección abierta intencional.
header('Location: ' . $url);
echo '<a href="' . e($url) . '">Continuar</a>';