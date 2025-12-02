<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['aluno_id'])) {
    header('Location: ../loginALUNO.html');
    exit;
}

$aluno_id = $_SESSION['aluno_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nome = trim($_POST['nome']);
    $data_nasc = $_POST['data_nascimento'];
    $celular = trim($_POST['celular']);
    $instituicao = trim($_POST['instituicao_ensino']);

    if (empty($nome) || empty($data_nasc)) {
        echo "<script>alert('Preencha os campos obrigatórios!'); window.history.back();</script>";
        exit;
    }

    try {
        $sql = "UPDATE aluno SET 
                    nome = ?, 
                    data_nascimento = ?, 
                    celular = ?, 
                    instituicao_ensino = ? 
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nome, $data_nasc, $celular, $instituicao, $aluno_id);

        if ($stmt->execute()) {
            $_SESSION['aluno_nome'] = $nome;
            echo "<script>
                    alert('Dados atualizados com sucesso!');
                    window.location.href = '../perfilALUNO.php';
                  </script>";
        } else {
            echo "<script>alert('Erro ao atualizar.'); window.history.back();</script>";
        }
        
        $stmt->close();

    } catch (Exception $e) {
        echo "Erro: " . $e->getMessage();
    }
}

$conn->close();
?>