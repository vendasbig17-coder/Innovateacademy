<?php

session_start();
mb_internal_encoding('UTF-8');
require_once __DIR__ . '/conexao.php';

if (!isset($_SESSION['aluno_id'])) {
    header('Location: loginALUNO.html');
    exit;
}

$aluno_id = $_SESSION['aluno_id'];

$aluno = null;
$kpi_media = '0.0';
$kpi_presencas = 0;
$kpi_faltas = 0;
$lista_atividades_recentes = [];

$grafico_labels = [];
$grafico_dados = [];

try {
    $stmt = $conn->prepare("SELECT * FROM aluno WHERE id = ?");
    $stmt->bind_param("i", $aluno_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $aluno = $res->fetch_assoc();
    } else {
        session_destroy();
        header('Location: loginALUNO.html');
        exit;
    }
    $stmt->close();

    $id_turma = 0;
    $nome_turma = "Não matriculado";

    $stmt_t = $conn->prepare("
        SELECT m.id_turma, t.nome_turma 
        FROM matricula m
        JOIN turma t ON m.id_turma = t.id
        WHERE m.id_aluno = ? 
        LIMIT 1
    ");
    $stmt_t->bind_param("i", $aluno_id);
    $stmt_t->execute();
    $res_t = $stmt_t->get_result();

    if ($res_t->num_rows > 0) {
        $row_t = $res_t->fetch_assoc();
        $id_turma = $row_t['id_turma'];
        $nome_turma = $row_t['nome_turma'];
    }
    $stmt_t->close();

    // NOTA TOTAL
    $stmt_nota = $conn->prepare("SELECT nota FROM aluno_nota WHERE id_aluno = ?");
    $stmt_nota->bind_param("i", $aluno_id);
    $stmt_nota->execute();
    $res_nota = $stmt_nota->get_result();
    if ($row_nota = $res_nota->fetch_assoc()) {
        $kpi_media = number_format($row_nota['nota'], 1, '.', '');
    }
    $stmt_nota->close();

    // FREQUÊNCIA E FALTAS (Realizadas vs Enviadas)
    if ($id_turma > 0) {
        $q_env = "SELECT COUNT(DISTINCT id_jogo) as total FROM jogo_envio WHERE id_turma = $id_turma";
        $total_enviados = $conn->query($q_env)->fetch_assoc()['total'];
        $q_freq = "SELECT COUNT(DISTINCT id_jogo) as total FROM aluno_frequencia WHERE id_aluno = $aluno_id";
        $kpi_presencas = $conn->query($q_freq)->fetch_assoc()['total'];

        $kpi_faltas = max(0, $total_enviados - $kpi_presencas);
    }

    // ATIVIDADES RECENTES
    $sql_recentes = "
        SELECT j.titulo, j.tipo, af.data_realizacao
        FROM aluno_frequencia af
        JOIN jogo j ON af.id_jogo = j.id
        WHERE af.id_aluno = $aluno_id
        ORDER BY af.data_realizacao DESC
        LIMIT 3
    ";
    $res_recentes = $conn->query($sql_recentes);
    while ($row = $res_recentes->fetch_assoc()) {
        $lista_atividades_recentes[] = $row;
    }

    // DADOS DO GRÁFICO (Atividades por Semana - Últimas 5)
    for ($i = 4; $i >= 0; $i--) {
        $week_start = date('Y-m-d', strtotime("-$i weeks monday this week"));
        $week_end = date('Y-m-d', strtotime("-$i weeks sunday this week"));

        $grafico_labels[] = date('d/m', strtotime($week_start));

        $sql_g = "SELECT COUNT(*) as total FROM aluno_frequencia 
                  WHERE id_aluno = $aluno_id 
                  AND data_realizacao BETWEEN '$week_start 00:00:00' AND '$week_end 23:59:59'";
        $grafico_dados[] = $conn->query($sql_g)->fetch_assoc()['total'];
    }

} catch (Exception $e) {
    die("Erro: " . $e->getMessage());
}

$aluno_data_json = json_encode([
    'name' => $aluno['nome'] ?? 'Estudante',
    'email' => $aluno['email'] ?? '',
    'matricula' => $aluno['matricula'] ?? '000000',
    'avatar' => 'https://i.imgur.com/zYIlgBl.png',
    'turma' => $nome_turma,
    'chartLabels' => $grafico_labels,
    'chartData' => $grafico_dados
]);

$conn->close();
?>