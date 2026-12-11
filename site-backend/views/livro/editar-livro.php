<?php
require_once __DIR__ . '/../../db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$mensagemSucesso = '';

if (isset($_POST['salvar'])) {
    $titulo = mysqli_real_escape_string($connect, $_POST['titulo']);
    $autor = mysqli_real_escape_string($connect, $_POST['autor']);
    $quantidade = (int) $_POST['quantidade'];

    $sql = "UPDATE Livro 
            SET titulo = '$titulo', autor = '$autor', quantidade = $quantidade 
            WHERE id = $id";

    if (mysqli_query($connect, $sql)) {
        $mensagemSucesso = "Livro atualizado com sucesso!";
    }
}

$resultado = mysqli_query($connect, "SELECT * FROM Livro WHERE id = $id");
$livro = mysqli_fetch_assoc($resultado);
?>

<style>
    .coluna-editar {
        max-width: 310px;
    }

    .coluna-editar h2 {
        font-size: 1.75rem;
        font-weight: 500;
        margin-bottom: 28px;
        color: #111111;
    }

    .alerta-sucesso {
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #34d399;
        padding: 10px 12px;
        border-radius: 6px;
        font-size: 0.95rem;
        margin-bottom: 20px;
    }

    .alerta-erro {
        color: #991b1b;
        font-size: 0.95rem;
        margin-bottom: 16px;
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
        box-sizing: border-box;
    }

    .form-grupo input:focus {
        border-color: #5e0000;
        box-shadow: 0 0 0 2px rgba(94, 0, 0, 0.15);
    }

    .btn-salvar {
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

    .btn-salvar:hover {
        background-color: #abc4fc;
    }

    .btn-voltar {
        display: block;
        width: 100%;
        box-sizing: border-box;
        text-align: center;
        margin-top: 10px;
        padding: 10px 20px;
        background-color: transparent;
        color: #5e0000;
        border: 1px solid #5e0000;
        border-radius: 8px;
        font-family: inherit;
        font-size: 0.95rem;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-voltar:hover {
        background-color: #5e0000;
        color: #ffffff;
    }

    @media (max-width: 768px) {
        .coluna-editar {
            max-width: 100%;
        }
    }
</style>

<section class="coluna-editar">
    <h2>Editar Livro</h2>

    <?php if (!empty($mensagemSucesso)): ?>
        <div class="alerta-sucesso"><?= $mensagemSucesso ?></div>
    <?php endif; ?>

    <?php if ($livro): ?>
        <form method="POST">
            <div class="form-grupo">
                <label for="titulo">título</label>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($livro['titulo']) ?>" required>
            </div>

            <div class="form-grupo">
                <label for="autor">autor</label>
                <input type="text" id="autor" name="autor" value="<?= htmlspecialchars($livro['autor']) ?>" required>
            </div>

            <div class="form-grupo">
                <label for="quantidade">quantidade</label>
                <input type="number" id="quantidade" name="quantidade" value="<?= (int) $livro['quantidade'] ?>" min="1" required>
            </div>

            <button type="submit" name="salvar" class="btn-salvar">salvar alterações</button>
            <a href="?pagina=livros" class="btn-voltar">voltar</a>
        </form>
    <?php else: ?>
        <p class="alerta-erro">Livro não encontrado.</p>
        <a href="?pagina=livros" class="btn-voltar">voltar</a>
    <?php endif; ?>
</section>
