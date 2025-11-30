<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitória Lanches</title>
    <link rel="stylesheet" href="xstyle.css">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            background: #f8f9fa;
            color: #333;
        }

        header {
            background: #d32f2f;
            color: white;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            background: #b71c1c;
            padding: 10px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 15px;
            border-radius: 6px;
            transition: background 0.3s;
        }

        nav a:hover {
            background: #f44336;
        }

        main {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #d32f2f;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            padding: 15px;
            background: #f1f1f1;
            margin-top: 40px;
            font-size: 14px;
            color: #666;
        }
        .cardapio-container {
   display: grid;
   grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
   gap: 20px;
}

.card {
   border: 1px solid #ddd;
   padding: 15px;
   border-radius: 10px;
   text-align: center;
   background: #fff;
   box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.card img {
   max-width: 100%;
   height: 150px;
   object-fit: cover;
   border-radius: 8px;
}
    </style>
</head>
<body>

    <header>
        <h1>Vitória Lanches</h1>
    </header>

    <nav>
        <a href="cliente.php?pagina=cadPedido.php">📝 Pedidos</a>
        <a href="cliente.php?pagina=acompPedido.php">⏳ Acompanhar</a>
    </nav>

    <main>

        <?php      
        if(isset($_GET['pagina'])) {
            $pagina = $_GET['pagina'] . '.php';
            if (file_exists($pagina)) {
                include($pagina);
            } else {
                echo "<p style='text-align:center; color:red;'>Página não encontrada.</p>";
            }
        } else {

    echo "<h2>Cardápio</h2>";
          

    include_once 'class.php';
    include_once 'conexao.php';

    $sql = "SELECT * FROM tb_produto";
    $result = consulta($sql);

    $indice_de_produto = 0;
    $produtos = [];

    if ($result->num_rows > 0) {

        echo "<div class='cardapio-container'>";    

        while ($row = $result->fetch_assoc()) {

            $produtos[$indice_de_produto] = new Produto(
                htmlspecialchars($row['tb_produto_id'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($row['tb_produto_nome'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($row['tb_produto_desc'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($row['tb_produto_preco_unit'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($row['fk_tipo_produto_id'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($row['tb_produto_imagem'], ENT_QUOTES, 'UTF-8')
            );

            echo "<div class='card'>";    
            echo "<h3>" . $produtos[$indice_de_produto]->nome . "</h3>";
            echo "<img src='" . $produtos[$indice_de_produto]->imagem . "' alt='" . $produtos[$indice_de_produto]->nome . "'>";
            echo "<p>" . $produtos[$indice_de_produto]->descricao . "</p>";
            echo "<p>Preço: R$ " . number_format($produtos[$indice_de_produto]->preco_unitario, 2, ',', '.') . "</p>";
            ?>

            <form method="POST" action="controls/adicionar_carrinho.php">
                <input type="hidden" name="id_produto" value="<?php echo $produtos[$indice_de_produto]->id; ?>">
                <input type="hidden" name="nome_produto" value="<?php echo $produtos[$indice_de_produto]->nome; ?>">
                <input type="hidden" name="descricao_produto" value="<?php echo $produtos[$indice_de_produto]->descricao; ?>">
                <input type="hidden" name="preco_unitario" value="<?php echo $produtos[$indice_de_produto]->preco_unitario; ?>">
                <input type="hidden" name="quantidade" value="1">
                <input type="hidden" name="observacao" value="">
                <button class="btn-atualizar" type="submit">Adicionar ao Carrinho</button>
            </form>

            <?php
            echo "</div>"; 
            $indice_de_produto++;

        } 

        echo "</div>"; 

    } else {
        echo "<p>Nenhum produto encontrado no cardápio.</p>";  
    }
}


        ?>
    </main>

</body>
</html>
