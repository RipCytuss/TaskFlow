<?php

require_once "config/Conexao.php";

// Receber os dados do formulário
$titulo = $_POST['titulo'];
$descricao = $_POST['descricao'];
$data_prazo = !empty($_POST['data_prazo']) ? $_POST['data_prazo'] : null;


//Preparar o comando SQL

$sql = "INSERT INTO tarefas (titulo, descricao, data_prazo)
        VALUES (:titulo, :descricao, :data_prazo)";

$stmt = $pdo->prepare($sql);

// Executar o cadastro
$stmt->execute([
    ':titulo' => $titulo,
    ':descricao' => $descricao,
    ':data_prazo' => $data_prazo
]);

// Voltar para a página inicial
header("Location: Index.php");
exit;

?>