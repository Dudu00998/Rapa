<?php
header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'ID do animal não informado']);
    exit;
}

$pet_id = intval($_GET['id']);

$conn = new mysqli("localhost", "root", "", "rapa");
if ($conn->connect_error) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro de conexão']);
    exit;
}

$stmt = $conn->prepare("
    SELECT 
        a.pet_id, a.pet_nome, a.pet_especie, a.pet_fase, a.pet_desc,
        a.pet_sexo, a.pet_status, a.pet_foto,
        u.nome_usuario, u.tel_usuario, u.email_usuario
    FROM animal a
    JOIN usuario u ON a.usuario_id = u.id_usuario
    WHERE a.pet_id = ?
");

if (!$stmt) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro na preparação da consulta']);
    exit;
}

$stmt->bind_param("i", $pet_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Animal não encontrado']);
    exit;
}

$animal = $result->fetch_assoc();
echo json_encode($animal);

$stmt->close();
$conn->close();
?>