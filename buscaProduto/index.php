<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Filtro por categoria </title>
    <link rel="stylesheet" href="xstyle.css">
</head>
<body>
    <h1 align="center" class="titulo1">Catálogo de Produtos</h1>
    <center>
        <form method="post">
            <h2>Buscar por Categoria com Filtro</h2>
            <form method="post">
                <select name="categoria_id">
                    <?php 
                    require_once 'funcoes.php';
                    $categorias = listar_categoria();

                    foreach ($categorias as $item):
                        echo "<option value=".$item['tb_categorias_id'].">".$item['tb_categorias_nome']."</option>";
                    endforeach;
                    ?>
                </select>
                <button type="submit">Buscar</button>

                <h3>Produtos Encontrados</h3>
            <table>
                <tr><th>Produto</th><th>Preço</th><th>Categoria</th></tr>
                <?php 
                require_once 'funcoes.php';

                $produtos = array();
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $cat = $_POST['categoria_id'];
                    $produtos = listar_produto($cat);
                }
                foreach ($produtos as $umprodutoporvez): ?>
                    <tr>
                        <td><?= htmlspecialchars($umprodutoporvez['tb_produto_nome']) ?></td>
                        <td>R$ <?= number_format($umprodutoporvez['tb_produto_preco'], 2, ',', '.') ?></td>
                        <td><?= htmlspecialchars($umprodutoporvez['fk_categorias_id']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </form>
         
        <br><br><br>

        <form action="" method="post"> 
        Digite o nome do produto : <input type="text" name="nome_produto">
        <br>
        Digite o preço : <input type="num" name="preco">
        <br>
        Selecione a Categoria:
        <select name="categoria_id">
            <?php 
                require_once 'funcoes.php';
                $categorias = listar_categoria();

                foreach ($categorias as $item):
                    echo " <option value=".$item['tb_categorias_id'].">".$item['tb_categorias_nome']."</option>";
                endforeach;
                ?>
        </select>

        <br>
        <input type="submit" value="Cadastrar" name="cadastrar">
        </form>
    </center>

    <?php      
    if($_POST){
        require_once 'funcoes.php';

        $nome_produto = $_POST['nome_produto'];
        $preco = $_POST['preco'];
        $cat = $_POST['categoria_id'];

        cad_produto($nome_produto, $preco, $cat);
    }
    ?>

</body>
</html>