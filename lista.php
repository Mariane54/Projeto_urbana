


<?php include '../partials/head.php'; ?>
<?php include '../partials/header.php'; ?>
<?php include '../db/conexao.php'; ?>

<h2 style="text-align:center;">Nossos Produtos</h2>

<!-- LUPINHA E FILTRO -->
<form method="GET" style="text-align:center; margin-bottom:20px;">
  <input type="text" name="busca" placeholder="🔍 Buscar produto..." value="<?php echo $_GET['busca'] ?? ''; ?>" style="padding:8px; width:250px; border-radius:5px; border:1px solid #ccc;">
  <button type="submit" style="padding:8px 15px; background:#1a1a3a; color:white; border:none; border-radius:5px; cursor:pointer;">Buscar</button>
</form>

<div style="display:flex; flex-wrap:wrap; justify-content:center; gap:20px; padding:20px;">
<?php
$busca = $_GET['busca'] ?? '';

if ($busca != '') {
  $resultado = $conn->query("SELECT * FROM produtos WHERE nome LIKE '%$busca%'");
} else {
  $resultado = $conn->query("SELECT * FROM produtos");
}

while ($produto = $resultado->fetch_assoc()):
?>
  <div style="border:1px solid #ddd; padding:15px; width:220px; text-align:center; border-radius:10px;">
    <h3><?php echo $produto['nome']; ?></h3>
    <p>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
    <a href="cadastro_cliente.php" style="display:inline-block; background:#1a1a3a; color:white; padding:8px 20px; text-decoration:none; border-radius:5px;">Comprar</a>
  </div>
<?php endwhile; ?>
</div>

<?php include '../partials/footer.php'; ?>



