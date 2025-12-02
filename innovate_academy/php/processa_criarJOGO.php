<?php

mb_internal_encoding('UTF-8');
session_start();
require_once __DIR__ . '/conexao.php';

// 1. SEGURANÇA
if (!isset($_SESSION['professor_id'])) {
    header('Location: ../loginPROF.html');
    exit;
}
$id_professor_logado = $_SESSION['professor_id'];

// 2. PREPARAÇÃO DE VARIÁVEIS
$page = $_GET['page'] ?? 'menu_principal';
$mensagem_sucesso = $_SESSION['mensagem_sucesso'] ?? '';
unset($_SESSION['mensagem_sucesso']);
$mensagem_erro_sessao = $_SESSION['mensagem_erro'] ?? '';
unset($_SESSION['mensagem_erro']);
$mensagem_erro = ''; 

$poemas_db = [];
$poemas_array_para_json = [];
$poemas_db_json = '{}';

try {
    // FILTRO: Apenas poemas deste professor
    $stmt = $conn->prepare("SELECT id, titulo, texto FROM poema WHERE id_professor = ? ORDER BY titulo");
    $stmt->bind_param("i", $id_professor_logado);
    $stmt->execute();
    $res_poemas = $stmt->get_result();
    
    while ($row = $res_poemas->fetch_assoc()) {
        $poemas_db[$row['id']] = $row['titulo'];
        $poemas_array_para_json[$row['id']] = $row['texto'];
    }
    $poemas_db_json = json_encode($poemas_array_para_json);
    $stmt->close();
} catch (Exception $e) { }

$poemas_filtro = [];
$grades_filtro = [];
$filtro_poema_id = (int) ($_POST['filtro_poema_id'] ?? 0);
$filtro_grade = trim($_POST['filtro_grade'] ?? '');

// Carrega filtros (Apenas dados deste professor)
$sql_filtro_p = "SELECT DISTINCT p.id, p.titulo FROM poema p WHERE p.id_professor = $id_professor_logado ORDER BY p.titulo";
$res_filtro_p = $conn->query($sql_filtro_p);
while ($row = $res_filtro_p->fetch_assoc()) { $poemas_filtro[$row['id']] = $row['titulo']; }

// Filtro de Grades (Baseado nos jogos deste prof)
$sql_filtro_g = "SELECT DISTINCT j.tamanho_grade FROM jogo j JOIN poema p ON j.id_poema = p.id WHERE j.tipo = 'Cacapalavra' AND p.id_professor = $id_professor_logado ORDER BY j.tamanho_grade";
$res_filtro_g = $conn->query($sql_filtro_g);
while ($row = $res_filtro_g->fetch_assoc()) { $grades_filtro[] = $row['tamanho_grade']; }


// ==================================================================
// 3. LÓGICA DE LEITURA (READ)
// ==================================================================

// A. Listagem para Envio de Quiz
$quizzes_para_enviar = [];
if ($page === 'enviar_quiz_lista') {
    $sql = "SELECT j.id, j.titulo, j.missao, p.titulo as poema_titulo 
            FROM jogo j 
            JOIN poema p ON j.id_poema = p.id 
            WHERE j.tipo = 'Quiz' AND p.id_professor = $id_professor_logado";
    
    if ($filtro_poema_id > 0) $sql .= " AND j.id_poema = $filtro_poema_id";
    $sql .= " ORDER BY j.titulo";
    
    $res = $conn->query($sql);
    while ($row = $res->fetch_assoc()) $quizzes_para_enviar[] = $row;
}

// B. Listagem para Envio de Caça-Palavras
$caca_para_enviar = [];
if ($page === 'enviar_caca_lista') {
    $sql = "SELECT j.id, j.titulo, j.missao, j.tamanho_grade, p.titulo as poema_titulo 
            FROM jogo j 
            JOIN poema p ON j.id_poema = p.id 
            WHERE j.tipo = 'Cacapalavra' AND p.id_professor = $id_professor_logado";

    if ($filtro_poema_id > 0) $sql .= " AND j.id_poema = $filtro_poema_id";
    if (!empty($filtro_grade)) $sql .= " AND j.tamanho_grade = '" . $conn->real_escape_string($filtro_grade) . "'";
    
    $sql .= " ORDER BY j.titulo";
    
    $res = $conn->query($sql);
    while ($row = $res->fetch_assoc()) $caca_para_enviar[] = $row;
}

