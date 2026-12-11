# Carrilho Biblioteca

Projeto acadêmico de implantação de uma aplicação web para gerenciamento de uma biblioteca, utilizando PHP, Apache2 e MariaDB em servidores Debian Linux.

## Sobre o projeto

O Carrilho Biblioteca permite consultar o acervo de livros e gerenciar os empréstimos realizados. A aplicação é dividida em dois sites: um destinado aos usuários da biblioteca e outro voltado à administração do sistema.

## Funcionalidades

- Consulta dos livros cadastrados no acervo.
- Cadastro, edição, listagem e exclusão de livros.
- Registro, edição, consulta e exclusão de empréstimos.
- Relacionamento entre livros e empréstimos por chave estrangeira.
- Controle da quantidade de exemplares disponíveis.
- Atualização da disponibilidade após a devolução.
- Proteção do painel administrativo por autenticação HTTP.

## Aplicação e infraestrutura

- **Cliente:** máquina com navegador web.
- **Sistema operacional:** Debian Linux.
- **Servidor Web:** Apache2.
- **Linguagem:** PHP.
- **Banco de dados:** MariaDB.

A aplicação utiliza dois sites:

- **Frontend:** destinado aos usuários, com acesso ao catálogo de livros.
- **Backend:** destinado ao administrador, com acesso às operações de gerenciamento da biblioteca.

## Organização dos arquivos

- `confs-apache2/` — configurações dos VirtualHosts do frontend e backend.
- `confs-mysql/` — diagrama ER e arquivos SQL do banco de dados.
- `site-frontend/` — arquivos do site público.
- `site-backend/` — arquivos do painel administrativo.
- `apresentações/` — slides, vídeos e materiais da apresentação.

## Banco de dados

O banco de dados possui duas entidades principais:

- **Livro:** armazena informações como título, autor e quantidade de exemplares.
- **Empréstimo:** registra o livro emprestado, o nome do leitor, as datas e a situação do empréstimo.

O relacionamento é de um para muitos, permitindo que um livro esteja associado a vários empréstimos.

A conexão com o banco de dados é realizada pelo arquivo `site-backend/db.php`. Credenciais reais não devem ser publicadas no GitHub.

## Configuração e segurança

Os arquivos de `confs-apache2/` contêm as configurações dos sites no Apache2.

O painel administrativo utiliza autenticação por meio do `.htaccess`, configurada no Apache2.

## Tecnologias utilizadas

- Debian Linux
- Apache2
- PHP
- MariaDB
- HTML
- CSS
- Bootstrap (caso utilizado no frontend)


