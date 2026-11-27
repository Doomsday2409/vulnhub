<?php
declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function current_user(): ?array
{
    if (empty($_SESSION['uid'])) {
        return null;
    }
    $uid = (int) $_SESSION['uid'];
    $u = db()->query("SELECT * FROM users WHERE id = $uid")->fetch();
    return $u ?: null;
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        header('Location: /login');
        exit;
    }
    return $u;
}

function render(string $page, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    include BASE_PATH . '/app/views/header.php';
    include BASE_PATH . '/app/pages/' . $page;
    include BASE_PATH . '/app/views/footer.php';
}

/** Devuelve el código de flag si existe en la tabla. */
function flag_code(string $name): string
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $st = db()->prepare('SELECT code FROM flags WHERE name = ?');
        $st->execute([$name]);
        $cache[$name] = (string) $st->fetchColumn();
    }
    return $cache[$name];
}

function is_solved(string $name): bool
{
    $st = db()->prepare('SELECT solved FROM flags WHERE name = ?');
    $st->execute([$name]);
    return (bool) $st->fetchColumn();
}

function base64url_decode(string $s): ?array
{
    $raw = base64_decode(strtr($s, '-_', '+/'), true);
    if ($raw === false) {
        return null;
    }
    $j = json_decode($raw, true);
    return is_array($j) ? $j : null;
}