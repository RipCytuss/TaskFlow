
<?php

require_once "config/conexao.php";

// Verificar se recebemos o ID da tarefa
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Tarefa inválida.");
}

$id = (int) $_GET['id'];

// Buscar a tarefa no banco
$sql = "SELECT * FROM tarefas WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$tarefa = $stmt->fetch();

if (!$tarefa) {
    die("Tarefa não encontrada.");
}

// Atualizar a tarefa quando o formulário for enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $data_prazo = !empty($_POST['data_prazo'])
        ? $_POST['data_prazo']
        : null;

    if ($titulo === '') {
        die("O título é obrigatório.");
    }

    $sql = "UPDATE tarefas
            SET titulo = :titulo,
                descricao = :descricao,
                data_prazo = :data_prazo
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':titulo' => $titulo,
        ':descricao' => $descricao,
        ':data_prazo' => $data_prazo,
        ':id' => $id
    ]);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar tarefa - TaskFlow</title>
</head>

<body>

    <h1>Editar tarefa</h1>

    <form method="POST">

        <label for="titulo">Título:</label>

        <input
            type="text"
            id="titulo"
            name="titulo"
            value="<?= htmlspecialchars($tarefa['titulo']) ?>"
            required
        >

        <br><br>

        <label for="descricao">Descrição:</label>

        <textarea
            id="descricao"
            name="descricao"
        ><?= htmlspecialchars($tarefa['descricao'] ?? '') ?></textarea>

        <br><br>

        <label for="data_prazo">Data de prazo:</label>

        <input
            type="date"
            id="data_prazo"
            name="data_prazo"
            value="<?= htmlspecialchars($tarefa['data_prazo'] ?? '') ?>"
        >

        <br><br>

        <button type="submit">Salvar alterações</button>

    </form>

    <br>

    <a href="index.php">Voltar</a>

</body>

</html>
