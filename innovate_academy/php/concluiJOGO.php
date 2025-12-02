<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['aluno_id']) || !isset($_POST['id_jogo'])) {
    http_response_code(400);
    exit;
}

$aluno_id = $_SESSION['aluno_id'];
$id_jogo = (int) $_POST['id_jogo'];
$nota = isset($_POST['nota']) ? (float) $_POST['nota'] : 10.0;

// 1. Descobrir a turma
$id_turma = 0;
$stmt = $conn->prepare("SELECT id_turma FROM matricula WHERE id_aluno = ? LIMIT 1");
$stmt->bind_param("i", $aluno_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    $id_turma = $res->fetch_assoc()['id_turma'];
}
$stmt->close();

if ($id_turma > 0) {

    // 2. VERIFICAÇÃO DE SEGURANÇA
    $check = $conn->prepare("SELECT id FROM aluno_frequencia WHERE id_aluno = ? AND id_jogo = ?");
    $check->bind_param("ii", $aluno_id, $id_jogo);
    $check->execute();
    $ja_fez = $check->get_result()->num_rows > 0;
    $check->close();

    if (!$ja_fez) {
        $stmt = $conn->prepare("INSERT INTO aluno_frequencia (id_aluno, id_jogo, id_turma, data_realizacao) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iii", $aluno_id, $id_jogo, $id_turma);
        $stmt->execute();
        $stmt->close();
        $stmt_nota = $conn->prepare("
            INSERT INTO aluno_nota (id_aluno, nota) VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE nota = nota + ?
        ");
        $stmt_nota->bind_param("idd", $aluno_id, $nota, $nota); // 'd' é para decimal/float
        $stmt_nota->execute();
        $stmt_nota->close();

        echo "Sucesso: Pontos somados.";
    } else {
        echo "Aviso: Jogo já realizado anteriormente.";
    }
}
?>