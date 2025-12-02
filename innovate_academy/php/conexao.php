<?php

$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = '';
$db_name = 'innovate_academy';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Erro de Conexão: Falha ao conectar ao banco de dados.");
}

$conn->set_charset('utf8mb4');

?>