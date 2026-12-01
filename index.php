<?php
require_once 'config.php';
$books = all_books();
$page_title = 'Bookbox — uma vida em livros';
require 'partials/header.php';
?>
<main class="container">
    <section class="hero">
        <p class="eyebrow">seu próximo capítulo</p>
        <h1>Livros ficam melhores quando a gente <em>conversa</em> sobre eles.</h1>
        <p>Descubra leituras que combinam com você, acompanhe sua estante e deixe sua opinião encontrar quem precisava dela.</p>
        <a class="button" href="livros.php" style="margin-top:18px">explorar livros&nbsp; ›</a>
    </section>

    <section class="section" id="feed">
        <div class="section-head">
            <div>
                <p class="eyebrow">biblioteca bookbox</p>
                <h2>Encontre seu próximo livro.</h2>
            </div>
            <a class="button outline" href="livros.php">ver todos</a>
        </div>
        <div class="book-grid">
            <?php foreach (array_slice($books, 0, 12) as $book): ?>
                <?= book_card_html($book) ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="profile-card">
        <p class="eyebrow">sua estante</p>
        <h2 class="font-serif" style="font-size:34px;margin:10px 0">Guarde suas leituras favoritas.</h2>
        <p style="color:var(--muted);line-height:1.6">Crie uma conta para registrar livros, notas e resenhas que ficam salvas no seu perfil.</p>
        <a class="button" href="<?= logged_user() ? 'perfil.php' : 'cadastro.php' ?>" style="margin-top:15px"><?= logged_user() ? 'abrir minha estante' : 'criar minha conta' ?></a>
    </section>
</main>
<?php require 'partials/footer.php'; ?>
