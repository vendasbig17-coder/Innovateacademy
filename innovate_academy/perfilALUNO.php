<?php 
require_once 'php/processa_dashALUNO.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Meu Perfil — Innovate Academy</title>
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
    <div class="greeting">MEUS DADOS</div>
  </div>
</header>

<main class="main">
  <div class="profile-container">
    
    <div class="card">
        <div style="display:flex; align-items:center; gap:20px; margin-bottom:30px; padding-bottom:20px; border-bottom:1px solid #eee;">
            <div class="avatar" style="width:80px; height:80px; border-radius:50%; overflow:hidden; background:#ccc;">
                <img src="https://i.imgur.com/zYIlgBl.png" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div>
                <h1 style="margin:0; font-size:1.5rem;"><?= htmlspecialchars($aluno['nome']) ?></h1>
                <p style="color:var(--muted);">Aluno • <?= htmlspecialchars($aluno_data_json ? json_decode($aluno_data_json)->turma : 'Turma N/A') ?></p>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Nome Completo</label>
                <input type="text" class="form-input" value="<?= htmlspecialchars($aluno['nome']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Data de Nascimento</label>
                <input type="text" class="form-input" value="<?= date('d/m/Y', strtotime($aluno['data_nascimento'])) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Instituição</label>
                <input type="text" class="form-input" value="<?= htmlspecialchars($aluno['instituicao_ensino']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Matrícula</label>
                <input type="text" class="form-input" value="<?= htmlspecialchars($aluno['matricula']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Celular</label>
                <input type="text" class="form-input" value="<?= htmlspecialchars($aluno['celular']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>E-mail</label>
                <input type="text" class="form-input" value="<?= htmlspecialchars($aluno['email']) ?>" readonly>
            </div>
        </div>

        <div class="form-actions">
            <a href="dashALUNO.php" class="btn-secondary">Voltar</a>
            <a href="dadosALUNO.php" class="btn-primary">Editar Informações</a>
        </div>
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
</body>
</html>