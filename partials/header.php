<?php
require_once __DIR__ . '/../config.php';
$user = logged_user();
$user_name = is_array($user) ? (string)($user['name'] ?? '') : '';
$header_initials = $user_name !== '' ? initials($user_name) : '';
$current_page = basename($_SERVER['SCRIPT_NAME'] ?? '');
$nav_items = [
    ['livros.php', 'Descobrir', ['livros.php', 'livro.php']],
    ['index.php#feed', 'Feed', ['index.php']],
    ['perfil.php', 'Minha estante', ['perfil.php']],
];
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($page_title ?? 'Bookbox') ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <div class="container nav">
        <a class="brand" href="index.php"><span class="brand-mark">▣</span><span><strong>Bookbox</strong><small>uma vida em livros</small></span></a>
        <nav class="nav-links" aria-label="Principal">
            <?php foreach ($nav_items as [$href, $label, $pages]): ?>
                <a href="<?= $href ?>"<?= in_array($current_page, $pages, true) ? ' class="active" aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="header-actions">
            <button id="themeToggle" class="theme-toggle" type="button">☀</button>
            <?php if ($user): ?>
                <a class="avatar" href="perfil.php" title="Abrir perfil"><?= e($header_initials) ?></a>
            <?php elseif ($current_page === 'login.php'): ?>
                <a class="button" href="cadastro.php">criar conta</a>
            <?php else: ?>
                <a class="button" href="login.php">entrar</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<script src="assets/theme.js"></script>
