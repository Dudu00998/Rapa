<?php
session_start();
require_once('conexao.php');
header('Content-Type: application/json');

$id_usuario = $_SESSION['id_usuario'] ?? null;
$interesse_id = $_POST['interesse_id'] ?? null;

if (!$id_usuario || !$interesse_id) {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Dados incompletos: id_usuario e interesse_id são obrigatórios."
    ]);
    exit;
}

// Verifica se o interesse pertence a um animal do usuário logado
$sql_dono = "
    SELECT a.usuario_id 
    FROM usu_interesse i
    JOIN animal a ON i.pet_id = a.pet_id
    WHERE i.id_inter = ?
";
$stmt_dono = $conn->prepare($sql_dono);
$stmt_dono->bind_param("i", $interesse_id);
$stmt_dono->execute();
$stmt_dono->bind_result($usuario_id_pet);
$stmt_dono->fetch();
$stmt_dono->close();

if ($usuario_id_pet !== $id_usuario) {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Você não tem permissão para excluir este interesse."
    ]);
    exit;
}

// Excluir o interesse
$sql_excluir = "DELETE FROM usu_interesse WHERE id_inter = ?";
$stmt_excluir = $conn->prepare($sql_excluir);
$stmt_excluir->bind_param("i", $interesse_id);

if ($stmt_excluir->execute()) {
    echo json_encode(["status" => "sucesso"]);
} else {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Erro ao excluir o interesse."
    ]);
}

$stmt_excluir->close();
$conn->close();
?>