<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Consulta os dados do usuário
$sql_usuario = "SELECT nome_usuario, email_usuario, tel_usuario FROM usuario WHERE id_usuario = ?";
$stmt = $conn->prepare($sql_usuario);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result_usuario = $stmt->get_result();

if ($result_usuario->num_rows > 0) {
    $usuario = $result_usuario->fetch_assoc();
} else {
    // Se não encontrar o usuário, redireciona ou mostra erro
    echo "Erro: Usuário não encontrado.";
    exit;
}

// Consulta os animais associados ao usuário
$sql_animais = "SELECT a.pet_id, a.pet_nome, a.pet_especie, a.pet_fase, a.pet_desc, a.pet_sexo, a.pet_status, a.pet_foto 
                FROM animal a
                JOIN usu_pet up ON a.pet_id = up.pet_id
                WHERE up.id_usuario = ?";
$stmt_animais = $conn->prepare($sql_animais);
$stmt_animais->bind_param("i", $usuario_id);
$stmt_animais->execute();
$result_animais = $stmt_animais->get_result();

// Verifica se há animais cadastrados para o usuário
if ($result_animais->num_rows > 0) {
    $animais = $result_animais->fetch_all(MYSQLI_ASSOC);
} else {
    $animais = [];  // Se não houver animais, define como array vazio
}

$stmt->close();
$stmt_animais->close();
$conn->close();
?>