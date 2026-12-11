<?php
require_once __DIR__ . '/../../db.php';

$id = (int) ($_GET['id'] ?? 0);

$sql = "DELETE FROM Emprestimo WHERE id=$id";

if (mysqli_query($connect, $sql)) {
    echo "Empréstimo excluído com sucesso!";
} else {
    echo "Não foi possível excluir o empréstimo.";
}
?>