// C. Listagem de Turmas
$turmas_disponiveis = [];
if ($page === 'enviar_selecionar_turma') {
    $sql_turmas = "
        SELECT T.id, T.nome_turma,
            (SELECT COUNT(*) FROM jogo_envio JE WHERE JE.id_turma = T.id AND (JE.data_fim IS NULL OR JE.data_fim > NOW())) AS tem_atividade_ativa
        FROM turma T 
        WHERE T.id_professor = ? 
        ORDER BY T.nome_turma";
    
    $stmt = $conn->prepare($sql_turmas);
    $stmt->bind_param("i", $id_professor_logado);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) $turmas_disponiveis[] = $row;
    $stmt->close();
}

// D. Histórico
$tarefas_enviadas = [];
if ($page === 'enviar_tarefas_enviadas') {
    $sql_hist = "
        SELECT JE.id, J.titulo AS jogo_titulo, J.tipo AS jogo_tipo, T.nome_turma, JE.data_envio
        FROM jogo_envio JE
        JOIN jogo J ON JE.id_jogo = J.id
        JOIN turma T ON JE.id_turma = T.id
        WHERE T.id_professor = ?
        ORDER BY JE.data_envio DESC";
    
    $stmt = $conn->prepare($sql_hist);
    $stmt->bind_param("i", $id_professor_logado);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) $tarefas_enviadas[] = $row;
    $stmt->close();
}

// --- CARREGAR DADOS PARA EDIÇÃO DE ENVIO ---
$envio_para_editar = null;
$lista_jogos_edit = [];
$lista_turmas_edit = [];

if ($page === 'envio_editar') {
    $id_envio = (int)$_GET['id_envio'];

    // 1. Busca os dados do envio (Garante que é do prof logado)
    $sql = "SELECT je.*, t.id_professor 
            FROM jogo_envio je 
            JOIN turma t ON je.id_turma = t.id 
            WHERE je.id = ? AND t.id_professor = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id_envio, $id_professor_logado);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows > 0) {
        $envio_para_editar = $res->fetch_assoc();
        
        // 2. Carrega lista de Jogos desse prof (para o dropdown)
        $res_j = $conn->query("
            SELECT j.id, j.titulo, j.tipo 
            FROM jogo j 
            JOIN poema p ON j.id_poema = p.id 
            WHERE p.id_professor = $id_professor_logado 
            ORDER BY j.titulo
        ");
        while($row = $res_j->fetch_assoc()) $lista_jogos_edit[] = $row;

        // 3. Carrega lista de Turmas desse prof
        $res_t = $conn->query("SELECT id, nome_turma FROM turma WHERE id_professor = $id_professor_logado ORDER BY nome_turma");
        while($row = $res_t->fetch_assoc()) $lista_turmas_edit[] = $row;

    } else {
        $_SESSION['mensagem_erro'] = "Envio não encontrado ou acesso negado.";
        header('Location: ?page=enviar_tarefas_enviadas'); exit;
    }
    $stmt->close();
}

// ==================================================================
// 4. ACTIONS (POST)
// ==================================================================

// --- SALVAR QUIZ ---
if (isset($_POST['action']) && $_POST['action'] === 'salvar_quiz') {
    $conn->begin_transaction();
    try {
        $check = $conn->query("SELECT id FROM poema WHERE id=". (int)$_POST['id_poema'] ." AND id_professor=$id_professor_logado");
        if($check->num_rows == 0) throw new Exception("Poema inválido.");

        $stmt = $conn->prepare("INSERT INTO jogo (id_poema, titulo, tipo, missao) VALUES (?, ?, 'Quiz', ?)");
        $stmt->bind_param("iss", $_POST['id_poema'], $_POST['titulo_quiz'], $_POST['missao']);
        $stmt->execute();
        $id_jogo = $conn->insert_id;
        $stmt->close();

        $perguntas = json_decode($_POST['perguntas_json'] ?? '[]');
        if (empty($perguntas)) throw new Exception("Adicione perguntas.");

        $stmt_p = $conn->prepare("INSERT INTO jogo_quiz_pergunta (id_jogo, texto_pergunta, pontos) VALUES (?, ?, ?)");
        $stmt_r = $conn->prepare("INSERT INTO jogo_quiz_resposta (id_pergunta, texto_resposta, is_correta) VALUES (?, ?, ?)");

        foreach ($perguntas as $p) {
            $pts = !empty($p->pontos) ? $p->pontos : 1.0;
            $stmt_p->bind_param("isd", $id_jogo, $p->texto, $pts);
            $stmt_p->execute();
            $id_p = $conn->insert_id;
            
            $c=1; $stmt_r->bind_param("isi", $id_p, $p->correta, $c); $stmt_r->execute();
            $c=0; foreach ($p->incorretas as $inc) { $stmt_r->bind_param("isi", $id_p, $inc, $c); $stmt_r->execute(); }
        }
        $conn->commit();
        $_SESSION['mensagem_sucesso'] = "Quiz criado!";
        header('Location: ?page=quiz_menu'); exit;
    } catch (Exception $e) {
        $conn->rollback();
        $mensagem_erro = "Erro: " . $e->getMessage();
        $page = 'quiz_criar';
    }
}

