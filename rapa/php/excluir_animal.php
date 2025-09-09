<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Usuário não autenticado.']);
    exit;
}

$usuario_id = $_SESSION['id_usuario'];

if (!isset($_POST['pet_id'])) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'ID do animal não fornecido.']);
    exit;
}

$pet_id = intval($_POST['pet_id']);

// Verifica se o animal pertence ao usuário
$query_verifica = "SELECT pet_foto FROM animal WHERE pet_id = $pet_id AND usuario_id = $usuario_id";
$result = mysqli_query($conn, $query_verifica);

if (mysqli_num_rows($result) === 0) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Animal não encontrado ou não pertence a este usuário.']);
    exit;
}

$dados = mysqli_fetch_assoc($result);
$foto = $dados['pet_foto'];

// Excluir do banco de dados
$query_delete = "DELETE FROM animal WHERE pet_id = $pet_id";
if (mysqli_query($conn, $query_delete)) {
    // Excluir foto do servidor
    if ($foto && file_exists("../animal_fotos/$foto")) {
        unlink("../animal_fotos/$foto");
    }

    echo json_encode(['status' => 'sucesso', 'mensagem' => 'Animal excluído com sucesso.']);
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao excluir animal.']);
}