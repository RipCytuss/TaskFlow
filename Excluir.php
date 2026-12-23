
<?php

require_once "config/conexao.php";

// Verificar se o ID foi recebido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Tarefa inválida.");
}

$id = (int) $_GET['id'];

// Excluir a tarefa do banco
$sql = "DELETE FROM tarefas WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

// Voltar para a página inicial
header("Location: index.php");
exit;

?>
