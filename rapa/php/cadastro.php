<?php
header('Content-Type: application/json');
session_start();
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usu_nome   = trim($_POST['usu_nome']);
    $usu_tel    = trim($_POST['usu_tel']);
    $usu_email  = trim($_POST['usu_email']);
    $usu_senha  = trim($_POST['usu_senha']);
    $conf_senha = trim($_POST['usu_c_senha']);

    $erros = [];

    if (empty($usu_nome))     $erros[] = "NOME OBRIGATÓRIO";
    if (empty($usu_tel))      $erros[] = "TELEFONE OBRIGATÓRIO";
    if (empty($usu_email))    $erros[] = "E-MAIL OBRIGATÓRIO";
    if (empty($usu_senha))    $erros[] = "SENHA OBRIGATÓRIA";
    if (empty($conf_senha))   $erros[] = "CONFIRMAÇÃO DE SENHA OBRIGATÓRIA";

    if (!filter_var($usu_email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "FORMATO DE EMAIL INVÁLIDO";
    }

    // Validação do telefone no padrão +55 (XX) XXXXX-XXXX
    $telRegex = '/^\+55\s?\(\d{2}\)\s?\d{4,5}-\d{4}$/';
    if (!preg_match($telRegex, $usu_tel)) {
        $erros[] = "NÚMERO DE TELEFONE INVÁLIDO";
    }

    if ($usu_senha !== $conf_senha) {
        $erros[] = "AS SENHAS NÃO SÃO IGUAIS";
    }

    if (count($erros) > 0) {
        echo json_encode(['status' => 'erro', 'erros' => $erros]);
        exit;
    }

    // Verificar duplicidade de e-mail
    $stmt = $conn->prepare("SELECT id_usuario FROM usuario WHERE email_usuario = ?");
    $stmt->bind_param("s", $usu_email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        echo json_encode(['status' => 'erro', 'erros' => ['E-mail já cadastrado']]);
        exit;
    }

    $senha_hash = password_hash($usu_senha, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuario (nome_usuario, email_usuario, tel_usuario, senha_usuario) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $usu_nome, $usu_email, $usu_tel, $senha_hash);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'sucesso', 'mensagem' => 'Cadastro realizado com sucesso!']);
    } else {
        echo json_encode(['status' => 'erro', 'erros' => ['Erro ao tentar efetuar o cadastro']]);
    }

    $stmt->close();
    $conn->close();
}
?>
