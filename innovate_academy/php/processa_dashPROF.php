<?php
session_start();
mb_internal_encoding('UTF-8');
require_once __DIR__ . '/conexao.php';

if (!isset($_SESSION['professor_id'])) {
    header('Location: ../loginPROF.html');
    exit;
}
$prof_id = $_SESSION['professor_id'];
$prof_nome = $_SESSION['professor_nome'];

// -------------------------------------------------------------
// CABEÇALHO
// -------------------------------------------------------------
$texto_turmas_prof = "Nenhuma turma atribuída";
try {
    $stmt = $conn->prepare("SELECT nome_turma FROM turma WHERE id_professor = ?");
    $stmt->bind_param("i", $prof_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $nomes = [];
    while ($row = $res->fetch_assoc()) {
        $nomes[] = $row['nome_turma'];
    }
    if (!empty($nomes))
        $texto_turmas_prof = implode(", ", $nomes);
    $stmt->close();
} catch (Exception $e) {
}


// -------------------------------------------------------------
// DADOS DO DASHBOARD
// -------------------------------------------------------------

$turmas = [];
$res_t = $conn->query("SELECT id, nome_turma FROM turma ORDER BY nome_turma");
while ($row = $res_t->fetch_assoc()) {
    $turmas[] = $row;
}

$filtro_id = (int) ($_POST['turma_id'] ?? 0);
$filtro_nome = "Todas as Turmas";

$sql_join_turma = "";
$sql_where = "";

if ($filtro_id > 0) {
    foreach ($turmas as $t) {
        if ($t['id'] == $filtro_id)
            $filtro_nome = $t['nome_turma'];
    }
    $sql_where_matricula = " WHERE m.id_turma = $filtro_id ";
    $sql_where_turma = " WHERE id = $filtro_id ";
    $sql_where_envio = " WHERE id_turma = $filtro_id ";
} else {
    $sql_where_matricula = "";
    $sql_where_turma = "";
    $sql_where_envio = "";
}

// =============================================================
// CÁLCULO DOS KPIs
// =============================================================

$total_alunos = 0;
$media_pontos = 0;
$frequencia_pct = 0;
$lista_alunos = [];

// Gráficos
$grafico_turmas_labels = [];
$grafico_turmas_pontos = [];
$grafico_turmas_freq = [];

try {
    $sql_alunos = "SELECT COUNT(DISTINCT id_aluno) as total FROM matricula m $sql_where_matricula";
    $res = $conn->query($sql_alunos);
    $total_alunos = $res->fetch_assoc()['total'];

    $sql_media = "
        SELECT AVG(an.nota) as media_geral
        FROM aluno_nota an
        JOIN matricula m ON an.id_aluno = m.id_aluno
        $sql_where_matricula
    ";
    $res_media = $conn->query($sql_media);
    $row_media = $res_media->fetch_assoc();
    $media_pontos = $row_media['media_geral'] ? number_format($row_media['media_geral'], 1) : "0.0";

    $sql_envios = "SELECT COUNT(*) as total FROM jogo_envio $sql_where_envio";
    $envios_feitos = $conn->query($sql_envios)->fetch_assoc()['total'];

    $where_freq = $filtro_id > 0 ? "WHERE id_turma = $filtro_id" : "";
    $sql_freq = "SELECT COUNT(*) as total FROM aluno_frequencia $where_freq";
    $atividades_concluidas = $conn->query($sql_freq)->fetch_assoc()['total'];

    $total_esperado = $envios_feitos * $total_alunos;
    if ($total_esperado > 0) {
        $frequencia_pct = ($atividades_concluidas / $total_esperado) * 100;
        $frequencia_pct = number_format($frequencia_pct, 0) . "%";
    } else {
        $frequencia_pct = "0%";
    }

    $sql_lista = "
        SELECT a.nome, a.email, a.matricula, COALESCE(an.nota, 0) as pontos_total
        FROM aluno a
        JOIN matricula m ON a.id = m.id_aluno
        LEFT JOIN aluno_nota an ON a.id = an.id_aluno
        $sql_where_matricula
        ORDER BY a.nome ASC
    ";
    $res_lista = $conn->query($sql_lista);
    while ($row = $res_lista->fetch_assoc()) {
        $lista_alunos[] = $row;
    }

    $t_where = $filtro_id > 0 ? "WHERE t.id = $filtro_id" : "";

    $sql_grafico = "
        SELECT t.nome_turma, 
               AVG(COALESCE(an.nota, 0)) as media_pontos,
               COUNT(DISTINCT af.id) as total_atividades
        FROM turma t
        LEFT JOIN matricula m ON t.id = m.id_turma
        LEFT JOIN aluno_nota an ON m.id_aluno = an.id_aluno
        LEFT JOIN aluno_frequencia af ON t.id = af.id_turma
        $t_where
        GROUP BY t.id
        ORDER BY t.nome_turma
    ";
    $res_graf = $conn->query($sql_grafico);
    while ($row = $res_graf->fetch_assoc()) {
        $grafico_turmas_labels[] = $row['nome_turma'];
        $grafico_turmas_pontos[] = number_format($row['media_pontos'], 1);
        $grafico_turmas_freq[] = $row['total_atividades'];
    }

} catch (Exception $e) {
}

$json_labels = json_encode($grafico_turmas_labels);
$json_pontos = json_encode($grafico_turmas_pontos);
$json_freq = json_encode($grafico_turmas_freq);

$conn->close();
?>