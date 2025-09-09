<?php
session_start();
header('Content-Type: application/json');
require_once('conexao.php');

// Verifica se o usuário está autenticado e autorizado
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_usuario'] != ($_POST['id_usuario'] ?? null)) {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Ação não autorizada. Faça login para continuar."
    ]);
    exit;
}

$id_usuario = intval($_POST['id_usuario'] ?? 0);
$pet_id = intval($_POST['pet_id'] ?? 0);
$data_hora = date('Y-m-d H:i:s');

if ($id_usuario === 0 || $pet_id === 0) {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Dados incompletos: id_usuario e pet_id são obrigatórios."
    ]);
    exit;
}

// Verifica se o usuário é o dono do animal
$sql_dono = "SELECT usuario_id FROM animal WHERE pet_id = ?";
$stmt_dono = $conn->prepare($sql_dono);
$stmt_dono->bind_param("i", $pet_id);
$stmt_dono->execute();
$stmt_dono->bind_result($dono_id);
$stmt_dono->fetch();
$stmt_dono->close();

if ($dono_id == $id_usuario) {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Você não pode demonstrar interesse pelo seu próprio animal."
    ]);
    exit;
}

// Verifica se já demonstrou interesse
$sql_check = "SELECT 1 FROM usu_interesse WHERE id_usuario = ? AND pet_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ii", $id_usuario, $pet_id);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Você já demonstrou interesse por este animal."
    ]);
    $stmt_check->close();
    exit;
}
$stmt_check->close();

// Insere o interesse
$sql_insert = "INSERT INTO usu_interesse (id_usuario, pet_id, data_hora) VALUES (?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);

if (!$stmt_insert) {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Erro na preparação da query.",
        "erro" => $conn->error
    ]);
    exit;
}

$stmt_insert->bind_param("iis", $id_usuario, $pet_id, $data_hora);

if ($stmt_insert->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Erro ao salvar o interesse.",
        "erro" => $stmt_insert->error
    ]);
}

$stmt_insert->close();
$conn->close();
?>