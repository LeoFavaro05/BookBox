# Bookbox PHP + MySQL para XAMPP

Esta é uma versão da Bookbox feita para rodar localmente no XAMPP, usando PHP, MySQL, HTML e CSS. Ela inclui cadastro de conta, login, logout, perfil, estante, catálogo de livros, categorias, busca, páginas individuais, avaliações e resenhas.

## Tema claro e escuro

Use o botão de sol/lua no cabeçalho para alternar entre os temas. A preferência é salva no navegador e continua funcionando ao abrir outras páginas. Esta atualização é apenas visual e **não exige importar outro arquivo SQL**.

## Instalação no XAMPP

1. Abra o painel do XAMPP e inicie **Apache** e **MySQL**.
2. Copie a pasta `BookBox` para `C:\xampp\htdocs\`.
3. Abra no navegador `http://localhost/phpmyadmin`.
4. Clique em **Importar**, selecione o arquivo `database.sql` desta pasta e execute a importação.
5. Abra `http://localhost/BookBox/`.
6. Clique em **Criar minha conta** para fazer seu cadastro.

## Requisitos

PHP 8+ com as extensões `pdo_mysql` e `mbstring` (ambas ativas por padrão no XAMPP). Se usar um PHP avulso, sem XAMPP, ative as duas no `php.ini`.

## Se o MySQL tiver senha

Por padrão, o XAMPP usa o usuário `root` sem senha. Se você configurou uma senha, abra `config.php` e altere:

```php
const DB_USER = 'root';
const DB_PASS = 'SUA_SENHA';
```

## Páginas principais

- `index.php`: página inicial.
- `livros.php`: descoberta, busca e categorias.
- `livro.php?id=1`: detalhes, avaliações e resenhas de um livro.
- `cadastro.php`: criação de conta.
- `login.php`: entrada na conta.
- `perfil.php`: perfil e estante do usuário.
- `logout.php`: saída da conta.

## Catálogo e capas

O catálogo fica em `books.php` (142 livros, com sinopse e gênero). As capas são edições em português carregadas do Open Library, portanto o computador precisa de internet para exibi-las. Livros sem capa em português (`'cover' => null`) e imagens que não carregarem mostram uma capa gerada com título e autor. Para trocar uma capa, altere o campo `cover` do livro em `books.php`.

## Banco de dados

O login, as resenhas e a estante usam o MySQL do XAMPP. Se o MySQL estiver desligado, o site exibe uma página de aviso em vez de erro técnico.

