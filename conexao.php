<?php

$servidor = "localhost";
$usuario = "root";
$senha_db = "";
$banco = "projeto_cep";

$conexao = new mysqli($servidor, $usuario, $senha_db, $banco);

if ($conexao->connect_error) {
  die("Falha na conexão com o banco e dados: " . $conexao->connect_error);
}
//else echo "✅ Conexão bem-sucedida com o banco de dados!";
?>