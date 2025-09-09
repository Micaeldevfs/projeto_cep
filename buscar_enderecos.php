<?php

session_start();
header('Content-Type: application/json');
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
  http_response_code(403);
  echo json_encode(['erro' => 'Usuário não autenticado.']);
  exit();
}
  $usuario_id = $_SESSION['usuario_id'];

  $sql = "SELECT id, cep, logradouro, bairro, cidade, uf FROM enderecos WHERE usuario_id = ? ORDER BY id DESC";
  $stmt = $conexao->prepare($sql);

 if ($stmt === false) {
      http_response_code(500); // Erro interno do servidor
    echo json_encode(['erro' => 'Erro ao preparar a consulta SQL.']);
    exit();
 }

$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();

$enderecos = [];
while ($linha = $resultado->fetch_assoc()) {
  $enderecos[] = $linha;
}
echo json_encode($enderecos);

$stmt->close();
$conexao->close();
?>