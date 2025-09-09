<?php

session_start();

include 'conexao.php';

$email = $_POST['email'];
$senha_digitada = $_POST['senha'];

$sql = "SELECT id, senha FROM usuarios WHERE email = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
  $usuario = $resultado->fetch_assoc();
  if (password_verify($senha_digitada, $usuario['senha'])) {
    $_SESSION['usuario_id'] = $usuario=['id'];
    header("Location: dashboard.php");
    exit();
  }
}

echo "Email ou senha inválidos. <a href='index.html'> Tente novamente </a>.";

$stmt->close();
$conexao->close();
?>