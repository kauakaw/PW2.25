<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> Projeto Soma </h1>

    <form method="post">
        Valor 1: <input type="text" name="valor1"><br>
        Valor 2: <input type="text" name="valor2"><br>
        <input type="submit" value="Calcular">
    </form>

    <?php
        if($_POST){
            $v1=$_POST['valor1'];
            $v2=$_POST['valor2'];
            $t=$v1+$v2;
            echo $t;
        }
    ?>
</body>
</html>