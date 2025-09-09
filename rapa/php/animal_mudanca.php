<?php
    session_start();
    if (!isset($_SESSION['id_usuario'])) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Usuário não autenticado']);
        exit;
    }

    $usuario_id = $_SESSION['id_usuario'];

    if (!isset($_POST['pet_id'])) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'ID do animal não informado']);
        exit;
    }

    $pet_id = intval($_POST['pet_id']);
    $nome = $_POST['nome'] ?? '';
    $especie = $_POST['especie'] ?? '';
    $status = $_POST['status'] ?? '';
    $fase = $_POST['fase'] ?? '';
    $sexo = $_POST['sexo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';

    $conn = new mysqli("localhost", "root", "", "rapa");
    if ($conn->connect_error) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Erro de conexão']);
        exit;
    }

    // Verifica se animal pertence ao usuário
    $stmtCheck = $conn->prepare("SELECT pet_foto FROM animal WHERE pet_id=? AND usuario_id=?");
    $stmtCheck->bind_param("ii", $pet_id, $usuario_id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows === 0) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Animal não encontrado']);
        exit;
    }

    $animal = $resultCheck->fetch_assoc();
    $foto_atual = $animal['pet_foto'];

    // Upload da nova foto se houver
    $nome_foto = $foto_atual;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nome_foto = uniqid('pet_', true) . '.' . $ext;
        $destino = __DIR__ . '/../animal_fotos/' . $nome_foto;

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao salvar foto']);
            exit;
        }

        // Opcional: apagar a foto antiga para economizar espaço
        if ($foto_atual && file_exists(__DIR__ . '/../animal_fotos/' . $foto_atual)) {
            unlink(__DIR__ . '/../animal_fotos/' . $foto_atual);
        }
    }

    // Atualizar dados
    $stmt = $conn->prepare("UPDATE animal SET pet_nome=?, pet_especie=?, pet_status=?, pet_fase=?, pet_sexo=?, pet_desc=?, pet_foto=? WHERE pet_id=? AND usuario_id=?");
    $stmt->bind_param("sssssssii", $nome, $especie, $status, $fase, $sexo, $descricao, $nome_foto, $pet_id, $usuario_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'sucesso']);
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Falha ao atualizar']);
    }

    $stmt->close();
    $conn->close();
?>