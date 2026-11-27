<?php /** @var string|null $title */ ?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(($title ?? 'Inicio') . ' · ' . SITE_NAME) ?></title>
<style>
  :root { color-scheme: dark; }
  * { box-sizing: border-box; }
  body { margin:0; font:16px/1.55 system-ui,Segoe UI,Roboto,sans-serif;
         background:#12141a; color:#e6e8ee; }
  header { background:#1a1e27; border-bottom:1px solid #2b3140; padding:12px 20px;
           display:flex; gap:16px; align-items:center; flex-wrap:wrap; }
  header a { color:#9fb4ff; text-decoration:none; font-weight:600; }
  header a:hover { color:#c9d6ff; }
  main { max-width:920px; margin:0 auto; padding:24px 20px 60px; }
  h1,h2 { line-height:1.25; }
  .card { background:#1a1e27; border:1px solid #2b3140; border-radius:10px;
          padding:16px 18px; margin:14px 0; }
  .muted { color:#8b93a7; font-size:14px; }
  input,textarea,select,button { font:inherit; }
  input,textarea,select { width:100%; padding:9px 11px; margin:5px 0 12px;
          background:#0f1218; border:1px solid #333c4e; border-radius:8px; color:#e6e8ee; }
  button { padding:9px 16px; background:#3b5bdb; border:0; border-radius:8px;
           color:#fff; font-weight:600; cursor:pointer; }
  button.ghost { background:#2b3140; }
  pre { background:#0f1218; border:1px solid #2b3140; border-radius:8px;
        padding:12px; overflow:auto; white-space:pre-wrap; word-break:break-word; }
  code { background:#0f1218; padding:1px 5px; border-radius:4px; }
  .flag { font-family:ui-monospace,Consolas,monospace; color:#7ee787; }
  .bajo { color:#7ee787; } .medio { color:#f0b429; }
  .solved { color:#7ee787; font-weight:700; }
  nav.user { margin-left:auto; font-size:14px; }
</style>
</head>
<body>
<header>
  <a href="/">Inicio</a>
  <a href="/search">Buscar</a>
  <a href="/upload">Subir</a>
  <a href="/ping">Ping</a>
  <a href="/fetch">Fetch</a>
  <a href="/challenges">Retos</a>
  <a href="/scoreboard">Marcador</a>
  <nav class="user">
    <?php $__u = current_user(); ?>
    <?php if ($__u): ?>
      <a href="/profile?id=<?= (int) $__u['id'] ?>"><?= e($__u['username']) ?></a>
      · <a href="/account">Cuenta</a>
      · <a href="/admin">Admin</a>
      · <a href="/logout">Salir</a>
    <?php else: ?>
      <a href="/login">Entrar</a> · <a href="/register">Registro</a>
    <?php endif; ?>
  </nav>
</header>
<main>