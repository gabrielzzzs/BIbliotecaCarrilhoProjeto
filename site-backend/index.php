<?php
$pagina = $_GET['pagina'] ?? 'inicio';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Carrilho</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../backend.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f6f6f6;
            color: #111111;
            font-family: 'Lora', Georgia, serif;
            padding: 28px 40px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Cabeçalho igual à referência */
        header {
            background-color: #5e0000;
            color: #ffffff;
            padding: 24px 36px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            margin-bottom: 36px;
        }

        header h1 {
            font-size: 1.75rem;
            font-weight: 500;
            letter-spacing: 0.01em;
        }

        header h1 a {
            color: #ffffff;
            text-decoration: none;
        }

        nav {
            display: flex;
            gap: 32px;
        }

        nav a {
            color: #ffffff;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 400;
            transition: opacity 0.2s;
        }

        nav a:hover,
        nav a.ativo {
            opacity: 0.8;
            text-decoration: underline;
            text-underline-offset: 6px;
        }

        main {
            width: 100%;
        }

        @media (max-width: 768px) {
            body {
                padding: 16px;
            }
            header {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1><a href="?pagina=inicio">Biblioteca Carrilho</a></h1>

        <nav>
            <a href="?pagina=livros" class="<?= in_array($pagina, ['livros', 'editar-livro', 'excluir-livro']) ? 'ativo' : '' ?>">
                Livros
            </a>
            <a href="?pagina=emprestimos" class="<?= in_array($pagina, ['emprestimos', 'editar-emprestimo', 'excluir-emprestimo']) ? 'ativo' : '' ?>">
                Empréstimos
            </a>
        </nav>
    </header>

    <main>
        <?php
        switch ($pagina) {
            case 'livros':
                require_once __DIR__ . '/views/livro/livros.php';
                break;

            case 'editar-livro':
                require_once __DIR__ . '/views/livro/editar-livro.php';
                break;

            case 'excluir-livro':
                require_once __DIR__ . '/views/livro/excluir-livro.php';
                break;

            case 'editar-emprestimo':
                require_once __DIR__ . '/views/emprestimo/editar-emprestimo.php';
                break;

            case 'emprestimos':
                require_once __DIR__ . '/views/emprestimo/emprestimos.php';
                break;

            case 'excluir-emprestimo':
                require_once __DIR__ . '/views/emprestimo/excluir-emprestimo.php';
                break;

            default:
                echo '<h2>Bem-vindo ao painel administrativo</h2>';
                echo '<p style="margin-top: 8px;">Selecione uma opção acima.</p>';
                break;
        }
        ?>
    </main>
</div>

</body>
</html>
