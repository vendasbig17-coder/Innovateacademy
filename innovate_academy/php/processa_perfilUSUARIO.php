<?php

session_start();

require_once __DIR__ . '/conexao.php';

if (!isset($_SESSION['aluno_id'])) {
    header('Location: ../loginALUNO.html');
    exit;
}

$aluno_id = $_SESSION['aluno_id'];

$aluno = null;
$turma_nome = "Nenhuma turma"; 
$data_nasc_formatada = "Não informada";

try {
    $stmt_aluno = $conn->prepare("SELECT * FROM aluno WHERE id = ?");
    $stmt_aluno->bind_param("i", $aluno_id);
    $stmt_aluno->execute();
    $result_aluno = $stmt_aluno->get_result();
    
    if ($result_aluno->num_rows === 1) {
        $aluno = $result_aluno->fetch_assoc();
    } else {
        session_destroy();
        header('Location: ../loginALUNO.html');
        exit;
    }
    $stmt_aluno->close();

    $stmt_turma = $conn->prepare("
        SELECT t.nome_turma 
        FROM turma t
        JOIN matricula m ON t.id = m.id_turma
        WHERE m.id_aluno = ?
        LIMIT 1
    ");
    $stmt_turma->bind_param("i", $aluno_id);
    $stmt_turma->execute();
    $result_turma = $stmt_turma->get_result();
    
    if ($result_turma->num_rows === 1) {
        $turma_nome = $result_turma->fetch_assoc()['nome_turma'];
    }
    $stmt_turma->close();

} catch (Exception $e) {
    die("Erro ao carregar perfil: " . $e->getMessage());
}

if (!empty($aluno['data_nascimento'])) {
    try {
        $data = new DateTime($aluno['data_nascimento']);
        $data_nasc_formatada = $data->format('d/m/Y');
    } catch (Exception $e) {
        $data_nasc_formatada = "Data inválida";
    }
}

$conn->close();
?>