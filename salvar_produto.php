<?php
require(__DIR__ . '/../db/conexao.php');

// Se abrir direto, volta pro cadastro
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cadastro_produto.php");
    exit;
}

$nome = $_POST['nome'];
$preco = $_POST['preco'];
$descricao = $_POST['descricao'];
$categoria_id = $_POST['categoria_id']?? $_POST['categoria']?? $_POST['id_categoria']?? 1;

$sql = "INSERT INTO produtos (nome, preco, descricao, categoria_id) VALUES ('$nome', '$preco', '$descricao', '$categoria_id')";

if ($conn->query($sql)) {
    header("Location: lista.php");
} else {
    echo "Erro ao salvar: " . $conn->error;
}
?>