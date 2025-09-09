<?php

include 'conexao.php';

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha_pura = $_POST['senha'];
$senha_hash = password_hash($senha_pura, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?,?,?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("sss", $nome, $email, $senha_hash);
if ($stmt->execute()) {
  echo "Usuário cadastrado com sucesso! Você já pode fazer o login.";
} else {
  echo "Erro ao cadastrar: " . $stmt->error;
}
$stmt->close();
$conexao->close();
?>