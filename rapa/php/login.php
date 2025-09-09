<?php
session_start();

$conn = new mysqli("localhost", "root", "", "rapa");

if ($conn->connect_error) {
    die(json_encode(['status' => 'erro', 'mensagem' => 'Erro de conexão: ' . $conn->connect_error]));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usu_email = trim($_POST['usu_email']);
    $usu_senha = trim($_POST['usu_senha']);

    if (empty($usu_email) || empty($usu_senha)) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Preencha todos os campos']);
        exit;
    }

    $stmt = $conn->prepare("SELECT id_usuario, nome_usuario, senha_usuario FROM usuario WHERE email_usuario = ?");
    $stmt->bind_param("s", $usu_email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($usu_senha, $usuario['senha_usuario'])) {
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nome_usuario'] = $usuario['nome_usuario'];

            // Verifica a URL de destino na sessão
            if (isset($_SESSION['url_destino']) && $_SESSION['url_destino'] !== '') {
                $url_destino = $_SESSION['url_destino'];  // Redireciona para a página que o usuário queria acessar
                unset($_SESSION['url_destino']);  // Limpa a URL de destino
            } else {
                $url_destino = 'index.php';  // Página padrão (pode ser 'index.php' ou qualquer outra página padrão)
            }
            
            echo json_encode([
                'status' => 'sucesso',
                'mensagem' => 'Login realizado com sucesso',
                'redirect' => $url_destino
            ]);
            exit;
        } else {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Senha incorreta!']);
        }
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Usuário não encontrado!']);
    }

    $stmt->close();
    mysqli_close($conn);
}
?>