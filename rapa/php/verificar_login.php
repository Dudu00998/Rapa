<?php
session_start();

// Verifica se o usuário está logado
if (isset($_SESSION['id_usuario'])) {
    echo json_encode(['status' => 'logado']);
} else {
    echo json_encode(['status' => 'nao_logado']);
}
?>