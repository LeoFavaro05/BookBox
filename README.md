# Bookbox PHP + MySQL para XAMPP

Esta é uma versão da Bookbox feita para rodar localmente no XAMPP, usando PHP, MySQL, HTML e CSS. Ela inclui cadastro de conta, login, logout, perfil, estante, catálogo de livros, categorias, busca, páginas individuais, avaliações e resenhas.

## Tema claro e escuro

Use o botão de sol/lua no cabeçalho para alternar entre os temas. A preferência é salva no navegador e continua funcionando ao abrir outras páginas. Esta atualização é apenas visual e **não exige importar outro arquivo SQL**.

## Instalação no XAMPP

1. Abra o painel do XAMPP e inicie **Apache** e **MySQL**.
2. Copie a pasta `Bookbox-PHP` para `C:\xampp\htdocs\`.
3. Abra no navegador `http://localhost/phpmyadmin`.
4. Clique em **Importar**, selecione o arquivo `database.sql` desta pasta e execute a importação.
5. Abra `http://localhost/Bookbox-PHP/`.
6. Clique em **Criar minha conta** para fazer seu cadastro.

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

As capas do catálogo usam imagens remotas do Unsplash, portanto o computador precisa estar conectado à internet para exibi-las. O login e as resenhas funcionam localmente pelo MySQL do XAMPP.
