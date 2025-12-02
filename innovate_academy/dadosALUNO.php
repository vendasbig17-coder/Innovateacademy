<?php
require_once 'php/processa_dashALUNO.php';
$turma_nome = json_decode($aluno_data_json)->turma;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Editar Dados — Innovate Academy</title>
    <link rel="stylesheet" href="css/dashALUNO.css">
</head>

<body>

    <aside class="sidebar sidebar-mobile">
        <div>
            <div class="brand">INNOVATE ACADEMY</div>
            <hr style="border:0; border-top:1px solid rgba(255,255,255,0.2); margin-bottom:20px;">
            <nav class="sidebar-nav">
                <a href="dashALUNO.php">📊 Dashboard</a>
                <a href="tarefaALUNO.php">📁 Tarefas</a>
                <a class="active" href="perfilALUNO.php">👤 Meu Perfil</a>
            </nav>
        </div>
        <div style="margin-top:auto;">
            <nav class="sidebar-nav">
                <a href="php/logoutALUNO.php" style="background: rgba(0,0,0,0.1);">
                    <img class="menu-icone" src="img/logout.png" alt="sair">Logout
                </a>
            </nav>
        </div>
    </aside>

    <header class="topmenu">
        <div class="left">
            <button class="botao-menu" id="botao-menu"><img src="IMG/hamburguer.png" alt="Menu"></button>
            <div class="greeting">EDITAR DADOS</div>
        </div>
    </header>

    <main class="main">
        <div class="profile-container">

            <div class="card">
                <h1 style="font-size:1.4rem; margin-bottom:20px; border-bottom:1px solid #eee; padding-bottom:15px;">
                    Alterar Informações Pessoais</h1>

                <form action="php/atualiza_dadosALUNO.php" method="POST">

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="nome">Nome Completo</label>
                            <input type="text" id="nome" name="nome" class="form-input"
                                value="<?= htmlspecialchars($aluno['nome']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="data_nascimento">Data de Nascimento</label>
                            <input type="date" id="data_nascimento" name="data_nascimento" class="form-input"
                                value="<?= $aluno['data_nascimento'] ?>">
                        </div>

                        <div class="form-group">
    <label for="celular">Celular</label>
    <input type="text" id="celular" name="celular" class="form-input" 
           value="<?= htmlspecialchars($aluno['celular']) ?>" 
           maxlength="15">
</div>

                        <div class="form-group full-width">
                            <label for="instituicao">Instituição de Ensino</label>
                            <input type="text" id="instituicao" name="instituicao_ensino" class="form-input"
                                value="<?= htmlspecialchars($aluno['instituicao_ensino']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Matrícula (Não alterável)</label>
                            <input type="text" class="form-input" value="<?= htmlspecialchars($aluno['matricula']) ?>"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label>Turma (Não alterável)</label>
                            <input type="text" class="form-input" value="<?= htmlspecialchars($turma_nome) ?>" readonly>
                        </div>

                        <div class="form-group full-width"
                            style="background:#fff3cd; color:#856404; padding:15px; border-radius:8px; border:1px solid #ffeeba;">
                            <strong>Atenção:</strong> Para alterar seu E-mail ou Senha, entre em contato com a
                            secretaria ou utilize a opção de recuperação de senha na tela de login.
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="perfilALUNO.php" class="btn-secondary">Cancelar</a>
                        <button type="submit" class="btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            </div>

        </div>
    </main>

    <script>
        const botaoMenu = document.getElementById('botao-menu');
        const sidebar = document.querySelector('.sidebar-mobile');
        botaoMenu.addEventListener('click', (e) => { e.stopPropagation(); sidebar.classList.toggle('aberto'); });
        document.addEventListener('click', (event) => {
            if (window.innerWidth <= 1000 && sidebar.classList.contains('aberto') && !sidebar.contains(event.target) && !botaoMenu.contains(event.target)) {
                sidebar.classList.remove('aberto');
            }
        });
    </script>

    <script src="js/mascaras.js"></script>

</body>

</html>