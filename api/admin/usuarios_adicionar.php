<?php
session_start();
header('Content-Type: application/json');
include '../../db/conexao.php';

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_papel'] !== 'admin')) {
    echo json_encode([]);
    exit;
}

$nome = $_POST['nome'] ?? '';
$senha = $_POST['senha'] ?? '';
$email = $_POST['email'] ?? '';
$papel = $_POST['papel'] ?? '';

if (!$nome || !$senha || !$email || !$papel){
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Preencha todos os campos obrigatórios!!'
    ]);
    exit;
}

$sql = "INSERT INTO usuarios (nome, email, senha, papel) VALUES ('$nome', '$email', '$senha', '$papel');";

if (mysqli_query($conn, $sql)){
    echo json_encode([
        'status' => 'suceso',
        'mensagem' => 'Usuário cadastrado com sucesso'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Erro ao adicionar usuário: ' . mysqli_error($conn)
    ]);
}

?>