<?php
require(__DIR__ . '/../db/conexao.php');

// Se abrir direto, volta pro cadastro
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cadastro_cliente.php");
    exit;
}

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

$sql = "INSERT INTO cliente (nome, email, telefone) VALUES ('$nome', '$email', '$telefone')";

if ($conn->query($sql)) {
    header("Location: lista.php");
} else {
    echo "Erro ao salvar: " . $conn->error;
}
?>