<?php
session_start();
header('Content-Type: application/json');
include '../../db/conexao.php';

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_papel'] !== 'admin')) {
    echo json_encode([]);
    exit;
}

$id =$_POST['id'] ?? 0;
$nome = $_POST['nome'] ?? '';
$descricao = $_POST['descricao'] ?? '';
$status = $_POST['status'] ?? '';


if (!$id || !$nome || !$descricao){
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Preencha todos os campos obrigatórios'
    ]);
    exit;
}

$update = "UPDATE cursos SET nome = '$nome', descricao  = '$descricao', status = '$status'";


$update .= "WHERE id = $id";

if (mysqli_query($conn, $update)){
    echo json_encode([
        'status' => 'sucesso',
        'mensagem' => 'Usuário atualizado com sucesso'
    ]);
} else {
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Erro ao atualizar usuário'
    ]);
}

?>