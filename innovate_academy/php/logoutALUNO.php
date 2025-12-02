<?php
session_start();

unset($_SESSION['aluno_id']);

header("Location: ../loginALUNO.html");
exit;
?>