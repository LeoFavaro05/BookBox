<?php
// Bookbox para XAMPP: ajuste estes dados se o seu MySQL usar outra senha.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'bookbox';
const DB_USER = 'root';
const DB_PASS = '';

if (session_status() !== PHP_SESSION_ACTIVE) {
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
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Sessão expirada. Volte e tente novamente.');
    }
}

function find_book(int $id) {
    static $books = null;
    if ($books === null) $books = require __DIR__ . '/books.php';
    foreach ($books as $book) if ($book['id'] === $id) return $book;
    return null;
}
