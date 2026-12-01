<?php
// Bookbox para XAMPP: ajuste estes dados se o seu MySQL usar outra senha.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'bookbox';
const DB_USER = 'root';
const DB_PASS = '';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
    return $pdo;
}

function e($value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function post_str(string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

function logged_user() {
    return $_SESSION['bookbox_user'] ?? null;
}

function require_login(): void {
    if (!logged_user()) {
        header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? 'perfil.php'));
        exit;
    }
}

function redirect(string $url) {
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    $sent = $_POST['csrf'] ?? null;
    $expected = $_SESSION['csrf'] ?? '';
    if (!is_string($sent) || $expected === '' || !hash_equals($expected, $sent)) {
        http_response_code(419);
        exit('Sessão expirada. Volte e tente novamente.');
    }
}

function initials(string $name): string {
    $first = mb_strtoupper(mb_substr($name, 0, 1));
    $space = mb_strpos($name, ' ');
    return $space === false ? $first : $first . mb_strtoupper(mb_substr($name, $space + 1, 1));
}

function all_books(): array {
    static $books = null;
    if ($books === null) $books = require __DIR__ . '/books.php';
    return $books;
}

function find_book(int $id) {
    foreach (all_books() as $book) if ($book['id'] === $id) return $book;
    return null;
}

// Minúsculas sem acentos, para buscas que ignoram maiúsculas e acentuação.
function fold(string $text): string {
    return strtr(mb_strtolower($text, 'UTF-8'), [
        'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i', 'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
        'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ç' => 'c', 'ñ' => 'n',
    ]);
}

function format_rating(float $rating): string {
    return number_format($rating, 1, ',', '.');
}

// Estrelas proporcionais à nota (ex.: 4,6 preenche 92% das cinco estrelas).
function stars_html(?float $rating, string $empty_label = 'sem nota'): string {
    if ($rating === null || $rating <= 0) return '<div class="stars"><span>' . e($empty_label) . '</span></div>';
    $percent = round(min($rating, 5) / 5 * 100);
    return '<div class="stars" role="img" aria-label="Nota ' . format_rating($rating) . ' de 5">'
        . '<span class="stars-fill" style="--p:' . $percent . '%" aria-hidden="true">★★★★★</span>'
        . '<span>' . format_rating($rating) . '</span></div>';
}

// Capa do livro. Se a imagem falhar ou não existir, exibe uma capa gerada com título e autor.
function cover_html(array $book): string {
    $hue = ($book['id'] * 47) % 360;
    $fallback = '<div class="cover-fallback" style="--hue:' . $hue . '"' . (empty($book['cover']) ? '' : ' hidden')
        . '><strong>' . e($book['title']) . '</strong><small>' . e($book['author']) . '</small></div>';
    if (empty($book['cover'])) return $fallback;
    return '<img src="' . e($book['cover']) . '" alt="Capa de ' . e($book['title']) . '" width="300" height="450" loading="lazy" decoding="async"'
        . ' referrerpolicy="no-referrer" onerror="this.hidden=true;this.nextElementSibling.hidden=false">' . $fallback;
}

function book_card_html(array $book, ?float $rating = null, ?string $empty_label = null): string {
    $stars = $empty_label === null ? stars_html($rating ?? (float)$book['rating']) : stars_html($rating, $empty_label);
    return '<a class="book-card" href="livro.php?id=' . (int)$book['id'] . '"><div class="book-cover">' . cover_html($book) . '</div>'
        . '<h3>' . e($book['title']) . '</h3><p>' . e($book['author']) . '</p>' . $stars . '</a>';
}

function render_error(int $status, string $title, string $message): void {
    if (!headers_sent()) http_response_code($status);
    $page_title = $title . ' — Bookbox';
    require __DIR__ . '/partials/header.php';
    echo '<main class="container"><section class="hero"><p class="eyebrow">erro ' . $status . '</p><h1>' . e($title) . '</h1><p>' . e($message)
        . '</p><a class="button" href="index.php" style="margin-top:18px">Voltar ao início</a></section></main>';
    require __DIR__ . '/partials/footer.php';
    exit;
}

// Erros inesperados (por exemplo, MySQL desligado) viram uma página clara, sem expor caminhos do servidor.
ini_set('display_errors', '0');
set_exception_handler(function (Throwable $error) {
    error_log((string)$error);
    if ($error instanceof PDOException) {
        render_error(503, 'Banco de dados indisponível', 'Não foi possível conectar ao MySQL. Verifique se o MySQL do XAMPP está em execução e se o arquivo database.sql foi importado.');
    }
    render_error(500, 'Algo deu errado', 'Ocorreu um erro inesperado. Tente novamente em instantes.');
});
