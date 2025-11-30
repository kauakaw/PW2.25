<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 align="center">Raiz Quadrada</h1>
    <center>
        <form method="get">
            Valor 1: <input type="text" name="valor1"><br><br>
            <input type="submit" value="Calcular">
        </form>
    </center>

    <?php
        if($_GET){
            $v1=$_GET['valor1'];
            $total=sqrt($v1);
            echo "<p align='center'><b> O resultado da raiz quadrada é $total </b></p>";
        }
    ?>
</body>
</html>