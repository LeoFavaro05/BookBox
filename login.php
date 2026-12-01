<?php
require_once 'config.php';
if (logged_user()) redirect('perfil.php');
$error = '';
$redirect_to = $_GET['redirect'] ?? $_POST['redirect'] ?? 'perfil.php';
if (!is_string($redirect_to) || substr($redirect_to, 0, 1) !== '/' || substr($redirect_to, 0, 2) === '//' || preg_match('/[\x00-\x1f\\\\]/', $redirect_to)) $redirect_to = 'perfil.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim(post_str('email')));
    $password = post_str('password');
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) $error = 'E-mail ou senha incorretos.';
    else { session_regenerate_id(true); unset($user['password_hash']); $_SESSION['bookbox_user'] = $user; redirect($redirect_to); }
}
$page_title = 'Entrar — Bookbox'; require 'partials/header.php';
?><main class="auth-shell"><section class="auth-card"><a class="brand" href="index.php"><span class="brand-mark">▣</span><span><strong>Bookbox</strong><small>uma vida em livros</small></span></a><p class="eyebrow" style="margin-top:35px">bem-vindo de volta</p><h1>Entre na sua estante.</h1><p style="color:var(--muted);line-height:1.6">Acesse suas leituras, avaliações e resenhas.</p><?php if ($error): ?><div class="flash"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="redirect" value="<?= e($redirect_to) ?>"><label>E-mail<input required type="email" name="email" autocomplete="email"></label><label>Senha<input required type="password" name="password" autocomplete="current-password"></label><button class="button" type="submit">Entrar</button></form><p style="margin-top:24px;color:var(--muted);font-size:12px">Ainda não tem conta? <a style="color:var(--red-light);font-weight:700" href="cadastro.php">Criar minha conta</a></p></section></main><?php require 'partials/footer.php'; ?>
