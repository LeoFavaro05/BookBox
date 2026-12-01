<?php
require_once 'config.php';
if (logged_user()) redirect('perfil.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim(post_str('name')); $email = strtolower(trim(post_str('email'))); $password = post_str('password');
    if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($password) < 6) $error = 'Preencha os dados corretamente. A senha precisa ter pelo menos 6 caracteres.';
    else {
        try { $stmt = db()->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)'); $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); $id = (int)db()->lastInsertId(); session_regenerate_id(true); $_SESSION['bookbox_user'] = ['id'=>$id,'name'=>$name,'email'=>$email]; redirect('perfil.php'); }
        catch (PDOException $exception) { $error = $exception->getCode() === '23000' ? 'Este e-mail já está cadastrado.' : 'Não foi possível criar a conta agora. Verifique se o MySQL está em execução e tente novamente.'; }
    }
}
$page_title = 'Criar conta — Bookbox'; require 'partials/header.php';
?><main class="auth-shell"><section class="auth-card"><a class="brand" href="index.php"><span class="brand-mark">▣</span><span><strong>Bookbox</strong><small>uma vida em livros</small></span></a><p class="eyebrow" style="margin-top:35px">comece sua jornada</p><h1>Crie sua conta.</h1><p style="color:var(--muted);line-height:1.6">Sua estante pessoal, suas notas e suas histórias.</p><?php if ($error): ?><div class="flash"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Nome<input required name="name" autocomplete="name" value="<?= e(post_str('name')) ?>"></label><label>E-mail<input required type="email" name="email" autocomplete="email" value="<?= e(post_str('email')) ?>"></label><label>Senha<input required type="password" name="password" minlength="6" autocomplete="new-password"></label><button class="button" type="submit">criar minha conta</button></form><p style="margin-top:24px;color:var(--muted);font-size:12px">Já possui conta? <a style="color:var(--red-light);font-weight:700" href="login.php">Entrar</a></p></section></main><?php require 'partials/footer.php'; ?>
