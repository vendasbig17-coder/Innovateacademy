<?php
require_once 'php/processa_tarefaALUNO.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Innovate Academy - Tarefa</title>
    <link rel="stylesheet" href="css/pag2ESTILO.css?v=5">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <header class="topbar">
        <div class="logo">Innovate Academy</div>

        <nav class="main-nav">
            <ul>
                <li><a href="index.html">Início</a></li>
                <li><a href="dashALUNO.php">Dashboard</a></li>
                <li><a href="tarefaALUNO.php">Tarefas</a></li>
                <li><a href="#">Mais</a></li>
            </ul>
        </nav>

        <a href="dashALUNO.php" class="btn-aluno">Área do aluno</a>

    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Estude, Organize e Desenvolva -<br> Tudo em um só lugar!</h1>
            <p>Funcionalidades que Transformam sua Jornada Acadêmica</p>
            <div class="hero-line"></div>
        </div>
    </section>

    <section class="kanban-section">
        <h2>Innovate Academy – Gamificação EJA</h2>

        <div class="kanban-container">
            <div class="kanban-image">
                <div class="blue-circle"></div>
                <img src="IMG/QUADROkan.png" alt="Pessoa apresentando quadro Kanban">
            </div>

            <div class="kanban-text">
                <h3>Organize suas tarefas com eficiência usando o Quadro Kanban</h3>
                <p>Um sistema de organização visual que facilita o planejamento, execução e monitoramento das suas
                    atividades acadêmicas de forma intuitiva.</p>
                <p class="highlight">✅ Visualize o progresso das suas tarefas em tempo real</p>
                <div class="botoes-prod">
                    <a href="loginALUNO.html" class="btn-acessar">Acesse o Kanban</a>
                </div>
            </div>
        </div>
    </section>

    <section class="tarefas">
        <p><strong>Tarefas do dia.</strong></p>
    </section>

    <section class="cards-tarefas">
        <div class="card">
            <h3>Olá, alunos!</h3>
            <p>
                Hoje nós vamos aprender sobre pontuação, um assunto muito importante para a nossa comunicação escrita.
                Saber usar bem os sinais de pontuação nos ajuda a escrever com clareza, dar sentido às frases e até
                mostrar emoções através do texto.
            </p>
            <div class="prof">
                <img src="https://i.imgur.com/EQJ2d6v.png" alt="Professora">
                <span>Prof(a): <?= htmlspecialchars($nome_professor) ?>.</span>
            </div>
        </div>

        <div class="card">
            <h3><?= htmlspecialchars($jogo_data['titulo']) ?></h3>
            <p>
                <?php if ($jogo_ativo): ?>
                    Esta é a tarefa ativa. Role para baixo para iniciá-la!
                <?php else: ?>
                    O professor ainda não enviou uma tarefa para esta turma.
                <?php endif; ?>
            </p>
            <div class="prof">
                <img src="https://i.imgur.com/EQJ2d6v.png" alt="Professora">
                <span>Prof(a): <?= htmlspecialchars($nome_professor) ?>.</span>
            </div>
        </div>
    </section>

    <section class="historia-pontuacao">
        <div class="historia-container">
            <div class="historia-imagem">
                <img src="IMG/historia_pontuacao.png" alt="História da Pontuação">
            </div>

            <div class="historia-texto">
                <h3>📚 Um pouco de história...</h3>
                <p>
                    Você sabia que a pontuação nem sempre existiu? No início, os textos eram
                    escritos sem espaços e sem sinais de pontuação! Imagine só como era difícil
                    entender alguma coisa... Foi só por volta do século III a.C. que um
                    bibliotecário grego chamado Aristófanes de Bizâncio teve a ideia de criar
                    sinais para indicar pausas nos textos. Ele usava pontos em diferentes posições
                    da linha para indicar se a pausa era curta, média ou longa.
                </p>
                <p>
                    Com o tempo, esses sinais evoluíram até chegarem aos que usamos hoje: ponto
                    final, vírgula, dois-pontos, interrogação, exclamação e muitos outros — cada
                    um com sua função específica para dar ritmo, emoção e sentido às frases.
                </p>
            </div>
        </div>
    </section>

    <section class="quiz-section">

        <?php if ($jogo_ativo): ?>

            <div class="missao-container">
                <h2>Sua missão:</h2>
                <p><?= nl2br(htmlspecialchars($jogo_data['missao'])) ?></p>
            </div>

            <?php if (!empty($jogo_data['poema'])): ?>
                <div class="trecho-container">
                    <p><?= nl2br(htmlspecialchars($jogo_data['poema'])) ?></p>
                </div>
            <?php endif; ?>

            <div class="banner"></div>

            <?php if (isset($jogo_concluido) && $jogo_concluido): ?>
                <div class="aviso-concluido">
                    ✅ Você já realizou esta tarefa, volte quando o professor enviar outra atividade.
                </div>
            <?php endif; ?>

            <?php if ($jogo_data['tipo'] === 'Quiz'): ?>

                <?php $contador = 0; ?>
                <?php foreach ($jogo_data['quiz_perguntas'] as $pergunta): ?>

                    <div class="pergunta-bloco" data-pontos="<?= floatval($pergunta['pontos']) ?>" data-q-index="<?= $contador ?>"
                        style="margin-top: 35px; border-top: 2px solid rgba(255,255,255,0.1); padding-top: 20px;">

                        <h3
                            style="color: #FFFFFF; font-family: 'Inter', sans-serif; font-size: 1.5rem; text-align: center; margin-bottom: 20px;">
                            <?= ($contador + 1) . ". " . htmlspecialchars($pergunta['texto']); ?>
                            <span
                                style="font-size: 0.7em; color: #ffd700; margin-left: 10px; border: 1px solid #ffd700; padding: 2px 8px; border-radius: 10px;">
                                <?= floatval($pergunta['pontos']) ?> pts
                            </span>
                        </h3>

                        <div class="opcoes-container">
                            <?php foreach ($pergunta['respostas'] as $key => $resp): ?>
                                <button class="opcao <?= ($jogo_concluido && $resp['correta']) ? 'certa' : '' ?>"
                                    data-correta="<?= $resp['correta'] ? 'true' : 'false' ?>" data-r-index="<?= $key ?>"
                                    <?= $jogo_concluido ? 'disabled' : '' ?>>
                                    <?php
                                    $icones = ['🌞', '💬', '⭐', '🌙'];
                                    echo $icones[$key % 4] . ' ' . chr(65 + $key) . ') ' . htmlspecialchars($resp['texto']);
                                    ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php $contador++; ?>
                <?php endforeach; ?>

            <?php elseif ($jogo_data['tipo'] === 'Cacapalavra'): ?>

                <h3 style="text-align: center; color: #fff; margin-bottom: 10px;">
                    Caça-Palavras (Valendo <?= floatval($jogo_data['pontos']) ?> pontos)
                </h3>

                <div class="cp-container <?= (isset($jogo_concluido) && $jogo_concluido) ? 'jogo-travado' : '' ?>">

                    <div class="cp-palavras">
                        <h4>Palavras</h4>
                        <div id="lista-palavras-box">
                            <?php foreach ($jogo_data['cp_palavras'] as $index => $palavra): ?>
                                <div class="cp-lista-item" id="pw-<?= $index ?>">
                                    <?= htmlspecialchars($palavra) ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!$jogo_concluido): ?>
                            <button id="btnDesfazer"
                                style="margin-top:20px; padding:10px; background:#1c3b70; color:white; border:none; border-radius:5px; cursor:pointer; width:100%;">↩
                                Desfazer Seleção</button>
                        <?php endif; ?>
                    </div>

                    <div class="cp-tabuleiro">
                        <table class="cp-table" id="tab">
                            <?php foreach ($jogo_data['cp_matriz'] as $y => $row): ?>
                                <tr>
                                    <?php foreach ($row as $x => $letra): ?>
                                        <td class="cp-cell" data-x="<?= $x ?>" data-y="<?= $y ?>">
                                            <?= $letra ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                </div>

                <script>
                    const palavras = <?= json_encode(array_values($jogo_data['cp_palavras']), JSON_UNESCAPED_UNICODE) ?>;

                    const vistos = new Set();
                    let sel = [];
                    let buf = "";

                    function normalize(s) {
                        return (s || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toUpperCase().trim();
                    }

                    const alvo = palavras.map(p => normalize(p));
                    const table = document.getElementById('tab');

                    table.querySelectorAll('td').forEach(td => {
                        td.addEventListener('click', () => {
                            if (td.classList.contains('encontrado')) return;

                            td.classList.add('selecionado');
                            sel.push(td);

                            buf += td.textContent.trim().toUpperCase();

                            for (let i = 0; i < alvo.length; i++) {
                                const pNorm = alvo[i];
                                const pOrig = palavras[i];

                                if (vistos.has(pOrig)) continue;

                                if (buf.endsWith(pNorm)) {

                                    sel.forEach(c => {
                                        c.classList.remove('selecionado');
                                        c.classList.add('encontrado');
                                    });

                                    const listaItens = document.querySelectorAll('.cp-lista-item');
                                    listaItens.forEach(item => {
                                        if (normalize(item.textContent) === pNorm) {
                                            item.classList.add('riscado');
                                        }
                                    });

                                    vistos.add(pOrig);
                                    sel = [];
                                    buf = "";

                                    if (vistos.size === palavras.length) {

                                        const dados = new FormData();
                                        dados.append('id_jogo', <?= $jogo_data['id'] ?>);

                                        fetch('php/concluiJOGO.php', {
                                            method: 'POST',
                                            body: dados
                                        })
                                            .then(() => {
                                                setTimeout(() => {
                                                    alert("🎉 Parabéns! Tarefa concluída!");
                                                    location.reload();
                                                }, 200);
                                            })
                                            .catch(err => console.error("Erro ao salvar:", err));
                                    }

                                    return;
                                }
                            }
                        });
                    });

                    const btnDesfazer = document.getElementById('btnDesfazer');
                    if (btnDesfazer) {
                        btnDesfazer.addEventListener('click', () => {
                            sel.forEach(c => c.classList.remove('selecionado'));
                            sel = [];
                            buf = "";
                        });
                    }
                </script>

            <?php endif; ?>

        <?php else: ?>
            <div class="missao-container">
                <p style="text-align: center; font-size: 1.1rem;">Nenhuma atividade ativa no momento.</p>
            </div>
        <?php endif; ?>
    </section>

    <script>
        // ==========================================
        // LÓGICA DO QUIZ
        // ==========================================
        const questoes = document.querySelectorAll('.pergunta-bloco');
        const opcoes = document.querySelectorAll('.opcao');

        const storageKey = `quiz_resp_${<?= $aluno_id ?>}_${<?= $jogo_data['id'] ?? 0 ?>}`;

        if (questoes.length > 0 && opcoes.length > 0) {

            const totalParaResponder = questoes.length;
            const perguntasRespondidas = new Set();
            let notaAcumulada = 0.0;

            function carregarHistorico() {
                const historico = JSON.parse(localStorage.getItem(storageKey) || '{}');

                questoes.forEach(bloco => {
                    const qIndex = bloco.dataset.qIndex;
                    const rIndexSalvo = historico[qIndex];

                    if (rIndexSalvo !== undefined) {
                        const container = bloco.querySelector('.opcoes-container');
                        const botaoClicado = container.querySelector(`.opcao[data-r-index="${rIndexSalvo}"]`);

                        if (botaoClicado && botaoClicado.dataset.correta === 'false') {
                            botaoClicado.classList.add('errada');
                        }

                        container.classList.add('bloqueado');
                        perguntasRespondidas.add(bloco);
                    }
                });
            }

            opcoes.forEach(botao => {
                botao.addEventListener('click', function () {
                    const container = this.closest('.opcoes-container');
                    const blocoPergunta = this.closest('.pergunta-bloco');

                    if (container.classList.contains('bloqueado')) return;

                    const historico = JSON.parse(localStorage.getItem(storageKey) || '{}');
                    historico[blocoPergunta.dataset.qIndex] = this.dataset.rIndex;
                    localStorage.setItem(storageKey, JSON.stringify(historico));
                    container.querySelectorAll('.opcao').forEach(b => b.classList.remove('certa', 'errada'));

                    if (this.dataset.correta === 'true') {
                        this.classList.add('certa');
                        const pontosDestaQuestao = parseFloat(blocoPergunta.dataset.pontos);
                        notaAcumulada += pontosDestaQuestao;
                    } else {
                        this.classList.add('errada');
                    }

                    container.classList.add('bloqueado');
                    container.querySelectorAll('.opcao').forEach(b => b.disabled = true);
                    perguntasRespondidas.add(blocoPergunta);

                    if (perguntasRespondidas.size === totalParaResponder) {
                        const dados = new FormData();
                        dados.append('id_jogo', <?= $jogo_data['id'] ?? 0 ?>);
                        dados.append('nota', notaAcumulada.toFixed(2));

                        fetch('php/concluiJOGO.php', {
                            method: 'POST', body: dados
                        }).then(() => {
                            setTimeout(() => {
                                alert(`🎉 Quiz Concluído! Sua nota foi: ${notaAcumulada.toFixed(1)}`);
                                location.reload();
                            }, 500);
                        });
                    }
                });
            });

            carregarHistorico();
        }
    </script>

    <footer class="rodape">
        <div class="rodape-container">
            <div class="rodape-coluna-esquerda">
                <h4>Redes-Sociais</h4>
                <div class="icones">
                    <a href="#" class="ico"><img src="IMG/twitter.png" alt="Twitter"></a>
                    <a href="#" class="ico"><img src="IMG/facebook.png" alt="Facebook"></a>
                    <a href="#" class="ico"><img src="IMG/youtube.png" alt="YouTube"></a>
                </div>

                <div class="sobre-bloco">
                    <h4><span class="logo-icon">✳️</span> Sobre o Innovate Academy</h4>
                    <p>Criado por estudantes para estudantes. Inovação, produtividade e educação em uma única
                        plataforma.</p>
                </div>
            </div>

            <div class="rodape-coluna-meio">
                <ul class="links-rodape">
                    <li>📱 para Android</li>
                    <li>🍎 para iOS</li>
                    <li>❓ Ajuda e Suporte</li>
                </ul>
            </div>

            <div class="rodape-coluna-direita">
                <div class="newsletter">
                    <h4>📬 Assine a nossa newsletter</h4>
                    <div class="form-news">
                        <input type="email" placeholder="Digite seu e-mail" aria-label="email">
                        <button type="button">enviar</button>
                    </div>
                </div>
                <div class="imagem-rodape">
                    <img src="IMG/tabletRODAP.png" alt="Tablet" />
                </div>
            </div>
        </div>
    </footer>
</body>

</html>