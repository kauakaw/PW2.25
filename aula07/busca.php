<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="xstyle.css">
</head>
<body>
    <h1 align="center" class="titulo1">Busca de Produtos</h1>
    <center>
        <form method="post">
            Nome do Produto : <input type="text" name="nome" placeholder="Digite o nome do produto"><br><br>
            <input type="submit" value="Buscar" name="btnb">
 
        </form>
    </center>

    <?php
    $produtos = [
        ["nome" => "Manteiga", "preço" => 10.00, "quantidade" => 100],
        ["nome" => "Maçã", "preço" => 20.00, "quantidade" => 50],
        ["nome" => "Arroz", "preço" => 30.00, "quantidade" => 30],
        ["nome" => "Feijão", "preço" => 70.00, "quantidade" => 35],
        ["nome" => "Desifetante", "preço" => 90.00, "quantidade" => 10],
    ];

    if ($_POST){

    $nome = $_POST['nome'];
    echo "<br>";

    foreach($produtos as $item)
    {
        if($item['nome'] == $nome){
            echo "<p align='center'> Nome: " .$item['nome']. "<br><br> Valor: " .$item['preço']. "<br><br> Quantidade: " .$item['quantidade']."</p>";
        }
    }

    }
?>
</body>
</html>