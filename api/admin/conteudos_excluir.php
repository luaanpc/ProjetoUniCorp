<?php
header('Content-Type: application/json');
include '../../db/conexao.php';

$conteudo_id = intval($_POST['id'] ?? 0);

if (!$conteudo_id) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'ID inválido.']);
    exit;
}

$stmt = $conn->prepare("DELETE FROM conteudos WHERE id=?");
$stmt->bind_param("i", $conteudo_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sucesso', 'mensagem' => 'Conteúdo excluído com sucesso.']);
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao excluir conteúdo: '.$conn->error]);
}

$stmt->close();
$conn->close();
