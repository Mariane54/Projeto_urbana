
<?php
include(__DIR__ . '/../partials/head.php');
include(__DIR__ . '/../partials/header.php');
?>

<div class="pagina">
  <h2>Cadastro de cliente</h2>
  <div class="form-caixa">
    <form action="salvar_cliente.php" method="POST">
      <input type="text" name="nome" placeholder="Nome do cliente" required>
      <input type="email" step="email" placeholder="Email" required>
      <input type="text" name="telefone" placeholder="Telefone">
      <button type="submit">Cadastrar</button>
    </form>
  </div>
</div>
<?php include(__DIR__ . '/../partials/footer.php'); ?>


