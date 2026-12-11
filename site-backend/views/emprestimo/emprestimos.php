<?php
require_once __DIR__ . '/../../db.php';

$alerta = '';

if (isset($_POST['cadastrar'])) {
    $livro_id = (int) $_POST['livro_id'];
    $nome_leitor = mysqli_real_escape_string($connect, $_POST['nome_leitor']);
    $data_emprestimo = mysqli_real_escape_string($connect, $_POST['data_emprestimo']);
    $data_devolucao = mysqli_real_escape_string($connect, $_POST['data_devolucao']);
    $status = 'em andamento';

    $sql = "INSERT INTO Emprestimo (livro_id, nome_leitor, data_emprestimo, data_devolucao, status)
            VALUES ($livro_id, '$nome_leitor', '$data_emprestimo', '$data_devolucao', '$status')";

    $disponiveis = mysqli_query($connect, "SELECT quantidade - (SELECT COUNT(*) FROM Emprestimo WHERE livro_id=$livro_id AND status='em andamento') AS total FROM Livro WHERE id=$livro_id");
    $estoque = mysqli_fetch_assoc($disponiveis);

    if ($estoque && $estoque['total'] > 0) {
        mysqli_query($connect, $sql);
        $alerta = '<div class="alerta alerta-sucesso">Empréstimo cadastrado com sucesso!</div>';
    } else {
        $alerta = '<div class="alerta alerta-erro">⚠️ Não foi possível realizar o empréstimo! Todos os exemplares deste livro já estão emprestados.</div>';
    }
}

$livros = mysqli_query($connect, "SELECT * FROM Livro");
$resultado = mysqli_query($connect, "SELECT Emprestimo.*, Livro.titulo FROM Emprestimo INNER JOIN Livro ON Emprestimo.livro_id = Livro.id");
?>

<style>
    .emprestimos-layout {
        display: grid;
        grid-template-columns: 310px 1fr;
        gap: 48px;
        align-items: start;
    }

    /* Alertas de feedback */
    .alerta {
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 18px;
        font-size: 0.92rem;
    }

    .alerta-sucesso {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .alerta-erro {
        background-color: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    /* Coluna Esquerda: Cadastro */
    .coluna-cadastro h2 {
        font-size: 1.75rem;
        font-weight: 500;
        margin-bottom: 24px;
        color: #111111;
    }

    .form-grupo {
        margin-bottom: 18px;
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
    }

    .form-grupo input:focus,
    .form-grupo select:focus {
        border-color: #5e0000;
        box-shadow: 0 0 0 2px rgba(94, 0, 0, 0.15);
    }

    .btn-cadastrar {
        width: 100%;
        margin-top: 10px;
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

    /* Coluna Direita: Lista de Empréstimos */
    .coluna-lista h3 {
        font-size: 1.15rem;
        font-weight: 500;
        margin-bottom: 16px;
        color: #111111;
    }

    .lista-container {
        background-color: #ffffff;
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        max-height: 560px;
        overflow-y: auto;
    }

    .emprestimos-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .emprestimo-card {
        background-color: #d6e4ff;
        border-radius: 6px;
        padding: 18px 14px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 210px;
    }

    .emprestimo-titulo {
        font-size: 1rem;
        font-weight: 600;
        color: #111111;
        margin-bottom: 4px;
    }

    .emprestimo-leitor {
        font-size: 0.88rem;
        color: #222222;
        margin-bottom: 12px;
    }

    .emprestimo-datas {
        font-size: 0.82rem;
        color: #222222;
        line-height: 1.45;
        margin-bottom: 10px;
    }

    .emprestimo-status {
        display: inline-block;
        font-size: 0.78rem;
        padding: 2px 10px;
        border-radius: 999px;
        background-color: rgba(255, 255, 255, 0.65);
        color: #111111;
        margin-bottom: 12px;
    }

    .emprestimo-acoes {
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
        .emprestimos-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .emprestimos-layout {
            grid-template-columns: 1fr;
            gap: 32px;
        }
        .emprestimos-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="emprestimos-layout">
    <!-- Coluna da Esquerda: Formulário -->
    <section class="coluna-cadastro">
        <h2>Cadastro de Empréstimos</h2>

        <?= $alerta ?>

        <form method="POST">
            <div class="form-grupo">
                <label for="livro_id">livro</label>
                <select id="livro_id" name="livro_id" required>
                    <?php while ($livro = mysqli_fetch_assoc($livros)) { ?>
                        <option value="<?= $livro['id'] ?>"><?= htmlspecialchars($livro['titulo']) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grupo">
                <label for="nome_leitor">nome do leitor</label>
                <input type="text" id="nome_leitor" name="nome_leitor" required>
            </div>

            <div class="form-grupo">
                <label for="data_emprestimo">data do empréstimo</label>
                <input type="date" id="data_emprestimo" name="data_emprestimo" required>
            </div>

            <div class="form-grupo">
                <label for="data_devolucao">data de devolução</label>
                <input type="date" id="data_devolucao" name="data_devolucao" required>
            </div>

            <button type="submit" name="cadastrar" class="btn-cadastrar">cadastrar empréstimo</button>
        </form>
    </section>

    <!-- Coluna da Direita: Grid de Empréstimos Cadastrados -->
    <section class="coluna-lista">
        <h3>Empréstimos cadastrados</h3>

        <div class="lista-container">
            <div class="emprestimos-grid">
                <?php while ($emprestimo = mysqli_fetch_assoc($resultado)) { ?>
                    <div class="emprestimo-card">
                        <div>
                            <div class="emprestimo-titulo"><?= htmlspecialchars($emprestimo['titulo']) ?></div>
                            <div class="emprestimo-leitor">leitor: <?= htmlspecialchars($emprestimo['nome_leitor']) ?></div>
                            <div class="emprestimo-datas">
                                retirada: <?= date('d/m/Y', strtotime($emprestimo['data_emprestimo'])) ?><br>
                                devolução: <?= date('d/m/Y', strtotime($emprestimo['data_devolucao'])) ?>
                            </div>
                        </div>

                        <div>
                            <div class="emprestimo-status"><?= htmlspecialchars($emprestimo['status']) ?></div>
                            <div class="emprestimo-acoes">
                                <a href="?pagina=editar-emprestimo&id=<?= $emprestimo['id'] ?>" class="btn-acao btn-editar">Editar</a>
                                <a href="?pagina=excluir-emprestimo&id=<?= $emprestimo['id'] ?>" class="btn-acao btn-excluir" onclick="return confirm('Deseja excluir este empréstimo?')">Excluir</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
