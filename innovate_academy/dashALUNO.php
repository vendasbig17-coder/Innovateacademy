<?php
require_once 'php/processa_dashALUNO.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Portal do Aluno — Innovate Academy</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="css/dashALUNO.css">
</head>

<body>

  <aside class="sidebar sidebar-mobile">
    <div>
      <div class="brand">INNOVATE ACADEMY</div>
      <hr style="border:0; border-top:1px solid rgba(255,255,255,0.2); margin-bottom:20px;">

      <nav class="sidebar-nav">
        <a class="active" href="dashALUNO.php">📊 Dashboard</a>
        <a href="tarefaALUNO.php">📁 Tarefas</a>
        <a href="perfilALUNO.php">👤 Meu Perfil</a>
      </nav>
    </div>

    <div style="margin-top:auto;">
      <nav class="sidebar-nav">
        <a href="php/logoutALUNO.php" style="background: rgba(0,0,0,0.1);">
          <img class="menu-icone" src="img/logout.png" alt="sair">Logout
        </a>
      </nav>
      <div style="text-align:center; font-size:12px; opacity:0.6; margin-top:10px;">Versão Aluno 1.0</div>
    </div>
  </aside>

  <header class="topmenu">
    <div class="left">
      <button class="botao-menu" id="botao-menu">
        <img src="IMG/hamburguer.png" alt="Menu">
      </button>

      <div class="greeting" id="topGreeting">BEM-VINDO</div>
    </div>
    <div class="right">
      <a href="perfilALUNO.php" style="text-decoration:none; font-size:1.5rem;">👤</a>
    </div>
  </header>

  <main class="main">
    <div class="grid">

      <section>
        <div class="card">
          <h1>Visão Geral</h1>
          <p style="color:var(--muted);margin-bottom:20px">Acompanhe seu desempenho em tempo real.</p>

          <div class="chart-wrap card"
            style="padding:16px; height: 300px; margin-bottom: 20px; border:none; background:#f9fbff;">
            <h2>Atividades Realizadas (Últimas 5 semanas)</h2>
            <canvas id="freqChart"></canvas>
          </div>

          <div style="display:flex; gap:20px; flex-wrap:wrap;">
            <div class="card" style="flex:1; min-width: 300px; border: 1px solid #eee;">
              <h2 style="margin-bottom:15px; color:var(--primary);">Últimas Atividades</h2>
              <?php if (empty($lista_atividades_recentes)): ?>
                <p style="color:var(--muted); font-size:0.9rem; padding:10px;">Nenhuma atividade realizada recentemente.
                </p>
              <?php else: ?>
                <?php foreach ($lista_atividades_recentes as $ativ): ?>
                  <div class="atividade-item">
                    <div style="font-weight:600; color:var(--text);"><?= htmlspecialchars($ativ['titulo']) ?></div>
                    <span class="atividade-data">
                      <?= ($ativ['tipo'] == 'Quiz') ? '🧩 Quiz' : '📝 Caça-Palavras' ?> •
                      Concluído em: <?= date('d/m H:i', strtotime($ativ['data_realizacao'])) ?>
                    </span>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="card"
              style="flex:1; min-width: 200px; background: linear-gradient(135deg, #0f56a4, #0b4fc8); color:white;">
              <h2 style="color:white; border-bottom:1px solid rgba(255,255,255,0.2); padding-bottom:10px;">Meu Progresso
              </h2>
              <div style="display:flex; justify-content:space-around; margin-top:20px; text-align:center;">
                <div>
                  <strong style="display:block; font-size:2rem;"><?= htmlspecialchars($kpi_presencas) ?></strong>
                  <span style="font-size:0.85rem; opacity:0.8;">Concluídas</span>
                </div>
                <div style="border-left:1px solid rgba(255,255,255,0.2);"></div>
                <div>
                  <strong
                    style="display:block; font-size:2rem; color:#ffbd2e;"><?= htmlspecialchars($kpi_faltas) ?></strong>
                  <span style="font-size:0.85rem; opacity:0.8;">Pendentes</span>
                </div>
              </div>
              <div style="margin-top:20px; font-size:0.8rem; text-align:center; opacity:0.7;">Mantenha suas atividades
                em dia!</div>
            </div>
          </div>
        </div>
      </section>

      <aside style="display:flex; flex-direction:column; gap:20px;">
        <div class="card profile-card" style="text-align:center; padding-top:30px; position:relative; overflow:hidden;">
          <div style="background:var(--primary); height:80px; width:100%; position:absolute; top:0; left:0;"></div>
          <div class="avatar"
            style="width:90px; height:90px; border-radius:50%; background:#fff; margin:0 auto 10px; overflow:hidden; border:4px solid #fff; position:relative; z-index:1; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <img id="avatarImg" src="" alt="avatar" style="width:100%; height:100%; object-fit:cover;">
          </div>
          <div class="profile-name" id="mainName" style="font-weight:800; font-size:1.1rem; color:var(--primary);">...
          </div>
          <div class="profile-meta" id="subName" style="font-size:0.85rem; color:#666; margin-bottom:15px;">...</div>
          <div id="className" style="font-size:0.9rem; font-weight:700; color:#0f56a4; margin-bottom:15px;">...</div>
          <a href="perfilALUNO.php" class="btn" style="width:100%;">Ver Dados Cadastrais</a>
        </div>

        <div class="card" style="text-align: center; border-top: 5px solid #2ecc71;">
          <h3 style="color:var(--text);">Pontuação Total</h3>
          <small style="color:#666; display:block; margin-bottom:10px;">Carteira de Pontos Acumulada</small>
          <span class="dado-kpi" style="font-size: 3rem; font-weight: 800; color: #2ecc71; display: block;">
            <?= htmlspecialchars($kpi_media) ?>
          </span>
        </div>
      </aside>

    </div>
  </main>

  <script>
    let state = <?= $aluno_data_json ?>;

    function applyState() {
      document.getElementById('mainName').textContent = state.name;
      document.getElementById('subName').textContent = `Matrícula: ${state.matricula}`;

      document.getElementById('className').textContent = state.turma;

      document.getElementById('avatarImg').src = state.avatar;

      const firstName = (state.name.split(' ')[0] || state.name).toUpperCase();
      document.getElementById('topGreeting').textContent = 'OLÁ, ' + firstName + '.';
    }

    const ctx = document.getElementById('freqChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: state.chartLabels,
        datasets: [{
          label: 'Jogos Realizados',
          data: state.chartData,
          backgroundColor: '#43A7FF',
          borderRadius: 6,
          barThickness: 20
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { stepSize: 1 } },
          x: { grid: { display: false } }
        }
      }
    });

    applyState();

    const botaoMenu = document.getElementById('botao-menu');
    const sidebar = document.querySelector('.sidebar-mobile');

    botaoMenu.addEventListener('click', (e) => {
      e.stopPropagation();
      sidebar.classList.toggle('aberto');
    });

    document.addEventListener('click', (event) => {
      const isMobile = window.innerWidth <= 1000;
      if (isMobile && sidebar.classList.contains('aberto') && !sidebar.contains(event.target) && !botaoMenu.contains(event.target)) {
        sidebar.classList.remove('aberto');
      }
    });
  </script>
</body>

</html>