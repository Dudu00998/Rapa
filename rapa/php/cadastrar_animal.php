<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../php/conexao.php');

if (!isset($_SESSION['id_usuario']) || !is_numeric($_SESSION['id_usuario'])) {
    echo json_encode(['status' => 'nao_logado', 'mensagem' => 'Sessão inválida ou expirada.']);
    exit();
}

$usuario_id = (int) $_SESSION['id_usuario'];

// Validação de existência no banco
$stmt = $conn->prepare("SELECT id_usuario FROM usuario WHERE id_usuario = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
if ($stmt->get_result()->num_rows === 0) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Usuário não encontrado.']);
    exit();
}
$stmt->close();

// Validações dos campos
$pet_nome    = trim($_POST['pet_nome'] ?? '');
$pet_especie = trim($_POST['pet_especie'] ?? '');
$pet_sexo    = trim($_POST['pet_sexo'] ?? '');
$pet_fase    = trim($_POST['pet_fase'] ?? '');
$pet_status  = trim($_POST['pet_status'] ?? '');
$pet_desc    = trim($_POST['pet_descricao'] ?? '');
$responsabilidade = $_POST['responsabilidade'] ?? null;

if (!$responsabilidade) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Você deve aceitar a política de privacidade.']);
    exit();
}

if (!isset($_FILES['pet_imagem']) || $_FILES['pet_imagem']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao enviar a imagem.']);
    exit();
}

$mime = mime_content_type($_FILES['pet_imagem']['tmp_name']);
$ext = match ($mime) {
    'image/jpeg', 'image/jpg' => 'jpg',
    'image/png'               => 'png',
    default                   => null,
};

if (!$ext) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Apenas imagens JPG e PNG são aceitas.']);
    exit();
}

if ($_FILES['pet_imagem']['size'] > 2 * 1024 * 1024) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'A imagem excede o tamanho máximo de 2MB.']);
    exit();
}

$novo_nome = uniqid('pet_', true) . '.' . $ext;
$target_dir = __DIR__ . '/../animal_fotos/';
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}
$target_file = $target_dir . $novo_nome;

if (!move_uploaded_file($_FILES['pet_imagem']['tmp_name'], $target_file)) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao salvar a imagem.']);
    exit();
}

$stmt = $conn->prepare("INSERT INTO animal (pet_nome, pet_especie, pet_sexo, pet_fase, pet_desc, pet_status, pet_foto, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssi", $pet_nome, $pet_especie, $pet_sexo, $pet_fase, $pet_desc, $pet_status, $novo_nome, $usuario_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sucesso', 'nome_arquivo' => $novo_nome]);
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao salvar no banco.']);
}
$stmt->close();
$conn->close();