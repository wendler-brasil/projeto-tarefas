
<?php

require __DIR__ . '/config/database.php';

$sql = "SELECT * FROM tarefas ORDER BY id DESC";
$stmt = $pdo->query($sql);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalTarefas = count($tarefas);
$totalConcluidas = 0;
$totalPendentes = 0;

foreach ($tarefas as $tarefa) {
    if ($tarefa['concluida']) {
        $totalConcluidas++;
    } else {
        $totalPendentes++;
    }
}

$erro = $_GET['erro'] ?? '';
$editar = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);
$tarefaEdicao = null;

if ($editar && $editar > 0) {
    $sql = "SELECT * FROM tarefas WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $editar]);
    $tarefaEdicao = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow | Gestão de tarefas</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="layout">

        <aside class="sidebar">

            <div class="logo">
                <div class="logo-icon">T</div>
                <span>TaskFlow</span>
            </div>

            <div class="menu-label">MENU PRINCIPAL</div>

            <nav>
                <a href="#inicio" class="menu-item ativo">
                    <span>▦</span>
                    Visão geral
                </a>

                <a href="#tarefas" class="menu-item">
                    <span>✓</span>
                    Minhas tarefas
                </a>

                <a href="#formulario" class="menu-item">
                    <span>＋</span>
                    Nova tarefa
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="avatar">U</div>
                <div>
                    <strong>Usuário</strong>
                    <small>Área de trabalho</small>
                </div>
            </div>

        </aside>

        <main class="conteudo" id="inicio">

            <header class="topbar">
                <div>
                    <span class="breadcrumb">Workspace / Dashboard</span>
                    <h1>Visão geral</h1>
                    <p>Acompanhe e organize suas atividades.</p>
                </div>

                <a href="#formulario" class="botao-principal">
                    + Nova tarefa
                </a>
            </header>

            <?php if ($erro === 'titulo_vazio'): ?>

                <p class="erro">O título da tarefa não pode ficar vazio.</p>

            <?php elseif ($erro === 'titulo_longo'): ?>

                <p class="erro">O título deve ter no máximo 150 caracteres.</p>

            <?php endif; ?>

            <section class="indicadores">

                <div class="card-indicador">
                    <div class="indicador-topo">
                        <span>Total de tarefas</span>
                        <div class="indicador-icone azul">▦</div>
                    </div>
                    <strong><?= $totalTarefas ?></strong>
                    <small>Tarefas cadastradas</small>
                </div>

                <div class="card-indicador">
                    <div class="indicador-topo">
                        <span>Pendentes</span>
                        <div class="indicador-icone amarelo">◷</div>
                    </div>
                    <strong><?= $totalPendentes ?></strong>
                    <small>Aguardando conclusão</small>
                </div>

                <div class="card-indicador">
                    <div class="indicador-topo">
                        <span>Concluídas</span>
                        <div class="indicador-icone verde">✓</div>
                    </div>
                    <strong><?= $totalConcluidas ?></strong>
                    <small>Atividades finalizadas</small>
                </div>

            </section>

            <section class="painel-formulario" id="formulario">

                <div class="secao-cabecalho">
                    <div>
                        <h2><?= $tarefaEdicao ? 'Editar tarefa' : 'Criar nova tarefa' ?></h2>
                        <p>
                            <?= $tarefaEdicao ? 'Atualize as informações da atividade.' : 'Adicione uma nova atividade à sua lista.' ?>
                        </p>
                    </div>
                </div>

                <form method="POST" action="processa_tarefa.php" class="form-tarefa">

                    <?php if ($tarefaEdicao): ?>
                        <input type="hidden" name="id" value="<?= $tarefaEdicao['id'] ?>">
                    <?php endif; ?>

                    <div class="campo">
                        <label for="titulo">Título da tarefa</label>
                        <input
                            type="text"
                            id="titulo"
                            name="titulo"
                            maxlength="150"
                            placeholder="Ex: Finalizar relatório"
                            value="<?= htmlspecialchars($tarefaEdicao['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                    </div>

                    <div class="campo">
                        <label for="descricao">Descrição</label>
                        <textarea
                            id="descricao"
                            name="descricao"
                            placeholder="Adicione detalhes sobre esta tarefa..."
                        ><?= htmlspecialchars($tarefaEdicao['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="form-acoes">

                        <button
                            type="submit"
                            name="<?= $tarefaEdicao ? 'editar' : '' ?>"
                            class="botao-principal"
                        >
                            <?= $tarefaEdicao ? 'Salvar alterações' : 'Cadastrar tarefa' ?>
                        </button>

                        <?php if ($tarefaEdicao): ?>
                            <a href="index.php" class="botao-secundario">Cancelar</a>
                        <?php endif; ?>

                    </div>

                </form>

            </section>

            <section class="painel-tarefas" id="tarefas">

                <div class="secao-cabecalho">
                    <div>
                        <h2>Suas tarefas</h2>
                        <p>Gerencie todas as suas atividades.</p>
                    </div>

                    <span class="contador"><?= $totalTarefas ?> tarefas</span>
                </div>

                <?php if ($totalTarefas === 0): ?>

                    <div class="estado-vazio">
                        <div class="vazio-icone">✓</div>
                        <h3>Nenhuma tarefa encontrada</h3>
                        <p>Comece adicionando sua primeira tarefa.</p>
                    </div>

                <?php else: ?>

                    <div class="lista-tarefas">

                        <?php foreach ($tarefas as $tarefa): ?>

                            <article class="tarefa">

                                <div class="tarefa-conteudo">

                                    <div class="marcador <?= $tarefa['concluida'] ? 'marcador-concluido' : '' ?>">
                                        <?= $tarefa['concluida'] ? '✓' : '' ?>
                                    </div>

                                    <div class="tarefa-textos">

                                        <h3 class="<?= $tarefa['concluida'] ? 'texto-concluido' : '' ?>">
                                            <?= htmlspecialchars($tarefa['titulo'], ENT_QUOTES, 'UTF-8') ?>
                                        </h3>

                                        <p>
                                            <?= htmlspecialchars($tarefa['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </p>

                                    </div>

                                </div>

                                <div class="tarefa-acoes">

                                    <span class="status <?= $tarefa['concluida'] ? 'status-concluido' : 'status-pendente' ?>">
                                        <?= $tarefa['concluida'] ? 'Concluída' : 'Pendente' ?>
                                    </span>

                                    <a href="index.php?editar=<?= $tarefa['id'] ?>#formulario" class="acao-editar">
                                        Editar
                                    </a>

                                    <?php if (!$tarefa['concluida']): ?>

                                        <form method="POST" action="processa_tarefa.php">
                                            <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">
                                            <button type="submit" name="concluir" class="acao-concluir">
                                                Concluir
                                            </button>
                                        </form>

                                    <?php endif; ?>

                                    <form method="POST" action="processa_tarefa.php"
                                        onsubmit="return confirm('Deseja excluir esta tarefa?')">

                                        <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">
                                        <button type="submit" name="excluir" class="acao-excluir">
                                            Excluir
                                        </button>

                                    </form>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </section>

            <footer class="rodape">
                TaskFlow · Sistema de gerenciamento de tarefas
            </footer>

        </main>

    </div>

</body>
</html>
