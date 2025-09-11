<?php
header('Content-Type: application/json');
include '../../db/conexao.php';

$topico_id = intval($_POST['topico_id'] ?? 0);
$tipo = $_POST['tipo'] ?? '';
$conteudo_texto = $_POST['conteudo'] ?? '';
$ordem = intval($_POST['ordem'] ?? 0);

if (!$topico_id || !$tipo || !$conteudo_texto) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Todos os campos são obrigatórios.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO conteudos (topico_id, tipo, conteudo, ordem) VALUES (?, ?, ?, ?)");
$stmt->bind_param("issi", $topico_id, $tipo, $conteudo_texto, $ordem);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sucesso', 'mensagem' => 'Conteúdo adicionado com sucesso.']);
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao adicionar conteúdo: '.$conn->error]);
}

$stmt->close();
$conn->close();
