<?php
// conexao.php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "rapa";

// Criar conexão
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Definir charset
$conn->set_charset("utf8mb4");
?>