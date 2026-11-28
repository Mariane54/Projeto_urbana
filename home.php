<?php
include '../db/conexao.php';
include '../partials/header.php';
?>

<h2>Produtos Destaques</h2>
<p>Produtos com preço abaixo de R$ 100,00</p>

<?php
// Só os produtos baratos = destaques
$sql = "SELECT p.*, c.nome AS categoria_nome 
        FROM produtos p 
        LEFT JOIN categoria c ON p.categoria_id = c.id 
        WHERE p.preco < 100";

$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    while ($produto = $resultado->fetch_assoc()) {
        echo "<div class='card'>";
        echo "<h3>" . $produto['nome'] . "</h3>";
        echo "<p>Categoria: " . $produto['categoria_nome'] . "</p>";
        echo "<p><strong>R$ " . $produto['preco'] . "</strong></p>";
        echo "<a href='#'>Comprar</a>";
        echo "</div>";
    }
} else {
    echo "<p>Nenhum produto em destaque.</p>";
}

include '../partials/footer.php';
?>