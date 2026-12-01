<?php
require_once 'config.php';
$all_books = all_books();
$query = trim($_GET['q'] ?? '');
$category = trim($_GET['categoria'] ?? 'Todos');

// Categorias geradas a partir do catálogo, das mais frequentes para as menos frequentes.
$genre_counts = array_count_values(array_column($all_books, 'genre'));
arsort($genre_counts);
$categories = array_merge(['Todos'], array_keys($genre_counts));

$needle = fold($query);
$filtered = array_values(array_filter($all_books, function ($book) use ($needle, $category) {
    if ($category !== 'Todos' && $book['genre'] !== $category) return false;
    return $needle === '' || strpos(fold($book['title'] . ' ' . $book['author'] . ' ' . $book['genre']), $needle) !== false;
}));

$total = count($filtered);
$page_title = 'Descobrir livros — Bookbox';
require 'partials/header.php';
?>
<main class="container">
    <section class="hero">
        <p class="eyebrow">biblioteca bookbox</p>
        <h1>Descubra uma história para chamar de sua.</h1>
        <p>Procure por título, autor ou gênero. Abra qualquer livro para conhecer as avaliações e deixar sua própria resenha.</p>
        <form class="search" method="get" role="search">
            <span aria-hidden="true">⌕</span>
            <input name="q" value="<?= e($query) ?>" placeholder="Buscar por título, autor ou gênero" aria-label="Buscar livros">
            <?php if ($category !== 'Todos'): ?><input type="hidden" name="categoria" value="<?= e($category) ?>"><?php endif; ?>
            <button class="search-button" type="submit">Buscar</button>
        </form>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <p class="eyebrow">explore por assunto</p>
                <h2>Categorias</h2>
            </div>
            <span class="count"><?= $total ?> <?= $total === 1 ? 'livro encontrado' : 'livros encontrados' ?></span>
        </div>
        <div class="categories">
            <?php foreach ($categories as $item): ?>
                <a class="pill <?= $category === $item ? 'active' : '' ?>" href="livros.php?categoria=<?= urlencode($item) ?><?= $query !== '' ? '&amp;q=' . urlencode($query) : '' ?>"><?= e($item) ?></a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="section-head">
            <div>
                <p class="eyebrow">para você</p>
                <h2><?= $category === 'Todos' ? 'Todos os livros' : e($category) ?></h2>
            </div>
            <span class="count">clique em uma capa para abrir</span>
        </div>
        <?php if ($filtered): ?>
            <div class="book-grid">
                <?php foreach ($filtered as $book): ?>
                    <?= book_card_html($book) ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">
                <h2>Nenhum livro encontrado.</h2>
                <p style="color:var(--muted)">Tente outro título, autor ou categoria.</p>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require 'partials/footer.php'; ?>
