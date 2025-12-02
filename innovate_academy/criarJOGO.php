<?php
require_once 'php/processa_criarJOGO.php'; 
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Criação de Jogos - Innovate Academy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="css/estiloCRIACAO.css">
</head>

<body>

    <main class="main">

        <?php if ($page === 'menu_principal'): ?>

            <div class="titulo">CRIAÇÃO DE JOGOS</div>

            <div class="menu-grid-container">
                <div class="menu-card">
                    <div>
                        <h4>Gerenciar Poemas</h4>
                        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        <div class="menu-card-icon"><img src="IMG/poema.png" alt="Poemas"></div>
                        <span>Adicionar, editar ou remover os poemas base.</span>
                    </div>
                    <div class="form-botoes-container">
                        <button class="btn" onclick="location.href='?page=poema_menu'">Acessar</button>
                    </div>
                </div>

                <div class="menu-card">
                    <div>
                        <h4>Gerenciar Quizzes</h4>
                        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        <div class="menu-card-icon"><img src="IMG/quiz.png" alt="Quiz"></div>
                        <span>Criar ou editar jogos de Quiz.</span>
                    </div>
                    <div class="form-botoes-container">
                        <button class="btn" onclick="location.href='?page=quiz_menu'">Acessar</button>
                    </div>
                </div>

                <div class="menu-card">
                    <div>
                        <h4>Gerenciar Caça-Palavras</h4>
                        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        <div class="menu-card-icon"><img src="IMG/cacapalavra.png" alt="Caça-Palavras"></div>
                        <span>Criar jogos de Caça-Palavras.</span>
                    </div>
                    <div class="form-botoes-container">
                        <button class="btn" onclick="location.href='?page=caca_menu'">Acessar</button>
                    </div>
                </div>

                <div class="menu-card">
                    <div>
                        <h4>Enviar Jogo para Aluno</h4>
                        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        <div class="menu-card-icon"><img src="IMG/enviar.png" alt="Enviar Jogo"></div>
                        <span>Atribuir jogos às suas turmas.</span>
                    </div>
                    <div class="form-botoes-container">
                        <button class="btn" onclick="location.href='?page=enviar_menu'">Acessar</button>
                    </div>
                </div>
            </div>
            
            <div style="width: 100%; max-width: 700px; margin: 20px auto; text-align: center;">
                <button class="btn outline" onclick="location.href='dashPROF.php'">⬅ Voltar ao Dashboard</button>
            </div>

        <?php elseif ($page === 'quiz_menu'): ?>
            <div class="titulo">CONTEÚDO DO QUIZ</div>
            <div class="container-grid">
                <form method="post" action="?page=quiz_menu" class="card-fullwidth filter-bar">
                    <div class="bloco-form">
                        <label for="filtro_poema_id">Filtrar por Poema</label>
                        <select class="select" name="filtro_poema_id" id="filtro_poema_id">
                            <option value="0">Todos os Poemas</option>
                            <?php foreach ($poemas_filtro as $id => $titulo): ?>
                                <option value="<?= $id ?>" <?= ($id == $filtro_poema_id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($titulo) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">Filtrar</button>
                    <a href="?page=quiz_menu" class="btn outline">Limpar</a>
                </form>

                <div class="card-fullwidth">
                    <h2 style="color:var(--azul); margin-bottom: 20px;">Quizzes Cadastrados</h2>

                    

                    <?php
                    $sql_quizzes = "
                        SELECT j.id, j.titulo, j.missao, p.titulo as poema_titulo 
                        FROM jogo j 
                        JOIN poema p ON j.id_poema = p.id 
                        WHERE j.tipo = 'Quiz' 
                        AND p.id_professor = $id_professor_logado
                    ";
                    
                    if ($filtro_poema_id > 0) $sql_quizzes .= " AND j.id_poema = $filtro_poema_id";
                    $sql_quizzes .= " ORDER BY j.titulo";
                    
                    $result_quizzes = $conn->query($sql_quizzes);
                    ?>

                    <?php if (!$result_quizzes || $result_quizzes->num_rows === 0): ?>
                        <p>Nenhum quiz encontrado.</p>
                    <?php else: ?>
                        <ul class="item-lista">
                            <?php while ($quiz = $result_quizzes->fetch_assoc()): ?>
                                <li class="list-item">
                                    <div>
                                        <h4><?= htmlspecialchars($quiz['titulo']) ?></h4>
                                        <span>Poema: <?= htmlspecialchars($quiz['poema_titulo'] ?? 'N/A') ?></span>
                                        <span>Missão: <?= htmlspecialchars(mb_strimwidth($quiz['missao'], 0, 70, "...")) ?></span>
                                    </div>
                                    <div class="list-item-botoes">
                                        <button class="btn small outline" onclick="location.href='?page=quiz_editar&id_jogo=<?= $quiz['id'] ?>'">Editar</button>
                                        <button class="btn small btn-danger" onclick="confirmExcluirQuiz(<?= $quiz['id'] ?>, '<?= htmlspecialchars(addslashes($quiz['titulo'])) ?>')">Excluir</button>
                                    </div>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>

                    <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                    <div class="form-botoes-container">
                        <button class="btn" onclick="location.href='?page=quiz_criar'">Criar Novo Quiz</button>
                        <button class="btn small outline" style="float: right;" onclick="location.href='?page=menu_principal'">⬅ Voltar</button>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'quiz_criar' || $page === 'quiz_editar'): ?>
            <div class="titulo">CONTEÚDO DO QUIZ</div>
            
            <form method="post" id="form-quiz" class="card-fullwidth">
                <h2 style="color:var(--azul); margin-bottom: 10px;">
                    <?= $page === 'quiz_editar' ? 'Editar Quiz' : 'Criar Novo Quiz' ?>
                </h2>

                

                <?php if ($page === 'quiz_editar'): ?>
                    <input type="hidden" name="action" value="atualizar_quiz">
                    <input type="hidden" name="id_jogo" value="<?= $quiz_para_editar['id'] ?>">
                <?php else: ?>
                    <input type="hidden" name="action" value="salvar_quiz">
                <?php endif; ?>

                <input type="hidden" id="perguntas_json_input" name="perguntas_json">

                <div class="bloco-form">
                    <label for="id_poema-select">Poema Associado</label>
                    <select class="select" name="id_poema" id="id_poema-select" required>
                        <option value="" disabled selected>Selecione um poema</option>
                        <?php foreach ($poemas_db as $id_poema => $titulo_poema): ?>
                            <option value="<?= $id_poema ?>" <?= ($id_poema == ($quiz_para_editar['id_poema'] ?? '')) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($titulo_poema) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <textarea id="poema-preview" class="textarea text-preview-box" readonly></textarea>
                </div>

                <div class="bloco-form">
                    <label for="titulo_quiz">Título do Quiz</label>
                    <input class="input" type="text" name="titulo_quiz" id="titulo_quiz" value="<?= htmlspecialchars($quiz_para_editar['titulo'] ?? '') ?>" required>
                </div>

                <div class="bloco-form">
                    <label for="missao">Missão</label>
                    <textarea class="textarea" name="missao" id="missao" required><?= htmlspecialchars($quiz_para_editar['missao'] ?? '') ?></textarea>
                </div>

                <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                <h3 style="color:var(--azul); margin-bottom: 15px;">Perguntas do Quiz</h3>

                <div class="card-fullwidth" style="background: var(--azul-claro); padding: 15px; border: 1px dashed var(--azul);">
                    <div class="bloco-form">
                        <label for="input-pergunta">Texto da Pergunta</label>
                        <textarea class="textarea" id="input-pergunta" style="background: #fff; height: 80px;"></textarea>
                    </div>
                    
                    <div class="bloco-form" style="width: 150px; margin-bottom: 10px;">
                        <label for="input-pontos">Pontos (Nota)</label>
                        <input class="input" type="number" id="input-pontos" step="0.1" min="0" value="0.2" style="background: #fff;">
                    </div>

                    <label>Opções de Resposta</label>
                    <input class="input input-correta" type="text" id="input-correta" placeholder="Resposta CORRETA">
                    <input class="input input-incorreta" type="text" id="input-incorreta-1" placeholder="Opção incorreta 1">
                    <input class="input input-incorreta" type="text" id="input-incorreta-2" placeholder="Opção incorreta 2">
                    <input class="input input-incorreta" type="text" id="input-incorreta-3" placeholder="Opção incorreta 3">
                    
                    <div class="form-botoes-container" style="margin-top: 15px; justify-content: flex-start;">
                        <button type="button" class="btn" id="btnAddPergunta" style="width: auto;">Adicionar Pergunta</button>
                    </div>
                </div>

                <div class="bloco-form" style="margin-top: 20px;">
                    <h4>Perguntas Adicionadas:</h4>
                    <ul class="item-lista" id="lista-perguntas"></ul>
                    <p class="contador" id="contador-perguntas">0 perguntas</p>
                </div>

                <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                <div class="form-botoes-container">
                    <button class="btn" type="submit">Salvar</button>
                    <button class="btn outline" type="button" onclick="location.href='?page=quiz_menu'">Cancelar</button>
                </div>
            </form>

        <?php elseif ($page === 'poema_menu'): ?>
            <div class="titulo">CRIAÇÃO DE POEMAS</div>
            <div class="card-fullwidth">
                <h2 style="color:var(--azul); margin-bottom: 20px;">Poemas Cadastrados</h2>
                

                <?php
                $sql_poemas = "SELECT id, titulo, texto FROM poema WHERE id_professor = $id_professor_logado ORDER BY titulo";
                $result_poemas = $conn->query($sql_poemas);
                ?>
                <?php if (!$result_poemas || $result_poemas->num_rows === 0): ?>
                    <p>Nenhum poema criado ainda.</p>
                <?php else: ?>
                    <ul class="item-lista">
                        <?php while ($poema = $result_poemas->fetch_assoc()): ?>
                            <li class="list-item">
                                <div>
                                    <h4><?= htmlspecialchars($poema['titulo']) ?></h4>
                                    <span><?= htmlspecialchars(mb_strimwidth($poema['texto'], 0, 70, "...")) ?></span>
                                </div>
                                <div class="list-item-botoes">
                                    <button class="btn small outline" onclick="location.href='?page=poema_editar&id_poema=<?= $poema['id'] ?>'">Editar</button>
                                    <button class="btn small btn-danger" onclick="confirmExcluirPoema(<?= $poema['id'] ?>, '<?= htmlspecialchars(addslashes($poema['titulo'])) ?>')">Excluir</button>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php endif; ?>
                <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                <div class="form-botoes-container">
                    <button class="btn" onclick="location.href='?page=poema_criar'">Cadastrar Novo Poema</button>
                    <button class="btn small outline" style="float: right;" onclick="location.href='?page=menu_principal'">⬅ Voltar</button>
                </div>
            </div>

        <?php elseif ($page === 'poema_criar' || $page === 'poema_editar'): ?>
            <div class="titulo">CRIAÇÃO DE POEMAS</div>
            <div class="card-fullwidth">
                <h2 style="color:var(--azul); margin-bottom: 10px;"><?= $page === 'poema_editar' ? 'Editar Poema' : 'Cadastrar Novo Poema' ?></h2>
               

                <form method="post">
                    <input type="hidden" name="action" value="<?= $page === 'poema_editar' ? 'atualizar_poema' : 'salvar_poema' ?>">
                    <?php if ($page === 'poema_editar'): ?><input type="hidden" name="id_poema" value="<?= $poema_para_editar['id'] ?>"><?php endif; ?>

                    <div class="bloco-form">
                        <label for="titulo">Título do Poema</label>
                        <input class="input" type="text" name="titulo" id="titulo" value="<?= htmlspecialchars($poema_para_editar['titulo'] ?? '') ?>" required>
                    </div>
                    <div class="bloco-form">
                        <label for="texto">Texto do Poema</label>
                        <textarea class="textarea" name="texto" id="texto" style="height: 250px;" required><?= htmlspecialchars($poema_para_editar['texto'] ?? '') ?></textarea>
                    </div>
                    <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                    <div class="form-botoes-container">
                        <button class="btn" type="submit">Salvar</button>
                        <button class="btn outline" type="button" onclick="location.href='?page=poema_menu'">Cancelar</button>
                    </div>
                </form>
            </div>

        <?php elseif ($page === 'caca_menu'): ?>
            <div class="titulo">CONTEÚDO DO CAÇA-PALAVRAS</div>
            <div class="container-grid">
                <form method="post" action="?page=caca_menu" class="card-fullwidth filter-bar">
                    <div class="bloco-form">
                        <label for="filtro_poema_id">Filtrar por Poema</label>
                        <select class="select" name="filtro_poema_id">
                            <option value="0">Todos os Poemas</option>
                            <?php foreach ($poemas_filtro as $id => $titulo): ?>
                                <option value="<?= $id ?>" <?= ($id == $filtro_poema_id) ? 'selected' : '' ?>><?= htmlspecialchars($titulo) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="bloco-form">
                        <label for="filtro_grade">Filtrar por Grade</label>
                        <select class="select" name="filtro_grade">
                            <option value="">Todas</option>
                            <?php foreach ($grades_filtro as $g): ?>
                                <option value="<?= $g ?>" <?= ($g == $filtro_grade) ? 'selected' : '' ?>><?= htmlspecialchars($g) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">Filtrar</button>
                    <a href="?page=caca_menu" class="btn outline">Limpar</a>
                </form>

                <div class="card-fullwidth">
                    <h2 style="color:var(--azul); margin-bottom: 20px;">Caça-Palavras Cadastrados</h2>
                   
                    
                    <?php
                    $sql_jogos = "
                        SELECT j.id, j.titulo, j.missao, j.tamanho_grade, p.titulo as poema_titulo 
                        FROM jogo j 
                        JOIN poema p ON j.id_poema = p.id 
                        WHERE j.tipo = 'Cacapalavra' 
                        AND p.id_professor = $id_professor_logado
                    ";
                    
                    if ($filtro_poema_id > 0) $sql_jogos .= " AND j.id_poema = $filtro_poema_id";
                    if (!empty($filtro_grade)) $sql_jogos .= " AND j.tamanho_grade = '" . $conn->real_escape_string($filtro_grade) . "'";
                    $sql_jogos .= " ORDER BY j.titulo";
                    
                    $result_jogos = $conn->query($sql_jogos);
                    ?>

                    <?php if (!$result_jogos || $result_jogos->num_rows === 0): ?>
                        <p>Nenhum jogo encontrado.</p>
                    <?php else: ?>
                        <ul class="item-lista">
                            <?php while ($jogo = $result_jogos->fetch_assoc()): ?>
                                <li class="list-item">
                                    <div>
                                        <h4><?= htmlspecialchars($jogo['titulo']) ?> (<?= htmlspecialchars($jogo['tamanho_grade']) ?>)</h4>
                                        <span>Poema: <?= htmlspecialchars($jogo['poema_titulo'] ?? 'N/A') ?></span>
                                    </div>
                                    <div class="list-item-botoes">
                                        <button class="btn small outline" onclick="location.href='?page=caca_editar&id_jogo=<?= $jogo['id'] ?>'">Editar</button>
                                        <button class="btn small btn-danger" onclick="confirmExcluirCaca(<?= $jogo['id'] ?>, '<?= htmlspecialchars(addslashes($jogo['titulo'])) ?>')">Excluir</button>
                                    </div>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>
                    <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                    <div class="form-botoes-container">
                        <button class="btn" onclick="location.href='?page=caca_criar'">Criar Novo</button>
                        <button class="btn small outline" style="float: right;" onclick="location.href='?page=menu_principal'">⬅ Voltar</button>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'caca_criar' || $page === 'caca_editar'): ?>
            <div class="titulo">CONTEÚDO DO CAÇA-PALAVRAS</div>
            <form method="post" id="form-caca" class="card-fullwidth">
                <?php if ($page === 'caca_editar'): ?>
                    <input type="hidden" name="action" value="atualizar_cacapalavra">
                    <input type="hidden" name="id_jogo" value="<?= $caca_para_editar['id'] ?>">
                <?php else: ?>
                    <input type="hidden" name="action" value="salvar_cacapalavra">
                <?php endif; ?>
                <input type="hidden" id="palavras_json_input" name="palavras_json">
                
              

                <div class="bloco-form">
                    <label for="titulo">Título</label>
                    <input class="input" type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($caca_para_editar['titulo'] ?? '') ?>" required>
                </div>
                <div class="bloco-form" style="width: 150px;">
                    <label for="pontos">Valendo (Pontos)</label>
                    <input class="input" type="number" id="pontos" name="pontos" step="0.1" min="0" 
                           value="<?= htmlspecialchars($caca_para_editar['pontos'] ?? '0.2') ?>" required>
                </div>
                <div class="bloco-form">
                    <label for="id_poema-select">Poema</label>
                    <select class="select" name="id_poema" id="id_poema-select" required>
                        <option value="" disabled selected>Selecione</option>
                        <?php foreach ($poemas_db as $id_poema => $titulo_poema): ?>
                            <option value="<?= $id_poema ?>" <?= ($id_poema == ($caca_para_editar['id_poema'] ?? '')) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($titulo_poema) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <textarea id="poema-preview" class="textarea text-preview-box" readonly></textarea>
                </div>
                <div class="bloco-form">
                    <label for="missao">Missão</label>
                    <textarea class="textarea" id="missao" name="missao" style="height: 100px;"><?= htmlspecialchars($caca_para_editar['missao'] ?? '') ?></textarea>
                </div>
                <div class="bloco-form">
                    <label for="grade">Grade</label>
                    <select class="select" id="grade" name="grade">
                        <option value="10x10" <?= ($caca_para_editar['tamanho_grade'] ?? '') == '10x10' ? 'selected' : '' ?>>10x10</option>
                        <option value="12x12" <?= ($caca_para_editar['tamanho_grade'] ?? '') == '12x12' ? 'selected' : '' ?>>12x12</option>
                        <option value="15x15" <?= ($caca_para_editar['tamanho_grade'] ?? '') == '15x15' ? 'selected' : '' ?>>15x15</option>
                    </select>
                </div>
                <div class="bloco-form">
                    <label>Adicionar Palavra</label>
                    <div class="add-palavra-container">
                        <input class="input" type="text" id="palavra" placeholder="Digite a palavra">
                        <button type="button" class="btn small" id="btnAdd">Adicionar</button>
                    </div>
                </div>
                <div class="bloco-form">
                    <h3>Palavras:</h3>
                    <ul class="palavra-lista" id="lista"></ul>
                    <p class="contador" id="contador">0 palavras</p>
                    <button type="button" class="btn outline" id="btnPreview" style="margin-top: 15px;">Visualizar Prévia</button>
                </div>
                <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                <div class="form-botoes-container">
                    <button type="submit" class="btn">Salvar</button>
                    <button class="btn outline" type="button" onclick="location.href='?page=caca_menu'">Cancelar</button>
                </div>
            </form>

        <?php elseif ($page === 'enviar_menu'): ?>
            <div class="titulo">ENVIAR JOGOS</div>
            <div class="menu-grid-container menu-envio" style="max-width: 1100px;">
                <div class="menu-card" style="text-align: center;">
                    <div>
                        <h4>Enviar um Quiz</h4>
                        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        <span>Selecione um Quiz para enviar.</span>
                    </div>
                    <div class="form-botoes-container">
                        <button class="btn" onclick="location.href='?page=enviar_quiz_lista'">Selecionar</button>
                    </div>
                </div>
                <div class="menu-card" style="text-align: center;">
                    <div>
                        <h4>Enviar um Caça-Palavras</h4>
                        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        <span>Selecione um Caça-Palavras para enviar.</span>
                    </div>
                    <div class="form-botoes-container">
                        <button class="btn" onclick="location.href='?page=enviar_caca_lista'">Selecionar</button>
                    </div>
                </div>
                <div class="menu-card" style="text-align: center;">
                    <div>
                        <h4>Jogos ativos</h4>
                        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        <span>Tarefas já enviadas.</span>
                    </div>
                    <div class="form-botoes-container">
                        <button class="btn" onclick="location.href='?page=enviar_tarefas_enviadas'">Ver Atividades</button>
                    </div>
                </div>
            </div>
            <div style="width: 100%; max-width: 700px; margin: 20px auto; text-align: center;">
                <button class="btn outline" onclick="location.href='?page=menu_principal'">⬅ Voltar</button>
            </div>

        <?php elseif ($page === 'enviar_quiz_lista'): ?>
            <div class="titulo">ENVIAR QUIZ</div>
            <div class="container-grid">
                <form method="post" action="?page=enviar_quiz_lista" class="card-fullwidth filter-bar">
                    <div class="bloco-form">
                        <label>Filtrar por Poema</label>
                        <select class="select" name="filtro_poema_id">
                            <option value="0">Todos</option>
                            <?php foreach ($poemas_filtro as $id => $titulo): ?>
                                <option value="<?= $id ?>" <?= ($id == $filtro_poema_id) ? 'selected' : '' ?>><?= htmlspecialchars($titulo) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">Filtrar</button>
                </form>

                <form method="post" action="?page=enviar_selecionar_turma">
                    <div class="card-fullwidth">
                        <h2 style="color:var(--azul); margin-bottom: 20px;">Selecione o Quiz</h2>
                        <?php if (empty($quizzes_para_enviar)): ?>
                            <p>Nenhum quiz encontrado.</p>
                        <?php else: ?>
                            <ul class="selectable-grid">
                                <?php foreach ($quizzes_para_enviar as $quiz): ?>
                                    <li class="selectable-list-item">
                                        <input type="radio" name="jogo_id" value="<?= $quiz['id'] ?>" id="quiz_<?= $quiz['id'] ?>" required>
                                        <div onclick="document.getElementById('quiz_<?= $quiz['id'] ?>').checked = true;">
                                            <h4><?= htmlspecialchars($quiz['titulo']) ?></h4>
                                            <span>Poema: <?= htmlspecialchars($quiz['poema_titulo'] ?? 'N/A') ?></span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        <div class="form-botoes-container">
                            <button type="submit" class="btn" <?= empty($quizzes_para_enviar) ? 'disabled' : '' ?>>Próximo</button>
                            <button class="btn outline" type="button" onclick="location.href='?page=enviar_menu'">Voltar</button>
                        </div>
                    </div>
                </form>
            </div>

        <?php elseif ($page === 'enviar_caca_lista'): ?>
            <div class="titulo">ENVIAR CAÇA-PALAVRAS</div>
            <div class="container-grid">
                <form method="post" action="?page=enviar_caca_lista" class="card-fullwidth filter-bar">
                    <div class="bloco-form">
                        <label>Filtrar por Poema</label>
                        <select class="select" name="filtro_poema_id">
                            <option value="0">Todos</option>
                            <?php foreach ($poemas_filtro as $id => $titulo): ?>
                                <option value="<?= $id ?>" <?= ($id == $filtro_poema_id) ? 'selected' : '' ?>><?= htmlspecialchars($titulo) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="bloco-form">
                        <label>Filtrar por Grade</label>
                        <select class="select" name="filtro_grade">
                            <option value="">Todas</option>
                            <?php foreach ($grades_filtro as $g): ?>
                                <option value="<?= $g ?>" <?= ($g == $filtro_grade) ? 'selected' : '' ?>><?= htmlspecialchars($g) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">Filtrar</button>
                    <a href="?page=enviar_caca_lista" class="btn outline">Limpar</a>
                </form>

                <form method="post" action="?page=enviar_selecionar_turma">
                    <div class="card-fullwidth">
                        <h2 style="color:var(--azul); margin-bottom: 20px;">Selecione o Caça-Palavras</h2>
                        <?php if (empty($caca_para_enviar)): ?>
                            <p>Nenhum jogo encontrado.</p>
                        <?php else: ?>
                            <ul class="selectable-grid">
                                <?php foreach ($caca_para_enviar as $jogo): ?>
                                    <li class="selectable-list-item">
                                        <input type="radio" name="jogo_id" value="<?= $jogo['id'] ?>" id="caca_<?= $jogo['id'] ?>" required>
                                        <div onclick="document.getElementById('caca_<?= $jogo['id'] ?>').checked = true;">
                                            <h4><?= htmlspecialchars($jogo['titulo']) ?> (<?= htmlspecialchars($jogo['tamanho_grade']) ?>)</h4>
                                            <span>Poema: <?= htmlspecialchars($jogo['poema_titulo'] ?? 'N/A') ?></span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        <div class="form-botoes-container">
                            <button type="submit" class="btn">Próximo</button>
                            <button class="btn outline" type="button" onclick="location.href='?page=enviar_menu'">Voltar</button>
                        </div>
                    </div>
                </form>
            </div>

        <?php elseif ($page === 'enviar_selecionar_turma'): ?>
            <div class="titulo">SELECIONAR TURMA</div>
            <div class="card-fullwidth">
                <h2 style="color:var(--azul);">Atribuir Jogo a:</h2>
                <form method="post" action="?page=acao_enviar_jogo">
                    <input type="hidden" name="action" value="enviar_jogo_turma">
                    <?php if(!empty($_POST['jogo_id'])): ?>
                        <input type="hidden" name="ids_jogos[]" value="<?= $_POST['jogo_id'] ?>">
                    <?php endif; ?>

                    <div class="bloco-form" style="margin: 20px 0; padding: 15px; border: 1px solid #ddd;">
                        <label>Validade (Opcional)</label>
                        <div class="input-grid">
                            <div><label>Início</label><input class="input" type="datetime-local" name="data_inicio"></div>
                            <div><label>Fim</label><input class="input" type="datetime-local" name="data_fim"></div>
                        </div>
                    </div>

                    <ul class="selectable-grid" style="display: block;">
                    <?php if (empty($turmas_disponiveis)): ?>
                        <p>Nenhuma turma cadastrada. É necessário cadastrar uma turma para prosseguir.</p>
                    <?php else: ?>
                        <?php foreach ($turmas_disponiveis as $turma): ?>
                            <?php 
                                $ocupada = ($turma['tem_atividade_ativa'] > 0); 
                            ?>
                            
                            <li class="selectable-list-item" style="<?= $ocupada ? 'opacity: 0.6; background-color: #f9f9f9; cursor: not-allowed;' : '' ?>">
                                
                                <input type="checkbox" 
                                    name="ids_turmas[]" 
                                    value="<?= $turma['id'] ?>" 
                                    id="turma_<?= $turma['id'] ?>"
                                    <?= $ocupada ? 'disabled' : '' ?>> <div onclick="<?= $ocupada ? '' : "document.getElementById('turma_{$turma['id']}').checked = !document.getElementById('turma_{$turma['id']}').checked;" ?>">
                                    
                                    <h4><?= htmlspecialchars($turma['nome_turma']) ?></h4>
                                    
                                    <?php if ($ocupada): ?>
                                        <span style="color: #d9534f; font-weight: bold;">⛔ Há uma atividade ativa</span>
                                        <span style="font-size: 0.8rem;">Aguarde o prazo encerrar.</span>
                                    <?php else: ?>
                                        <span style="color: #28a745;">✔ Disponível</span>
                                        <span style="font-size: 0.8rem;">Clique para selecionar.</span>
                                    <?php endif; ?>
                                    
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </ul>

                    <div class="form-botoes-container" style="margin-top: 20px;">
                        <button type="submit" class="btn">Enviar</button>
                        <button type="button" class="btn outline" onclick="location.href='?page=enviar_menu'">Voltar</button>
                    </div>
                </form>
            </div>

