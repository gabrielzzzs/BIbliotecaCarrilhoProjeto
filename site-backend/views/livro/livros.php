<?php
require_once __DIR__ . '/../../db.php';

if (isset($_POST['cadastrar'])) {
    $titulo = mysqli_real_escape_string($connect, $_POST['titulo']);
    $autor = mysqli_real_escape_string($connect, $_POST['autor']); 
    $quantidade = (int) $_POST['quantidade'];

    $sql = "INSERT INTO Livro (titulo, autor, quantidade)
            VALUES ('$titulo', '$autor', '$quantidade')";

    mysqli_query($connect, $sql);
}

$resultado = mysqli_query($connect, "SELECT Livro.*, GREATEST(0, Livro.quantidade - (SELECT COUNT(*) FROM Emprestimo WHERE Emprestimo.livro_id = Livro.id AND Emprestimo.status = 'em andamento')) AS disponiveis FROM Livro");
?>

<style>
    .livros-layout {
        display: grid;
        grid-template-columns: 310px 1fr;
        gap: 48px;
        align-items: start;
    }

    /* Coluna Esquerda: Cadastro */
    .coluna-cadastro h2 {
        font-size: 1.75rem;
        font-weight: 500;
        margin-bottom: 28px;
        color: #111111;
    }

    .form-grupo {
        margin-bottom: 20px;
    }

    .form-grupo label {
        display: block;
        font-size: 1.05rem;
        margin-bottom: 6px;
        color: #111111;
    }

    .form-grupo input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #333333;
        border-radius: 6px;
        background-color: #ffffff;
        font-family: inherit;
        font-size: 1rem;
        outline: none;
    }

    .form-grupo input:focus {
        border-color: #5e0000;
        box-shadow: 0 0 0 2px rgba(94, 0, 0, 0.15);
    }

    .btn-cadastrar {
        width: 100%;
        margin-top: 12px;
        padding: 12px 20px;
        background-color: #c2d6ff;
        color: #111111;
        border: none;
        border-radius: 8px;
        font-family: inherit;
        font-size: 1.05rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-cadastrar:hover {
        background-color: #abc4fc;
    }

    /* Coluna Direita: Lista de Livros */
    .coluna-lista h3 {
        font-size: 1.15rem;
        font-weight: 500;
        margin-bottom: 16px;
        color: #111111;
    }

    #mensagem {
        color: #991b1b;
        font-size: 0.95rem;
        margin-bottom: 12px;
    }

    .lista-container {
        background-color: #ffffff;
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        max-height: 540px;
        overflow-y: auto;
    }

    .livros-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .livro-card {
        background-color: #d6e4ff;
        border-radius: 6px;
        padding: 18px 14px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 170px;
    }

    .livro-titulo {
        font-size: 1rem;
        font-weight: 500;
        color: #111111;
        margin-bottom: 4px;
    }

    .livro-autor {
        font-size: 0.88rem;
        color: #222222;
        margin-bottom: 18px;
    }

    .livro-disponivel {
        font-size: 0.88rem;
        color: #111111;
        margin-bottom: 12px;
    }

    .livro-acoes {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .btn-acao {
        flex: 1;
        padding: 4px 8px;
        border-radius: 6px;
        font-family: inherit;
        font-size: 0.82rem;
        text-decoration: none;
        background: transparent;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-editar {
        border: 1px solid #2563eb;
        color: #2563eb;
    }

    .btn-editar:hover {
        background-color: #2563eb;
        color: #ffffff;
    }

    .btn-excluir {
        border: 1px solid #991b1b;
        color: #991b1b;
    }

    .btn-excluir:hover {
        background-color: #991b1b;
        color: #ffffff;
    }

    /* Responsividade */
    @media (max-width: 1024px) {
        .livros-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .livros-layout {
            grid-template-columns: 1fr;
            gap: 32px;
        }
        .livros-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="livros-layout">
    <!-- Coluna da Esquerda: Formulário -->
    <section class="coluna-cadastro">
        <h2>Cadastro de Livros</h2>

        <form method="POST">
            <div class="form-grupo">
                <label for="titulo">títulos</label>
                <input type="text" id="titulo" name="titulo" required>
            </div>

            <div class="form-grupo">
                <label for="autor">autor</label>
                <input type="text" id="autor" name="autor" required>
            </div>

            <div class="form-grupo">
                <label for="quantidade">quantidade</label>
                <input type="number" id="quantidade" name="quantidade" min="1" required>
            </div>

            <button type="submit" name="cadastrar" class="btn-cadastrar">cadastrar</button>
        </form>
    </section>

    <!-- Coluna da Direita: Grid de Livros Cadastrados -->
    <section class="coluna-lista">
        <h3>Livros cadastrados</h3>
        <p id="mensagem"></p>

        <div class="lista-container">
            <div class="livros-grid">
                <?php while ($livro = mysqli_fetch_assoc($resultado)) { ?>
                    <div class="livro-card">
                        <div>
                            <div class="livro-titulo"><?= htmlspecialchars($livro['titulo']) ?></div>
                            <div class="livro-autor">autor: <?= htmlspecialchars($livro['autor']) ?></div>
                        </div>

                        <div>
                            <div class="livro-disponivel">disponível: <?= $livro['disponiveis'] ?></div>
                            <div class="livro-acoes">
                                <a href="?pagina=editar-livro&id=<?= $livro['id'] ?>" class="btn-acao btn-editar">Editar</a>
                                <button type="button" class="btn-acao btn-excluir" onclick="excluirLivro(<?= $livro['id'] ?>)">Excluir</button>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>

<script>
function excluirLivro(id) {
    if (!confirm('Deseja excluir este livro?')) {
        return;
    }

    fetch('?pagina=excluir-livro&id=' + id)
        .then(response => response.text())
        .then(resultado => {
            if (resultado.includes('sucesso')) {
                alert('Livro excluído com sucesso!');
                window.location.href = '?pagina=livros';
            } else if (resultado.includes('emprestimo')) {
                document.getElementById('mensagem').innerText =
                    'Não é possível excluir este livro porque possui empréstimos vinculados!';
            } else {
                document.getElementById('mensagem').innerText =
                    'Não foi possível excluir o livro.';
            }
        });
}
</script>