// --- ATUALIZAR QUIZ ---
if (isset($_POST['action']) && $_POST['action'] === 'atualizar_quiz') {
    $conn->begin_transaction();
    try {
        $id_jogo = (int)$_POST['id_jogo'];
        $stmt = $conn->prepare("UPDATE jogo SET id_poema=?, titulo=?, missao=? WHERE id=?");
        $stmt->bind_param("issi", $_POST['id_poema'], $_POST['titulo_quiz'], $_POST['missao'], $id_jogo);
        $stmt->execute(); $stmt->close();

        $conn->query("DELETE FROM jogo_quiz_pergunta WHERE id_jogo = $id_jogo");
        $perguntas = json_decode($_POST['perguntas_json'] ?? '[]');
        if (empty($perguntas)) throw new Exception("Sem perguntas.");

        $stmt_p = $conn->prepare("INSERT INTO jogo_quiz_pergunta (id_jogo, texto_pergunta, pontos) VALUES (?, ?, ?)");
        $stmt_r = $conn->prepare("INSERT INTO jogo_quiz_resposta (id_pergunta, texto_resposta, is_correta) VALUES (?, ?, ?)");

        foreach ($perguntas as $p) {
            $pts = !empty($p->pontos) ? $p->pontos : 1.0;
            $stmt_p->bind_param("isd", $id_jogo, $p->texto, $pts);
            $stmt_p->execute();
            $id_p = $conn->insert_id;
            
            $c=1; $stmt_r->bind_param("isi", $id_p, $p->correta, $c); $stmt_r->execute();
            $c=0; foreach ($p->incorretas as $inc) { $stmt_r->bind_param("isi", $id_p, $inc, $c); $stmt_r->execute(); }
        }
        $conn->commit();
        $_SESSION['mensagem_sucesso'] = "Atualizado!";
        header('Location: ?page=quiz_menu'); exit;
    } catch (Exception $e) {
        $conn->rollback();
        $mensagem_erro = $e->getMessage();
        $page = 'quiz_editar';
    }
}

// --- EXCLUIR QUIZ ---
if ($page === 'quiz_excluir') {
    $id = (int)$_GET['id_jogo'];
    // Garante que só apaga se o poema do jogo for do prof logado
    $conn->query("DELETE j FROM jogo j JOIN poema p ON j.id_poema = p.id WHERE j.id = $id AND p.id_professor = $id_professor_logado");
    $_SESSION['mensagem_sucesso'] = "Quiz excluído.";
    header('Location: ?page=quiz_menu'); exit;
}

// --- EDITAR QUIZ (Load) ---
$quiz_para_editar = null;
$perguntas_para_editar_json = '[]';
if ($page === 'quiz_editar') {
    $id = (int)$_GET['id_jogo'];
    // Filtra pelo prof
    $res = $conn->query("SELECT j.* FROM jogo j JOIN poema p ON j.id_poema = p.id WHERE j.id=$id AND p.id_professor = $id_professor_logado");
    if ($res->num_rows > 0) {
        $quiz_para_editar = $res->fetch_assoc();
        $arr_p = [];
        $res_p = $conn->query("SELECT * FROM jogo_quiz_pergunta WHERE id_jogo=$id");
        while($p = $res_p->fetch_assoc()){
            $obj = ['texto'=>$p['texto_pergunta'], 'pontos'=>$p['pontos'], 'correta'=>'', 'incorretas'=>[]];
            $res_r = $conn->query("SELECT * FROM jogo_quiz_resposta WHERE id_pergunta=".$p['id']);
            while($r = $res_r->fetch_assoc()){
                if($r['is_correta']) $obj['correta'] = $r['texto_resposta'];
                else $obj['incorretas'][] = $r['texto_resposta'];
            }
            $arr_p[] = $obj;
        }
        $perguntas_para_editar_json = json_encode($arr_p);
    } else {
        echo "Acesso negado ou jogo não existe."; exit;
    }
}

