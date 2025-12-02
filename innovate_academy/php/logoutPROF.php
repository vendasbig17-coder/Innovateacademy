<?php
session_start();

unset($_SESSION['professor_id']);
unset($_SESSION['professor_nome']);

header("Location: ../loginPROF.html");
exit;
?>