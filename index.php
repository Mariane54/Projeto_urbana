<?php
include(__DIR__ . '/db/conexao.php');

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urbana</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .pagina {
            display: none;
            padding: 20px;
        }

        .pagina.ativa {
            display: block;
        }

        nav {
            background-color: #bbb;
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-weight: bold;
            font-size: 20px;
        }

        .menu a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
            font-size: 14px;
            cursor: pointer;
        }

        .banner {
            background-color: #222;
            color: white;
            text-align: center;
            padding: 60px 20px;
        }

        .banner h1 {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .banner p {
            margin-bottom: 24px;
            font-size: 15px;
        }

        .botao {
            background-color: #a62c4c;
            color: white;
            padding: 10px 22px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .botao:hover {
            background-color: #a6c2cc;
        }

        .produtos {
            padding: 40px 20px;
            text-align: center;
        }

        .produtos h2 {
            margin-bottom: 30px;
            font-size: 22px;
        }

        .grid-produtos {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .card-produto {
            border: 1px solid #389;
            padding: 18px;
            width: 180px;
            border-radius: 3px;
        }

        footer {
            background-color: #f2f2f2;
            text-align: center;
            padding: 16px;
            font-size: 13px;
            margin-top: 30px;
        }

        .form-cadastro {
            max-width: 420px;
            width: 90%;
            margin: 0 auto;
        }

        .form-cadastro h2 {
            text-align: center;
            margin-bottom: 24px;
        }

        .form-cadastro input {
            width: 100%;
            padding: 10px;
            margin-bottom: 14px;
            border: 1px solid #555;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo">Urbana</div>
        <div class="menu">
            <a href="/projeto/index.php">Início</a>
            <a href="/projeto/pages/lista.php">Produtos</a>
            <a href="/projeto/pages/cadastro_produto.php">Cadastro</a>
        </div>
    </nav>

    <div class="pagina ativa" id="inicio">
        <section class="banner">
            <h1>Tudo para você se sentir confortável</h1>
            <p>Tênis elegantes e confortáveis com os melhores preços.</p>
            <a class="botao" href="/projeto/pages/lista.php">Ver produtos</a>
        </section>

<?php

?>

<h2 style="text-align:center;">Produtos em destaque</h2>

<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:20px; max-width:1000px; margin:0 auto; padding:20px; box-sizing:border-box;">
<?php
$resultado = $conn->query("SELECT * FROM produtos WHERE preco <=100 LIMIT 8");
while ($produto = $resultado->fetch_assoc()):
?>
  <div style="border:1px solid #ddd; padding:15px; text-align:center; border-radius:10px; background:white; box-sizing:border-box; overflow:hidden;">
    <h3 style="margin:5px 0; font-size:16px; white-space:nowrap; overflow:hidden;"><?php echo $produto['nome']; ?></h3>
    <p style="margin:5px 0;">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
    <a href="pages/cadastro_cliente.php" style="display:inline-block; background:#1a1a3a; color:white; padding:8px 20px; text-decoration:none; border-radius:5px;">Comprar</a>
  </div>
<?php endwhile; ?>

</div> 


<?php


?>

        </section>
    </div>

    <script>
        function trocarPagina(idPagina) {
            const paginas = document.querySelectorAll('.pagina');
            paginas.forEach(pagina => pagina.classList.remove('ativa'));
            document.getElementById(idPagina).classList.add('ativa');
        }
    </script>
</body>
</html>



