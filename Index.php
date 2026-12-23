<?php
require_once "config/Conexao.php";

// Buscar todas as Tarefas cadastradas
$sql = "SELECT * FROM tarefas ORDER BY data_criacao DESC";
$stmt = $pdo->query($sql);

$tarefas = $stmt->fetchAll();

// Identificar o filtro selecionado
$filtro = $_GET['status'] ?? 'Todas';

$busca = trim($_GET['busca'] ?? '');

$tarefasExibidas = array_filter($tarefas, function ($tarefa) use ($filtro, $busca) {

    // Verifica o status
    $statusCorresponde = ($filtro === 'Todas' || $tarefa['status'] === $filtro);

    // Verifica o título
    $tituloCorresponde = (
        $busca === '' ||
        stripos($tarefa['titulo'], $busca) !== false
    );

    return $statusCorresponde && $tituloCorresponde;
});

// Configuração da ordenação
$ordem = $_GET['ordem'] ?? 'recentes';

// Opções permitidas
$ordensPermitidas = [
    'recentes',
    'antigas',
    'menor_prazo',
    'maior_prazo'
];

// Valida a opção escolhida
if (!in_array($ordem, $ordensPermitidas)) {
    $ordem = 'recentes';
}

// Ordena as tarefas
usort($tarefasExibidas, function ($a, $b) use ($ordem) {

    switch ($ordem) {

        case 'antigas':
            return $a['id'] <=> $b['id'];

        case 'menor_prazo':
            return ($a['data_prazo'] ?? '9999-12-31')
                <=> ($b['data_prazo'] ?? '9999-12-31');

        case 'maior_prazo':
            return ($b['data_prazo'] ?? '0000-00-00')
                <=> ($a['data_prazo'] ?? '0000-00-00');

        case 'recentes':
        default:
            return $b['id'] <=> $a['id'];
    }
});

// Configuração da paginação
$porPagina = 5;

$paginaAtual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;

if ($paginaAtual < 1) {
    $paginaAtual = 1;
}

// Total de tarefas encontradas
$totalTarefas = count($tarefasExibidas);

// Quantidade de páginas
$totalPaginas = max(1, ceil($totalTarefas / $porPagina));

// Impede acessar uma página inexistente
$paginaAtual = min($paginaAtual, $totalPaginas);

// Calcula de onde começar
$inicio = ($paginaAtual - 1) * $porPagina;

// Separa apenas as tarefas da página atual
$tarefasPaginadas = array_slice(
    array_values($tarefasExibidas),
    $inicio,
    $porPagina
);

// Contar tarefas por status
$totalPendentes = 0;
$totalAndamento = 0;
$totalConcluidas = 0;
$totalAtrasadas = 0;

