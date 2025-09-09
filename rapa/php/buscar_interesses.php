<?php
session_start();
require_once('conexao.php');

header('Content-Type: application/json');

$id_usuario = $_SESSION['id_usuario'] ?? null;

if (!$id_usuario) {
    echo json_encode(['error' => 'Usuário não autenticado.']);
    exit;
}



$sql = "
SELECT 
    u.nome_usuario,
    u.tel_usuario,
    u.email_usuario,
    a.pet_nome,
    a.pet_id,
    i.data_hora,
    i.id_inter
FROM 
    usu_interesse i
JOIN 
    usuario u ON i.id_usuario = u.id_usuario
JOIN 
    animal a ON i.pet_id = a.pet_id
WHERE 
    a.usuario_id = ?
ORDER BY 
    i.data_hora DESC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['error' => 'Erro ao preparar consulta: ' . $conn->error]);
    exit;
}

// Previne o dono de demonstrar interesse
$stmt->bind_param("i", $id_usuario);

if (!$stmt->execute()) {
    echo json_encode(['error' => 'Erro ao executar consulta: ' . $stmt->error]);
    exit;
}

$result = $stmt->get_result();
$interessados = [];

while ($row = $result->fetch_assoc()) {
    $interessados[] = $row;
}

echo json_encode($interessados);
?>