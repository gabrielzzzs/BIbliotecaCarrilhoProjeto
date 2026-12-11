} else {
    echo "Erro SQL: " . mysqli_error($connect);
}<?php
require_once __DIR__ . '/../../db.php';

$id = (int) ($_GET['id'] ?? $_GET['Id'] ?? 0);

$sql = "DELETE FROM Livro WHERE id=$id";

if (mysqli_query($connect, $sql)) {
    if (mysqli_affected_rows($connect) > 0) {
        echo "sucesso";
    } else {
        echo "nao_encontrado";
    }
} else {
    if (mysqli_errno($connect) == 1451) {
        echo "emprestimo";
    } else {
        echo "erro";
    }
}
?>