foreach ($tarefas as $tarefa) {

    if ($tarefa['status'] === 'Pendente') {
        $totalPendentes++;
    }

    elseif ($tarefa['status'] === 'Em andamento') {
        $totalAndamento++;
    }

    elseif ($tarefa['status'] === 'Concluída') {
        $totalConcluidas++;
    }

    if (
    !empty($tarefa['data_prazo']) &&
    $tarefa['data_prazo'] < date('Y-m-d') &&
    $tarefa['status'] !== 'Concluída'
) {
    $totalAtrasadas++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>TaskFlow</title>
</head>
<body>
    <h1>TaskFlow</h1>

    <h2>Gerenciador de tarefas</h2>
        <div class="dashboard">

            <div class="card-dashboard pendentes">
                <h3>Pendentes</h3>
                <p><?= $totalPendentes ?></p>
            </div>

            <div class="card-dashboard andamento">
                <h3>Em andamento</h3>
                <p><?= $totalAndamento ?></p>
            </div>

            <div class="card-dashboard concluidas">
                <h3>Concluídas</h3>
                <p><?= $totalConcluidas ?></p>
            </div>

            <div class="card-dashboard atrasadas">
                <h3>Tarefas atrasadas</h3>
                <p><?= $totalAtrasadas ?></p>
            </div>

        </div>

    <h3>Cadastrar nova tarefa</h3>

    <form action="Criar.php" method="POST">
        <label for="titulo">Título da Tarefa:</label>
        <input type="text" id="titulo" name="titulo" required>

        <br><br>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao"></textarea>

        <br><br>

        <label for="data_prazo">Data de Prazo:</label>
        <input type="date" id="data_prazo" name="data_prazo">
        <br><br>

        <button type="submit">Cadastrar tarefa</button>
    </form>
    <hr>

    <h2>Minhas tarefas</h2>

    <form method="GET" action="index.php" class="form-busca">

    <input
        type="text"
        name="busca"
        placeholder="Pesquisar tarefa pelo título..."
        value="<?= htmlspecialchars($busca) ?>"
    >

    <input
        type="hidden"
        name="status"
        value="<?= htmlspecialchars($filtro) ?>"
    >

        <select name="ordem">
    <option value="recentes" <?= $ordem === 'recentes' ? 'selected' : '' ?>>
        Mais recentes
    </option>

    <option value="antigas" <?= $ordem === 'antigas' ? 'selected' : '' ?>>
        Mais antigas
    </option>

    <option value="menor_prazo" <?= $ordem === 'menor_prazo' ? 'selected' : '' ?>>
        Menor prazo
    </option>

    <option value="maior_prazo" <?= $ordem === 'maior_prazo' ? 'selected' : '' ?>>
        Maior prazo
    </option>
</select>

    <button type="submit">Pesquisar</button>

    <a href="index.php?status=<?= urlencode($filtro) ?>" class="btn-limpar">
    Limpar
    </a>

</form>

<div class="filtros">

    <a class="<?= $filtro === 'Todas' ? 'ativo' : '' ?>"
       href="index.php?status=Todas">
        Todas
    </a>

    <a class="<?= $filtro === 'Pendente' ? 'ativo' : '' ?>"
       href="index.php?status=Pendente">
        Pendentes
    </a>

    <a class="<?= $filtro === 'Em andamento' ? 'ativo' : '' ?>"
       href="index.php?status=Em%20andamento">
        Em andamento
    </a>

    <a class="<?= $filtro === 'Concluída' ? 'ativo' : '' ?>"
       href="index.php?status=Conclu%C3%ADda">
        Concluídas
    </a>

</div>

    <?php if (count($tarefas) > 0):?>
        <?php foreach ($tarefasPaginadas as $tarefa):?>

    <div class="tarefa">

        <h3>
            <?= htmlspecialchars($tarefa['titulo']) ?>
        </h3>

        <p>
            <?= htmlspecialchars($tarefa['descricao'] ?? '') ?>
        </p>

        <p>
            Prazo: <?= htmlspecialchars($tarefa['data_prazo'] ?? 'Não definido') ?>
        </p>

       <span class="status-badge status-<?= $tarefa['status'] === 'Pendente' ? 'pendente' : ($tarefa['status'] === 'Em andamento' ? 'andamento' : 'concluida') ?>">
    <?= htmlspecialchars($tarefa['status']) ?>
        </span>

        <?php if (
    !empty($tarefa['data_prazo']) &&
    $tarefa['data_prazo'] < date('Y-m-d') &&
    $tarefa['status'] !== 'Concluída'
): ?>

    <span class="prazo-badge atrasada">
        Atrasada
    </span>

<?php elseif (!empty($tarefa['data_prazo'])): ?>

    <span class="prazo-badge no-prazo">
        No prazo
    </span>

<?php else: ?>

    <span class="prazo-badge sem-prazo">
        Sem prazo
    </span>

<?php endif; ?>

<form action="status.php" method="POST">

    <input
        type="hidden"
        name="id"
        value="<?= (int) $tarefa['id'] ?>"
    >

    <label for="status_<?= (int) $tarefa['id'] ?>">
        Alterar status:
    </label>

    <select
        name="status"
        id="status_<?= (int) $tarefa['id'] ?>"
    >

        <option value="Pendente"
            <?= $tarefa['status'] === 'Pendente' ? 'selected' : '' ?>>
            Pendente
        </option>

        <option value="Em andamento"
            <?= $tarefa['status'] === 'Em andamento' ? 'selected' : '' ?>>
            Em andamento
        </option>

        <option value="Concluída"
            <?= $tarefa['status'] === 'Concluída' ? 'selected' : '' ?>>
            Concluída
        </option>

    </select>

    <button type="submit">Atualizar status</button>

</form>

        <a class="btn-editar" href="editar.php?id=<?= (int) $tarefa['id'] ?>">
    Editar tarefa
        </a>

        <a class="btn-excluir"
   href="excluir.php?id=<?= (int) $tarefa['id'] ?>"
   onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">
    Excluir tarefa
        </a>

        <hr>

    </div>

<?php endforeach; ?>

<div class="paginacao">

    <?php if ($paginaAtual > 1): ?>
        <a href="?pagina=<?= $paginaAtual + 1 ?>&status=<?= urlencode($filtro) ?>&busca=<?= urlencode($busca) ?>&ordem=<?= urlencode($ordem) ?>">
    Próxima</a>
    <?php endif; ?>

    <span>
        Página <?= $paginaAtual ?> de <?= $totalPaginas ?>
    </span>

    <?php if ($paginaAtual < $totalPaginas): ?>
        <a href="?pagina=<?= $paginaAtual + 1 ?>&status=<?= urlencode($filtro) ?>&busca=<?= urlencode($busca) ?>&ordem=<?= urlencode($ordem) ?>">
            Próxima
        </a>
    <?php endif; ?>

</div>

        <?php else: ?>

            <p>Nenhuma tarefa cadastrada ainda.</p>
        <?php endif; ?>
</body>
</html>