// --- SALVAR POEMA ---
if (isset($_POST['action']) && $_POST['action'] === 'salvar_poema') {
    $stmt = $conn->prepare("INSERT INTO poema (id_professor, titulo, texto) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_professor_logado, $_POST['titulo'], $_POST['texto']);
    if($stmt->execute()){
        $_SESSION['mensagem_sucesso'] = "Poema salvo!";
        header('Location: ?page=poema_menu'); exit;
    }
}

// --- ATUALIZAR POEMA ---
if (isset($_POST['action']) && $_POST['action'] === 'atualizar_poema') {
    $stmt = $conn->prepare("UPDATE poema SET titulo=?, texto=? WHERE id=? AND id_professor=?");
    $id = (int)$_POST['id_poema'];
    $stmt->bind_param("ssii", $_POST['titulo'], $_POST['texto'], $id, $id_professor_logado);
    $stmt->execute();
    $_SESSION['mensagem_sucesso'] = "Poema atualizado!";
    header('Location: ?page=poema_menu'); exit;
}

// --- EXCLUIR POEMA ---
if ($page === 'poema_excluir') {
    $id = (int)$_GET['id_poema'];
    $conn->query("DELETE FROM poema WHERE id=$id AND id_professor=$id_professor_logado");
    header('Location: ?page=poema_menu'); exit;
}

// --- EDITAR POEMA (Load) ---
$poema_para_editar = null;
if($page === 'poema_editar'){
    $id = (int)$_GET['id_poema'];
    $res = $conn->query("SELECT * FROM poema WHERE id=$id AND id_professor=$id_professor_logado");
    $poema_para_editar = $res->fetch_assoc();
}

// --- AÇÃO: SALVAR CAÇA-PALAVRAS ---
if (isset($_POST['action']) && $_POST['action'] === 'salvar_cacapalavra') {
    $check = $conn->query("SELECT id FROM poema WHERE id=". (int)$_POST['id_poema'] ." AND id_professor=$id_professor_logado");
    if($check->num_rows == 0) { header('Location: ?page=caca_criar'); exit; }

    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO jogo (id_poema, titulo, tipo, missao, tamanho_grade, pontos) VALUES (?, ?, 'Cacapalavra', ?, ?, ?)");
        
        $pontos = !empty($_POST['pontos']) ? $_POST['pontos'] : 10.0;
        $stmt->bind_param("isssd", $_POST['id_poema'], $_POST['titulo'], $_POST['missao'], $_POST['grade'], $pontos);
        
        $stmt->execute();
        $id_jogo = $conn->insert_id;
        
        $stmt_w = $conn->prepare("INSERT INTO jogo_cacapalavra (id_jogo, palavra) VALUES (?, ?)");
        $words = json_decode($_POST['palavras_json']);
        foreach($words as $w){
            $stmt_w->bind_param("is", $id_jogo, $w);
            $stmt_w->execute();
        }
        
        $conn->commit();
        $_SESSION['mensagem_sucesso'] = "Caça-Palavras salvo!";
        header('Location: ?page=caca_menu'); exit;
    } catch(Exception $e) { 
        $conn->rollback(); 
        $mensagem_erro = $e->getMessage(); 
        $page = 'caca_criar'; 
    }
}

// --- AÇÃO: ATUALIZAR CAÇA-PALAVRAS ---
if (isset($_POST['action']) && $_POST['action'] === 'atualizar_cacapalavra') {
    $conn->begin_transaction();
    try {
        $id_jogo = (int)$_POST['id_jogo'];

        $stmt = $conn->prepare("UPDATE jogo SET id_poema=?, titulo=?, missao=?, tamanho_grade=?, pontos=? WHERE id=?");

        $pontos = !empty($_POST['pontos']) ? $_POST['pontos'] : 10.0;
        $stmt->bind_param("isssdi", $_POST['id_poema'], $_POST['titulo'], $_POST['missao'], $_POST['grade'], $pontos, $id_jogo);
        
        $stmt->execute();

        $conn->query("DELETE FROM jogo_cacapalavra WHERE id_jogo = $id_jogo");
        $stmt_w = $conn->prepare("INSERT INTO jogo_cacapalavra (id_jogo, palavra) VALUES (?, ?)");
        $words = json_decode($_POST['palavras_json']);
        foreach($words as $w){
            $stmt_w->bind_param("is", $id_jogo, $w);
            $stmt_w->execute();
        }
        $conn->commit();
        $_SESSION['mensagem_sucesso'] = "Jogo atualizado!";
        header('Location: ?page=caca_menu'); exit;
    } catch(Exception $e) { 
        $conn->rollback(); 
        $mensagem_erro = $e->getMessage(); 
        $page = 'caca_editar'; 
    }
}

