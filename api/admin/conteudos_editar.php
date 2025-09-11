<?php
header('Content-Type: application/json');
include '../../db/conexao.php';

$conteudo_id = intval($_POST['id'] ?? 0);
$tipo = $_POST['tipo'] ?? '';
$conteudo_texto = $_POST['conteudo'] ?? '';
$ordem = intval($_POST['ordem'] ?? 0);

if (!$conteudo_id || !$tipo || !$conteudo_texto) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Todos os campos são obrigatórios.']);
    exit;
}

$stmt = $conn->prepare("UPDATE conteudos SET tipo=?, conteudo=?, ordem=? WHERE id=?");
$stmt->bind_param("ssii", $tipo, $conteudo_texto, $ordem, $conteudo_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sucesso', 'mensagem' => 'Conteúdo atualizado com sucesso.']);
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao atualizar conteúdo: '.$conn->error]);
}

$stmt->close();
$conn->close();
