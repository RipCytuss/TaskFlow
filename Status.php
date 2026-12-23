<?php

require_once "config/conexao.php";

// Verificar se os dados foram enviados
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Requisição inválida.");
}

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;

// Verificar se o ID e o status são válidos
$statusPermitidos = [
    'Pendente',
    'Em andamento',
    'Concluída'
];

if (!is_numeric($id) || !in_array($status, $statusPermitidos, true)) {
    die("Dados inválidos.");
}

// Atualizar o status no banco de dados
$sql = "UPDATE tarefas
        SET status = :status
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':status' => $status,
    ':id' => (int) $id
]);

// Voltar para a página inicial
header("Location: index.php");
exit;

?>
