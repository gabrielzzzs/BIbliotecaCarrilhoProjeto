<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Carrilho | Catálogo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Jacques Francois -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jacques+Francois&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #F9F9F9;
            color: #000000;
            font-family: 'Jacques Francois', serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Container principal alinhado à largura do layout (1346px) */
        .layout-wrapper {
            width: 100%;
            max-width: 1346px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Cabeçalho (Rectangle 1) */
        header.top-banner {
            background-color: #5C0000;
            box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
            border-radius: 10px;
            min-height: 115px;
            margin-top: 40px;
            margin-bottom: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        header.top-banner h1 {
            color: #FFFFFF;
            font-size: 36px;
            font-weight: 400;
            line-height: 47px;
            margin: 0;
        }

        /* Caixa branca do catálogo (Rectangle 15) */
        main.catalogo-box {
            background-color: #FFFFFF;
            box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
            border-radius: 10px;
            padding: 32px 40px 60px 40px;
            margin-bottom: 50px;
            flex: 1;
        }

        .catalogo-titulo {
            font-size: 36px;
            font-weight: 400;
            line-height: 47px;
            color: #000000;
            text-align: center;
            margin-bottom: 42px;
        }

        /* Grid interna (Frame 13 - largura aproximada de 1078px) */
        .livros-grid-container {
            max-width: 1078px;
            margin: 0 auto;
        }

        /* Card do livro (Rectangle 18) */
        .livro-card {
            background-color: #D5E4FF;
            border-radius: 5px;
            min-height: 225px;
            padding: 26px 20px 24px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .livro-card:hover {
            transform: translateY(-4px);
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.12);
        }

        .livro-card h3 {
            font-size: 20px;
            font-weight: 400;
            line-height: 26px;
            color: #000000;
            margin: 0 0 11px 0;
            word-wrap: break-word;
        }

        .livro-card .autor {
            font-size: 18px;
            font-weight: 400;
            line-height: 24px;
            color: #000000;
            margin: 0;
        }

        .livro-card .disponibilidade {
            font-size: 18px;
            font-weight: 400;
            line-height: 24px;
            color: #000000;
            margin-top: 24px;
            display: block;
        }

        /* Rodapé discreto harmonizado com o layout */
        footer {
            background-color: #5C0000;
            color: #FFFFFF;
            text-align: center;
            padding: 16px;
            font-size: 16px;
            margin-top: auto;
        }

        /* Ajustes para telas menores */
        @media (max-width: 576px) {
            header.top-banner h1,
            .catalogo-titulo {
                font-size: 28px;
                line-height: 36px;
            }
            main.catalogo-box {
                padding: 24px 20px 40px 20px;
            }
        }
    </style>
</head>

<body>

<div class="layout-wrapper">
    <header class="top-banner">
        <h1>Biblioteca Carrilho</h1>
    </header>

    <main class="catalogo-box">
        <h2 class="catalogo-titulo">Venha ver os nossos livros!</h2>

        <div class="livros-grid-container">
            <div class="row g-4 justify-content-start">

            <?php
            include '../site-backend/db.php';

            $sql = "SELECT Livro.*,
                    GREATEST(0, Livro.quantidade - (
                        SELECT COUNT(*)
                        FROM Emprestimo
                        WHERE Emprestimo.livro_id = Livro.id
                        AND Emprestimo.status = 'em andamento'
                    )) AS disponiveis
                    FROM Livro
                    ORDER BY Livro.titulo";

            $result = mysqli_query($connect, $sql);

            if (!$result) {
                echo '<div class="col-12">';
                echo '<p class="alert alert-danger text-center">Não foi possível carregar o catálogo.</p>';
                echo '</div>';
                error_log("Erro na consulta do catálogo: " . mysqli_error($connect));
            } elseif (mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_assoc($result)) {
            ?>

                <!-- col-lg-3 garante 4 cards por linha no desktop, igual ao Figma -->
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <article class="livro-card">
                        <div>
                            <h3><?= htmlspecialchars($row['titulo']) ?></h3>
                            <p class="autor">
                                autor: <?= htmlspecialchars($row['autor']) ?>
                            </p>
                        </div>

                        <span class="disponibilidade">
                            disponível: <?= htmlspecialchars($row['disponiveis']) ?>
                        </span>
                    </article>
                </div>

            <?php
                }

            } else {
            ?>

                <div class="col-12">
                    <p class="text-center fs-5">
                        Nenhum livro cadastrado no momento.
                    </p>
                </div>

            <?php
            }
            ?>

            </div>
        </div>
    </main>
</div>

<footer>
    <p class="mb-0">Biblioteca Carrilho &copy; 2026</p>
</footer>

</body>
</html>
