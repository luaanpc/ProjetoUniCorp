<?php
session_start();
header('Content-Type: application/json');
include '../../db/conexao.php';

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_papel'] !== 'admin')) {
    echo json_encode([]);
    exit;
}

$id = $_POST['id'] ?? 0;

if (!$id){
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'ID inválido.'
    ]);
    exit;
}

$sql = "DELETE FROM cursos WHERE id = $id";

if (mysqli_query($conn, $sql)){
    echo json_encode([
        'status' => 'sucesso',
        'mensagem' => 'Curso excluído com sucesso.'
    ]);
} else {
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Não foi possível excluir o curso.'
    ]);
}

?>