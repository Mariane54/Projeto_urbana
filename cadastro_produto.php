
<?php
include(__DIR__ . '/../partials/head.php');
include(__DIR__ . '/../partials/header.php');
include(__DIR__ . '/../db/conexao.php');
$categorias = $conn->query("SELECT * FROM categoria")->fetch_All(MYSQLI_ASSOC);
?>

<div class="pagina">
  <h2>Cadastro</h2>
  <div class="form-caixa">
    <form action="salvar_produto.php" method="POST">
      <input type="text" name="nome" placeholder="Nome do produto" required>
      <input type="number" step="0.01" name="preco" placeholder="Preço" required>
      <input type="text" name="descricao" placeholder="Descrição">
      <select name="id_categoria" required>
        <option value="">Escolha a categoria</option>
         <?php foreach ($categorias as $cat): ?>
           <option value="<?= $cat['id'] ?>"><?= $cat['nome'] ?></option>
         <?php endforeach; ?>
      </select>
      <button type="submit">Cadastrar</button>
    </form>
  </div>
</div>
<?php include(__DIR__ . '/../partials/footer.php'); ?>