// --- EXCLUIR CAÇA-PALAVRAS ---
if ($page === 'caca_excluir') {
    $id = (int)$_GET['id_jogo'];
    $conn->query("DELETE j FROM jogo j JOIN poema p ON j.id_poema = p.id WHERE j.id=$id AND p.id_professor = $id_professor_logado");
    $_SESSION['mensagem_sucesso'] = "Excluído.";
    header('Location: ?page=caca_menu'); exit;
}

// --- EDITAR CAÇA-PALAVRAS (Load) ---
$caca_para_editar = null;
if($page === 'caca_editar'){
    $id = (int)$_GET['id_jogo'];
    $res = $conn->query("SELECT j.* FROM jogo j JOIN poema p ON j.id_poema = p.id WHERE j.id=$id AND p.id_professor = $id_professor_logado");
    if($res->num_rows > 0){
        $caca_para_editar = $res->fetch_assoc();
        $res_w = $conn->query("SELECT palavra FROM jogo_cacapalavra WHERE id_jogo=$id");
        $arr_w = [];
        while($row = $res_w->fetch_assoc()) $arr_w[] = $row['palavra'];
        $palavras_para_editar_json = json_encode($arr_w);
    } else { echo "Acesso negado."; exit; }
}

// --- ENVIO DE JOGO ---
if (isset($_POST['action']) && $_POST['action'] === 'enviar_jogo_turma') {
    $ids_jogos = $_POST['ids_jogos'] ?? [];
    $ids_turmas = $_POST['ids_turmas'] ?? [];
    $inicio = !empty($_POST['data_inicio']) ? $_POST['data_inicio'] : NULL;
    $fim = !empty($_POST['data_fim']) ? $_POST['data_fim'] : NULL;

    if (empty($ids_jogos) || empty($ids_turmas)) {
        header('Location: ?page=enviar_selecionar_turma'); exit;
    }
    $stmt = $conn->prepare("INSERT INTO jogo_envio (id_jogo, id_turma, data_envio, data_inicio, data_fim) VALUES (?, ?, NOW(), ?, ?)");
    foreach($ids_jogos as $j){
        foreach($ids_turmas as $t){
            $stmt->bind_param("iiss", $j, $t, $inicio, $fim);
            $stmt->execute();
        }
    }
    $_SESSION['mensagem_sucesso'] = "Enviado!";
    header('Location: ?page=enviar_menu'); exit;
}

// --- AÇÃO: ATUALIZAR ENVIO ---
if (isset($_POST['action']) && $_POST['action'] === 'atualizar_envio') {
    $id_envio = (int)$_POST['id_envio'];
    $id_jogo  = (int)$_POST['id_jogo'];
    $id_turma = (int)$_POST['id_turma'];
    
    $inicio = !empty($_POST['data_inicio']) ? $_POST['data_inicio'] : NULL;
    $fim    = !empty($_POST['data_fim']) ? $_POST['data_fim'] : NULL;

    $check = $conn->query("SELECT t.id_professor FROM jogo_envio je JOIN turma t ON je.id_turma = t.id WHERE je.id = $id_envio");
    $row = $check->fetch_assoc();

    if($row && $row['id_professor'] == $id_professor_logado){
        $stmt = $conn->prepare("UPDATE jogo_envio SET id_jogo=?, id_turma=?, data_inicio=?, data_fim=? WHERE id=?");
        $stmt->bind_param("iissi", $id_jogo, $id_turma, $inicio, $fim, $id_envio);
        
        if($stmt->execute()){
            $_SESSION['mensagem_sucesso'] = "Envio atualizado com sucesso!";
        } else {
            $_SESSION['mensagem_erro'] = "Erro ao atualizar envio.";
        }
    }
    header('Location: ?page=enviar_tarefas_enviadas'); exit;
}

// --- EXCLUIR ENVIO ---
if ($page === 'envio_excluir') {
    $id_envio = (int)$_GET['id_envio'];
    $check = $conn->query("SELECT t.id_professor FROM jogo_envio je JOIN turma t ON je.id_turma = t.id WHERE je.id = $id_envio");
    $row = $check->fetch_assoc();
    if($row && $row['id_professor'] == $id_professor_logado){
        $conn->query("DELETE FROM jogo_envio WHERE id=$id_envio");
    }
    header('Location: ?page=enviar_tarefas_enviadas'); exit;
}
?>