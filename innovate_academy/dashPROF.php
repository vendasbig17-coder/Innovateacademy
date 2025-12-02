<?php require_once 'php/processa_dashPROF.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Professor</title>
    <link rel="stylesheet" href="css/dashPROF.css">
</head>
<style>
    .btn-filtrar {
        background-color: #247CE0;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px 14px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-filtrar:hover {
        background-color: #1a66c4;
    }
</style>

<body>

    <header class="cabecalho-principal">
        <button class="botao-menu" id="botao-menu">
            <img src="IMG/hamburguer.png" alt="Abrir Menu">
        </button>

        <div class="cabecalho-usuario">
            <img src="IMG/professora.jpg" alt="Foto Perfil" class="avatar-usuario">
            <div style="display: flex; flex-direction: column; justify-content: center;">
                <span>Bem-vindo(a), Prof(a) <strong><?= htmlspecialchars($prof_nome) ?></strong></span>
                <span style="font-size: 0.85rem; color: #555; margin-top: 2px;">
                    Turma(s): <strong><?= htmlspecialchars($texto_turmas_prof) ?></strong>
                </span>
            </div>
        </div>

        <div class="cabecalho-acoes">
            <div class="icone-notificacao">
                <img src="IMG/notifica.png" alt="Notificações" class="icone-notifica">
            </div>
            <button class="botao-exportar">Exportar Relatórios</button>
        </div>
    </header>

    <div class="container-principal">
        <nav class="menu-lateral">
            <ul class="menu-lista">
                <li><a href="dashPROF.php" class="ativo"> <img src="IMG/dashboard.png" class="menu-icone">
                        <span>Dashboard</span> </a></li>
                <li><a href="#"> <img src="IMG/relatorios.png" class="menu-icone"> <span>Relatórios</span> </a></li>
                <li><a href="criarJOGO.php"> <img src="IMG/jogos.png" class="menu-icone"> <span>Quiz/Caça
                            Palavras</span> </a></li>
                <li><a href="#"> <img src="IMG/config.png" class="menu-icone"> <span>Configurações</span> </a></li>
                <li style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 10px;">
                    <a href="php/logoutPROF.php">
                        <img src="IMG/logout.png" class="menu-icone"
                            style="filter: brightness(0) invert(1) opacity(0.7);">
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>

        <main class="conteudo-principal">
            <div class="area-conteudo">

                <form class="filtros-cabecalho" method="POST" action="dashPROF.php">
                    <label for="turma" class="label-filtro-cabecalho">Selecionar Turma:</label>
                    <div class="filtros-cabecalho-inputs">
                        <select name="turma_id" id="turma">
                            <option value="0">Todas as Turmas</option>
                            <?php foreach ($turmas as $turma): ?>
                                <option value="<?= $turma['id'] ?>" <?= ($turma['id'] == $filtro_id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($turma['nome_turma']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn-filtrar" type="submit">Filtrar</button>
                        <span class="turma-ativa"><?= htmlspecialchars($filtro_nome) ?></span>
                    </div>
                </form>

                <div class="grid-dashboard">

                    <div class="cartao cartao-kpi">
                        <h3>Total de Alunos</h3>
                        <span class="dado-kpi"><?= htmlspecialchars($total_alunos) ?></span>
                    </div>

                    <div class="cartao cartao-kpi">
                        <h3>Média de Pontos</h3>
                        <span class="dado-kpi" style="color: #2ecc71;"><?= htmlspecialchars($media_pontos) ?> pts</span>
                        <small style="font-size: 0.8rem; color: #666;">Média acumulada por aluno</small>
                    </div>

                    <div class="cartao cartao-kpi">
                        <h3>Taxa de Conclusão</h3>
                        <span class="dado-kpi" style="color: #3498db;"><?= htmlspecialchars($frequencia_pct) ?></span>
                        <small style="font-size: 0.8rem; color: #666;">Tarefas enviadas vs. feitas</small>
                    </div>

                    <div class="cartao cartao-desempenho">
                        <h3>Média de Pontos por Turma</h3>
                        <div style="height: 200px; position: relative;">
                            <canvas id="graficoPontos"></canvas>
                        </div>
                    </div>

                    <div class="cartao cartao-frequencia-geral">
                        <h3>Total de Atividades Realizadas</h3>
                        <div style="height: 200px; position: relative;">
                            <canvas id="graficoFreq"></canvas>
                        </div>
                    </div>

                    <div class="cartao cartao-lista-alunos">
                        <h3>Lista de Alunos (<?= htmlspecialchars($filtro_nome) ?>)</h3>

                        <?php if (empty($lista_alunos)): ?>
                            <p style="color: #666; padding: 10px;">Nenhum aluno encontrado.</p>
                        <?php else: ?>
                            <ul style="padding-left: 20px; max-height: 300px; overflow-y: auto;">
                                <?php foreach ($lista_alunos as $aluno): ?>
                                    <li style="margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px;">
                                        <div style="display:flex; justify-content:space-between; align-items:center;">
                                            <div>
                                                <strong><?= htmlspecialchars($aluno['nome']) ?></strong><br>
                                                <small style="color: #555;"><?= htmlspecialchars($aluno['email']) ?></small>
                                            </div>
                                            <div style="text-align:right;">
                                                <span
                                                    style="background:#eaf2ff; color:#1c3b70; padding:2px 8px; border-radius:10px; font-size:0.85rem; font-weight:bold;">
                                                    <?= number_format($aluno['pontos_total'], 1) ?> pts
                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const botaoMenu = document.getElementById('botao-menu');
        const menuLateral = document.querySelector('.menu-lateral');

        botaoMenu.addEventListener('click', (event) => {
            event.stopPropagation();
            menuLateral.classList.toggle('aberto');
        });

        const labelsTurmas = <?= $json_labels ?>;
        const dadosPontos = <?= $json_pontos ?>;
        const dadosFreq = <?= $json_freq ?>;

        const ctxPontos = document.getElementById('graficoPontos');
        if (ctxPontos) {
            new Chart(ctxPontos, {
                type: 'bar',
                data: {
                    labels: labelsTurmas,
                    datasets: [{
                        label: 'Média de Pontos',
                        data: dadosPontos,
                        backgroundColor: '#247CE0',
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const ctxFreq = document.getElementById('graficoFreq');
        if (ctxFreq) {
            new Chart(ctxFreq, {
                type: 'line',
                data: {
                    labels: labelsTurmas,
                    datasets: [{
                        label: 'Jogos Concluídos (Total)',
                        data: dadosFreq,
                        borderColor: '#2ecc71',
                        backgroundColor: 'rgba(46, 204, 113, 0.2)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }
    </script>
</body>

</html>

</html>