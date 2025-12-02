<?php
session_start();
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    try {
        $stmt_aluno = $conn->prepare("SELECT * FROM aluno WHERE email = ?");
        $stmt_aluno->bind_param("s", $email);
        $stmt_aluno->execute();
        $result_aluno = $stmt_aluno->get_result();

        if ($result_aluno->num_rows === 1) {
            $aluno = $result_aluno->fetch_assoc();

            if (password_verify($senha, $aluno['senha'])) {
                $_SESSION['aluno_id'] = $aluno['id'];
                $_SESSION['aluno_nome'] = $aluno['nome'];
                $_SESSION['tipo_usuario'] = 'aluno';

                $conn->close();

                header('Location: ../dashALUNO.php');
                exit;
            }
        }

        $msg = urlencode("Email ou senha incorretos.");

        $conn->close();

        header("Location: ../loginALUNO.html?erro=$msg");
        exit;

    } catch (Exception $e) {
        $msg = urlencode("Erro no sistema.");

        if (isset($conn))
            $conn->close();

        header("Location: ../loginALUNO.html?erro=$msg");
        exit;
    }

} else {
    header("Location: ../loginALUNO.html");
    exit;
}
?>