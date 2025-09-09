<?php

session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
  http_response_code(403);
  echo json_encode(['erro' => 'Usuário não autenticado.']);
  exit();
}

$dados = json_decode(file_get_contents('php://input'), true);

$usuario_id = $_SESSION['usuario_id'];
$cep = $dados['cep'] ?? null;
$logradouro = $dados['logradouro'] ?? null;
$bairro = $dados['bairro'] ?? null;
$cidade = $dados['cidade'] ?? null;
$uf = $dados['uf'] ?? null;

$sql = "INSERT INTO enderecos (usuario_id, cep, logradouro, bairro, cidade, uf) VALUES (?,?,?,?,?,?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("isssss", $usuario_id, $cep, $logradouro, $bairro, $cidade, $uf);

if ($stmt->execute()) {
  http_response_code(200);
  echo json_encode(['sucesso' => 'Endereço Salvo!']);
} else {
  http_response_code(500);
  echo json_encode(['erro' => 'Falha ao Salvar endereço no banco de dados.']);
}

$stmt->close();
$conexao->close();
?>