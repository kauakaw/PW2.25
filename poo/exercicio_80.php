<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio_80</title>
</head>
<body>
    <h1>Calculadora</h1>
    <form action="" method="POST">
        <input type="text" name="nome" placeholder="Informe o nome do produto:"><br><br>
        <input type="text" name="v1" placeholder="Informe o preço de custo:"><br><br>
        <input type="text" name="v2" placeholder="Informe o preço de venda:"><br><br>
        <input type="submit" value="Calcular">
    </form>

    <?php
        if ($_POST) {
            $v1 = $_POST['v1'];
            $v2 = $_POST['v2'];
            $nome = $_POST['nome'];
            include_once('exercicio_80Class.php');
            $o = new oitenta();

            $o->setNome($nome);
            $o->setPrecoCusto($v1);
            $o->setPrecoVenda($v2);

            echo "Preço de Custo: " . $o->getPrecoCusto() . "<br>";
            echo ("Preço de Venda: " . $o->getPrecoVenda() . "<br>");
            echo ("Margem de Lucro: " . $o->calcularMargemLucro(). "<br>");
            echo ("Margem de Lucro Percentual (%): " . $o->getMargemLucroPorcentagem());
        }
    ?>
</body>
</html>