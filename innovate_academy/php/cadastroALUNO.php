<?php
session_start();
require "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.html");
    exit();
}

$conn->begin_transaction();

try {
    // --- COLETA DE DADOS ---
    $nome = $_POST['nome'];
    $nascimentoOriginal = $_POST['nascimento'];
    $instituicao = $_POST['instituicao'];
    $matricula = $_POST['matricula'];

    $nome_turma_digitado = trim(strtoupper($_POST['nome_turma_texto']));

    $celular = $_POST['celular'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar'];

    // --- VALIDAÇÃO ---
    if ($senha !== $confirmar_senha) {
        throw new Exception("As senhas não coincidem.");
    }

    // --- BUSCAR O ID DA TURMA ---
    $stmt_busca_turma = $conn->prepare("SELECT id FROM turma WHERE nome_turma = ?");
    $stmt_busca_turma->bind_param("s", $nome_turma_digitado);
    $stmt_busca_turma->execute();
    $result_turma = $stmt_busca_turma->get_result();

    if ($result_turma->num_rows === 0) {
        throw new Exception("A turma '$nome_turma_digitado' não foi encontrada. Verifique a digitação.");
    }

    $row_turma = $result_turma->fetch_assoc();
    $id_turma = $row_turma['id'];
    $stmt_busca_turma->close();


    // --- PREPARAÇÃO E INSERÇÃO DO ALUNO ---
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $dataNascFormatada = null;
    $partes = explode("/", $nascimentoOriginal);
    if (count($partes) == 3) {
        $dataNascFormatada = $partes[2] . "-" . $partes[1] . "-" . $partes[0];
    }

    $stmt_aluno = $conn->prepare("INSERT INTO aluno (nome, data_nascimento, instituicao_ensino, matricula, celular, email, senha) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt_aluno->bind_param("sssssss", $nome, $dataNascFormatada, $instituicao, $matricula, $celular, $email, $senhaHash);

    if (!$stmt_aluno->execute()) {
        throw new Exception("Erro ao criar aluno: " . $stmt_aluno->error);
    }

    $novo_aluno_id = $conn->insert_id;
    $stmt_aluno->close();

    // --- INSERÇÃO DA MATRÍCULA ---

    $stmt_matricula = $conn->prepare("INSERT INTO matricula (id_aluno, id_turma, data_inscricao) VALUES (?, ?, CURDATE())");
    $stmt_matricula->bind_param("ii", $novo_aluno_id, $id_turma);

    if (!$stmt_matricula->execute()) {
        throw new Exception("Erro ao matricular aluno: " . $stmt_matricula->error);
    }
    $stmt_matricula->close();

    $conn->commit();
    $conn->close();

    header("Location: loginALUNO.php");
    exit();

} catch (Exception $e) {
    $conn->rollback();
    $conn->close();

    $msg = urlencode($e->getMessage());

    header("Location: ../cadastro.html?erro=" . $msg);
    exit();
}