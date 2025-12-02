<?php

session_start();

require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    try {
        $stmt_prof = $conn->prepare("SELECT * FROM professor WHERE email = ?");
        $stmt_prof->bind_param("s", $email);
        $stmt_prof->execute();
        $result_prof = $stmt_prof->get_result();

        if ($result_prof->num_rows === 1) {
            $professor = $result_prof->fetch_assoc();

            if ($senha === $professor['senha']) {

                $_SESSION['professor_id'] = $professor['id'];
                $_SESSION['professor_nome'] = $professor['nome'];
                $_SESSION['tipo_usuario'] = 'professor';

                $conn->close();

                header('Location: ../dashPROF.php');
                exit;
            }
        }

        $conn->close();
        $msg = urlencode("Email ou senha inválidos.");
        header("Location: ../loginPROF.html?erro=$msg");
        exit;

    } catch (Exception $e) {
        if (isset($conn))
            $conn->close();
        $msg = urlencode("Erro no servidor.");
        header("Location: ../loginPROF.html?erro=$msg");
        exit;
    }

} else {
    header("Location: ../loginPROF.html");
    exit;
}
?>