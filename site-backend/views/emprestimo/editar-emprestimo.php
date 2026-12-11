<?php
require_once __DIR__ . '/../../db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$mensagemSucesso = '';

if (isset($_POST['salvar'])) {
    $nome_leitor = mysqli_real_escape_string($connect, $_POST['nome_leitor']);
    $data_emprestimo = mysqli_real_escape_string($connect, $_POST['data_emprestimo']);
    $data_devolucao = mysqli_real_escape_string($connect, $_POST['data_devolucao']);
    $status = mysqli_real_escape_string($connect, $_POST['status']);

    $sql = "UPDATE Emprestimo SET
            nome_leitor = '$nome_leitor',
            data_emprestimo = '$data_emprestimo',
            data_devolucao = '$data_devolucao',
            status = '$status'
            WHERE id = $id";

    if (mysqli_query($connect, $sql)) {
        $mensagemSucesso = "Empréstimo atualizado com sucesso!";
    }
}

$resultado = mysqli_query($connect, "SELECT Emprestimo.*, Livro.titulo 
                                     FROM Emprestimo 
                                     INNER JOIN Livro ON Emprestimo.livro_id = Livro.id 
                                     WHERE Emprestimo.id = $id");
$emprestimo = mysqli_fetch_assoc($resultado);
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

    .livro-destaque {
        background-color: #d6e4ff;
        padding: 10px 12px;
        border-radius: 6px;
        margin-bottom: 20px;
        color: #111111;
        font-size: 1rem;
    }

    .livro-destaque span {
        display: block;
        font-size: 0.85rem;
        color: #333333;
        margin-bottom: 2px;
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

    .form-grupo input,
    .form-grupo select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #333333;
        border-radius: 6px;
        background-color: #ffffff;
        font-family: inherit;
        font-size: 1rem;
        color: #111111;
        outline: none;
        box-sizing: border-box;
    }

    .form-grupo input:focus,
    .form-grupo select:focus {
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
    <h2>Editar Empréstimo</h2>

    <?php if (!empty($mensagemSucesso)): ?>
        <div class="alerta-sucesso"><?= $mensagemSucesso ?></div>
    <?php endif; ?>

    <?php if ($emprestimo): ?>
        <div class="livro-destaque">
            <span>livro:</span>
            <strong><?= htmlspecialchars($emprestimo['titulo']) ?></strong>
        </div>

        <form method="POST">
            <div class="form-grupo">
                <label for="nome_leitor">nome do leitor</label>
                <input type="text" id="nome_leitor" name="nome_leitor"
                       value="<?= htmlspecialchars($emprestimo['nome_leitor']) ?>" required>
            </div>

            <div class="form-grupo">
                <label for="data_emprestimo">data do empréstimo</label>
                <input type="date" id="data_emprestimo" name="data_emprestimo"
                       value="<?= htmlspecialchars($emprestimo['data_emprestimo']) ?>" required>
            </div>

            <div class="form-grupo">
                <label for="data_devolucao">data de devolução</label>
                <input type="date" id="data_devolucao" name="data_devolucao"
                       value="<?= htmlspecialchars($emprestimo['data_devolucao']) ?>" required>
            </div>

            <div class="form-grupo">
                <label for="status">status</label>
                <select id="status" name="status">
                    <option value="em andamento" <?= $emprestimo['status'] == 'em andamento' ? 'selected' : '' ?>>
                        em andamento
                    </option>
                    <option value="devolvido" <?= $emprestimo['status'] == 'devolvido' ? 'selected' : '' ?>>
                        devolvido
                    </option>
                </select>
            </div>

            <button type="submit" name="salvar" class="btn-salvar">salvar alterações</button>
            <a href="?pagina=emprestimos" class="btn-voltar">voltar</a>
        </form>
    <?php else: ?>
        <p class="alerta-erro">Empréstimo não encontrado.</p>
        <a href="?pagina=emprestimos" class="btn-voltar">voltar</a>
    <?php endif; ?>
</section>