<?php elseif ($page === 'envio_editar'): ?>
            <div class="titulo">EDITAR ENVIO</div>
            <div class="card-fullwidth">
                <h2 style="color:var(--azul); margin-bottom: 20px;">Alterar Detalhes da Tarefa</h2>
                
                <form method="post">
                    <input type="hidden" name="action" value="atualizar_envio">
                    <input type="hidden" name="id_envio" value="<?= $envio_para_editar['id'] ?>">

                    <div class="bloco-form">
                        <label>Jogo Selecionado</label>
                        <select class="select" name="id_jogo" required>
                            <?php foreach ($lista_jogos_edit as $j): ?>
                                <option value="<?= $j['id'] ?>" <?= ($j['id'] == $envio_para_editar['id_jogo']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($j['titulo']) ?> (<?= htmlspecialchars($j['tipo']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="bloco-form">
                        <label>Turma Selecionada</label>
                        <select class="select" name="id_turma" required>
                            <?php foreach ($lista_turmas_edit as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= ($t['id'] == $envio_para_editar['id_turma']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['nome_turma']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="bloco-form" style="margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 8px;">
                        <label style="display:block; margin-bottom:10px;">Alterar Prazos (Opcional)</label>
                        <div class="input-grid">
                            <div>
                                <label>Data de Início</label>
                                <input class="input" type="datetime-local" name="data_inicio" 
                                       value="<?= $envio_para_editar['data_inicio'] ? date('Y-m-d\TH:i', strtotime($envio_para_editar['data_inicio'])) : '' ?>">
                            </div>
                            <div>
                                <label>Data de Fim (Prazo)</label>
                                <input class="input" type="datetime-local" name="data_fim" 
                                       value="<?= $envio_para_editar['data_fim'] ? date('Y-m-d\TH:i', strtotime($envio_para_editar['data_fim'])) : '' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-botoes-container" style="margin-top: 20px;">
                        <button type="submit" class="btn">Salvar Alterações</button>
                        <button type="button" class="btn outline" onclick="location.href='?page=enviar_tarefas_enviadas'">Cancelar</button>
                    </div>
                </form>
            </div>

        <?php elseif ($page === 'enviar_tarefas_enviadas'): ?>
            <div class="titulo">JOGOS ATIVOS</div>
            <div class="card-fullwidth">
                <h2 style="color:var(--azul);">Tarefas Enviadas</h2>
                <?php if (empty($tarefas_enviadas)): ?>
                    <p>Nenhuma tarefa enviada ainda.</p>
                <?php else: ?>
                    <ul class="item-lista">
                        <?php foreach ($tarefas_enviadas as $t): ?>
                            <li class="list-item">
                                <div>
                                    <h4><?= htmlspecialchars($t['jogo_titulo']) ?> (<?= htmlspecialchars($t['jogo_tipo']) ?>)</h4>
                                    <span>Turma: <strong><?= htmlspecialchars($t['nome_turma']) ?></strong></span>
                                    <span>Enviado em: <?= date('d/m/Y H:i', strtotime($t['data_envio'])) ?></span>
                                </div>
                                <div class="list-item-botoes">
                                    <button class="btn small outline" onclick="location.href='?page=envio_editar&id_envio=<?= $t['id'] ?>'">Editar</button>
                                    
                                    <button class="btn small btn-danger" onclick="confirmExcluirEnvio(<?= $t['id'] ?>, '<?= htmlspecialchars(addslashes($t['jogo_titulo'])) ?>', '<?= htmlspecialchars(addslashes($t['nome_turma'])) ?>')">Excluir</button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <div class="form-botoes-container" style="margin-top: 20px;">
                    <button class="btn outline" onclick="location.href='?page=enviar_menu'">Voltar</button>
                </div>
            </div>

        <?php endif; ?>

    </main>

    <div class="modal-overlay" id="editQuizModal">
        <div class="modal-content" style="width: 600px; text-align: left;">
            <h2>Editar Pergunta</h2>
            <div class="bloco-form">
                <label>Texto</label><textarea class="textarea" id="edit-pergunta" style="height: 100px;"></textarea>
            </div>
            
            <div class="bloco-form" style="margin-bottom: 10px;">
                <label>Pontos</label>
                <input class="input" type="number" id="edit-pontos" step="0.1" min="0">
            </div>
            <label>Correta</label><input class="input" type="text" id="edit-correta">
            <label>Incorretas</label>
            <input class="input" type="text" id="edit-incorreta-1">
            <input class="input" type="text" id="edit-incorreta-2">
            <input class="input" type="text" id="edit-incorreta-3">
            <div class="modal-botoes" style="margin-top: 20px;">
                <button type="button" class="btn" id="btnSalvarEdicaoQuiz">Salvar</button>
                <button type="button" class="btn outline" id="btnFecharModalQuiz">Cancelar</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="previewModal">
        <div class="modal-content">
            <h2>Pré-visualização</h2>
            <div id="preview-grid-container"></div>
            <div class="modal-botoes">
                <button type="button" class="btn" id="btnRegenerar">Embaralhar</button>
                <button type="button" class="btn outline" id="btnFecharModal">Fechar</button>
            </div>
        </div>
    </div>

    <script>
    const poemasData = <?= $poemas_db_json ?? '{}' ?>;
    
    let perguntas = <?= $perguntas_para_editar_json ?? '[]' ?>;
    let palavras = <?= $palavras_para_editar_json ?? '[]' ?>;

    (function() {
        const select = document.getElementById('id_poema-select');
        const preview = document.getElementById('poema-preview');
        
        if (select && preview) {
            function mostrarPoema() {
                const idSelecionado = select.value;
                if (poemasData[idSelecionado]) {
                    preview.value = poemasData[idSelecionado];
                    preview.style.display = 'block';
                } else {
                    preview.value = '';
                    preview.style.display = 'none';
                }
            }
            select.addEventListener('change', mostrarPoema);
            mostrarPoema();
        }
    })();

    function confirmExcluirQuiz(id, titulo) {
        if (confirm(`Tem certeza que deseja excluir o quiz "${titulo}"?`)) {
            location.href = '?page=quiz_excluir&id_jogo=' + id;
        }
    }
    function confirmExcluirPoema(id, titulo) {
        if (confirm(`Tem certeza que deseja excluir o poema "${titulo}"?`)) {
            location.href = '?page=poema_excluir&id_poema=' + id;
        }
    }
    function confirmExcluirCaca(id, titulo) {
        if (confirm(`Tem certeza que deseja excluir o jogo "${titulo}"?`)) {
            location.href = '?page=caca_excluir&id_jogo=' + id;
        }
    }
    function confirmExcluirEnvio(envioId, jogoTitulo, turmaNome) {
        if (confirm(`Tem certeza que deseja remover o envio de "${jogoTitulo}" para a turma "${turmaNome}"?`)) {
            location.href = '?page=envio_excluir&id_envio=' + envioId;
        }
    }

    /* ===============================================================
       LÓGICA DO CAÇA-PALAVRAS
       =============================================================== */
    document.addEventListener('DOMContentLoaded', function() {
        const formCaca = document.getElementById('form-caca');
        
        if (formCaca) {
            const grade = document.getElementById('grade');
            const palavraInput = document.getElementById('palavra');
            const btnAdd = document.getElementById('btnAdd');
            const lista = document.getElementById('lista');
            const contador = document.getElementById('contador');
            const hiddenPalavrasInput = document.getElementById('palavras_json_input');
            
            const modal = document.getElementById('previewModal');
            const btnPreview = document.getElementById('btnPreview');
            const btnFecharModal = document.getElementById('btnFecharModal');
            const btnRegenerar = document.getElementById('btnRegenerar');
            const gridContainer = document.getElementById('preview-grid-container');

            function limitePorGrade() {
                const tamanho = grade.value;
                if (tamanho === '10x10') return 8;
                if (tamanho === '12x12') return 12;
                if (tamanho === '15x15') return 18;
                return 10;
            }

            function atualizarContador() {
                const limite = limitePorGrade();
                contador.textContent = `${palavras.length}/${limite} palavras`;
                contador.style.color = palavras.length > limite ? 'red' : 'green';
            }

            function renderizarLista() {
                lista.innerHTML = '';
                palavras.forEach(p => {
                    const li = document.createElement('li');
                    li.className = 'palavra-item'; 
                    
                    const span = document.createElement('span');
                    span.textContent = p;
                    
                    const btnDel = document.createElement('button');
                    btnDel.type = 'button';
                    btnDel.innerHTML = '&times;';
                    btnDel.className = 'btn-remove-item'; 
                    btnDel.onclick = () => removerPalavra(p);
                    
                    li.appendChild(span);
                    li.appendChild(btnDel);
                    lista.appendChild(li);
                });
                atualizarContador();
            }

            function adicionarPalavra() {
                const limite = limitePorGrade();
                if (palavras.length >= limite) {
                    alert(`Limite de ${limite} palavras atingido.`);
                    palavraInput.value = '';
                    return;
                }
                
                const texto = palavraInput.value.trim().toUpperCase();
                if (!texto) return;
                
                if (palavras.includes(texto)) {
                    alert('Palavra já adicionada.');
                } else {
                    palavras.push(texto);
                    renderizarLista();
                }
                palavraInput.value = '';
                palavraInput.focus();
            }

            function removerPalavra(p) {
                palavras = palavras.filter(w => w !== p);
                renderizarLista();
            }

            btnAdd.addEventListener('click', adicionarPalavra);
            
            palavraInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault(); 
                    adicionarPalavra();
                }
            });
            
            grade.addEventListener('change', atualizarContador);

            formCaca.addEventListener('submit', (e) => {
                const limite = limitePorGrade();
                if (palavras.length === 0) {
                    alert('Adicione pelo menos uma palavra.');
                    e.preventDefault();
                    return;
                }
                if (palavras.length > limite) {
                    alert(`Muitas palavras! O limite é ${limite}.`);
                    e.preventDefault();
                    return;
                }
                hiddenPalavrasInput.value = JSON.stringify(palavras);
            });

            renderizarLista();


            const alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
            const dirs = [[1, 0], [0, 1], [1, 1]]; 

            function normalizeWord(word) {
                return word.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toUpperCase();
            }

            function placeWord(grid, word) {
                const size = grid.length;
                const wordAscii = normalizeWord(word);
                const len = wordAscii.length;
                if (len > size) return null; 

                for (let t = 0; t < 100; t++) {
                    const [dx, dy] = dirs[Math.floor(Math.random() * dirs.length)];
                    const x = Math.floor(Math.random() * size);
                    const y = Math.floor(Math.random() * size);

                    const xEnd = x + dx * (len - 1);
                    const yEnd = y + dy * (len - 1);
                    
                    if (xEnd < 0 || xEnd >= size || yEnd < 0 || yEnd >= size) continue;

                    let canPlace = true;
                    let cellsToPlace = [];
                    
                    for (let i = 0; i < len; i++) {
                        const cx = x + dx * i;
                        const cy = y + dy * i;
                        const char = wordAscii[i];
                        
                        if (grid[cy][cx] !== '.' && grid[cy][cx] !== char) {
                            canPlace = false;
                            break;
                        }
                        cellsToPlace.push({x: cx, y: cy, char: char});
                    }

                    if (canPlace) {
                        cellsToPlace.forEach(c => grid[c.y][c.x] = c.char);
                        return cellsToPlace; 
                    }
                }
                return null; 
            }

            function generatePreview() {
                const gradeVal = grade.value; 
                const size = parseInt(gradeVal.split('x')[0]);

                let grid = Array(size).fill(null).map(() => Array(size).fill('.'));
                let placedCoords = new Set();

                const palavrasCopia = [...palavras].sort((a, b) => b.length - a.length); 
                
                palavrasCopia.forEach(word => {
                    const cells = placeWord(grid, word);
                    if (cells) {
                        cells.forEach(c => placedCoords.add(`${c.y}-${c.x}`));
                    }
                });

                for (let y = 0; y < size; y++) {
                    for (let x = 0; x < size; x++) {
                        if (grid[y][x] === '.') {
                            grid[y][x] = alphabet[Math.floor(Math.random() * alphabet.length)];
                        }
                    }
                }

                let html = '<table class="preview-grid">';
                for (let y = 0; y < size; y++) {
                    html += '<tr>';
                    for (let x = 0; x < size; x++) {
                        const isWord = placedCoords.has(`${y}-${x}`);
                        html += `<td class="${isWord ? 'destaque' : ''}">${grid[y][x]}</td>`;
                    }
                    html += '</tr>';
                }
                html += '</table>';
                gridContainer.innerHTML = html;
                modal.classList.add('ativo');
            }

            if (btnPreview) btnPreview.addEventListener('click', generatePreview);
            if (btnRegenerar) btnRegenerar.addEventListener('click', generatePreview);
            if (btnFecharModal) btnFecharModal.addEventListener('click', () => modal.classList.remove('ativo'));
            window.addEventListener('click', (e) => { if(e.target === modal) modal.classList.remove('ativo'); });
        }
    });

    /* ===============================================================
       LÓGICA DO QUIZ
       =============================================================== */
    document.addEventListener('DOMContentLoaded', function() {
        const formQuiz = document.getElementById('form-quiz');

        if (formQuiz) {
            const btnAddPergunta = document.getElementById('btnAddPergunta');
            const listaPerguntas = document.getElementById('lista-perguntas');
            const contadorPerguntas = document.getElementById('contador-perguntas');
            const hiddenPerguntasInput = document.getElementById('perguntas_json_input');

            const inputP = document.getElementById('input-pergunta');
            const inputPts = document.getElementById('input-pontos'); 
            const inputC = document.getElementById('input-correta');
            const inputI1 = document.getElementById('input-incorreta-1');
            const inputI2 = document.getElementById('input-incorreta-2');
            const inputI3 = document.getElementById('input-incorreta-3');

            const editModal = document.getElementById('editQuizModal');
            const btnSalvarEdit = document.getElementById('btnSalvarEdicaoQuiz');
            const btnFecharEdit = document.getElementById('btnFecharModalQuiz');
            
            const editP = document.getElementById('edit-pergunta');
            const editPts = document.getElementById('edit-pontos'); 
            const editC = document.getElementById('edit-correta');
            const editI1 = document.getElementById('edit-incorreta-1');
            const editI2 = document.getElementById('edit-incorreta-2');
            const editI3 = document.getElementById('edit-incorreta-3');


            function renderizarPerguntas() {
                listaPerguntas.innerHTML = '';
                let totalPontos = 0; 

                if (perguntas.length === 0) {
                    listaPerguntas.innerHTML = '<p style="color:#666;">Nenhuma pergunta adicionada.</p>';
                }

                perguntas.forEach((p, index) => {
                    const pts = parseFloat(p.pontos || 0);
                    totalPontos += pts;

                    const li = document.createElement('li');
                    li.className = 'list-item';
                    
                    li.innerHTML = `
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <h4>${index + 1}. ${p.texto}</h4>
                                <span style="background:#eef3f8; color:var(--azul); padding:2px 8px; border-radius:4px; font-size:0.8rem; font-weight:bold;">
                                    ${pts} pts
                                </span>
                            </div>
                            <div style="font-size: 0.85rem; margin-top: 5px;">
                                <span style="color:green; margin-right: 10px;">✓ ${p.correta}</span>
                                <span style="color:red;">✖ ${p.incorretas.join(', ')}</span>
                            </div>
                        </div>
                        <div class="list-item-botoes">
                            <button type="button" class="btn small outline btn-editar-quiz" data-idx="${index}">Editar</button>
                            <button type="button" class="btn small btn-danger btn-excluir-quiz" data-idx="${index}">Excluir</button>
                        </div>
                    `;
                    listaPerguntas.appendChild(li);
                });
                
                contadorPerguntas.innerHTML = `${perguntas.length} perguntas <br> (Total: <strong>${totalPontos}</strong> pontos)`;

                document.querySelectorAll('.btn-excluir-quiz').forEach(btn => {
                    btn.onclick = (e) => removerPergunta(e.target.dataset.idx);
                });
                document.querySelectorAll('.btn-editar-quiz').forEach(btn => {
                    btn.onclick = (e) => abrirModalEdicao(e.target.dataset.idx);
                });
            }

            function adicionarPergunta() {
                const txt = inputP.value.trim();
                const pts = inputPts.value.trim();
                const cor = inputC.value.trim();
                const inc1 = inputI1.value.trim();
                const inc2 = inputI2.value.trim();
                const inc3 = inputI3.value.trim();

                if(!txt || !cor || !inc1 || !inc2 || !inc3 || !pts) {
                    alert('Preencha todos os campos, incluindo a pontuação.');
                    return;
                }

                perguntas.push({
                    texto: txt,
                    pontos: pts,
                    correta: cor,
                    incorretas: [inc1, inc2, inc3]
                });

                inputP.value = ''; 
                inputPts.value = '1.0';
                inputC.value = ''; 
                inputI1.value = ''; inputI2.value = ''; inputI3.value = '';
                
                renderizarPerguntas();
            }

            function removerPergunta(index) {
                if(confirm('Remover esta pergunta?')) {
                    perguntas.splice(index, 1);
                    renderizarPerguntas();
                }
            }

            function abrirModalEdicao(index) {
                const p = perguntas[index];
                editP.value = p.texto;
                editPts.value = p.pontos || 1.0;
                editC.value = p.correta;
                editI1.value = p.incorretas[0];
                editI2.value = p.incorretas[1];
                editI3.value = p.incorretas[2];

                editModal.dataset.idx = index;
                editModal.classList.add('ativo');
            }

            function salvarEdicao() {
                const index = editModal.dataset.idx;
                const txt = editP.value.trim();
                const pts = editPts.value.trim(); 
                const cor = editC.value.trim();
                const inc1 = editI1.value.trim();
                const inc2 = editI2.value.trim();
                const inc3 = editI3.value.trim();

                if(!txt || !cor || !inc1 || !inc2 || !inc3 || !pts) {
                    alert('Preencha todos os campos.');
                    return;
                }

                perguntas[index] = {
                    texto: txt,
                    pontos: pts, 
                    correta: cor,
                    incorretas: [inc1, inc2, inc3]
                };

                editModal.classList.remove('ativo');
                renderizarPerguntas();
            }

            if(btnAddPergunta) btnAddPergunta.addEventListener('click', adicionarPergunta);
            if(btnSalvarEdit) btnSalvarEdit.addEventListener('click', salvarEdicao);
            if(btnFecharEdit) btnFecharEdit.addEventListener('click', () => editModal.classList.remove('ativo'));

            formQuiz.addEventListener('submit', (e) => {
                if(perguntas.length === 0) {
                    alert('Adicione pelo menos uma pergunta para salvar o Quiz.');
                    e.preventDefault();
                    return;
                }
                hiddenPerguntasInput.value = JSON.stringify(perguntas);
            });

            renderizarPerguntas();
        }
    });
</script>

    <div id="toast-area" class="toast-container"></div>

    <script>
        function showToast(message, type = 'success') {
            const area = document.getElementById('toast-area');
            const toast = document.createElement('div');
            
            toast.className = `toast-msg toast-${type}`;
            
            // const icon = type === 'success' ? '✅ ' : '⚠️ ';
            
            toast.textContent = message; 
            
            area.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 4500);
        }
        const msgSucesso = "<?= !empty($mensagem_sucesso) ? addslashes($mensagem_sucesso) : '' ?>";
        const msgErro = "<?= !empty($mensagem_erro) ? addslashes($mensagem_erro) : (!empty($mensagem_erro_sessao) ? addslashes($mensagem_erro_sessao) : '') ?>";

        window.addEventListener('DOMContentLoaded', () => {
            if (msgSucesso) {
                showToast(msgSucesso, 'success');
            }
            if (msgErro) {
                showToast(msgErro, 'error');
            }
        });
    </script>

    </body>
    <?php 
$conn->close(); ?>
</html>