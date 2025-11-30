<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resto</title>
</head>
<body>
    <h1 align="center">Resto</h1>
    <center>
        <form method="post">
            Valor 1: <input type="text" name="valor1"><br><br>
            Valor 2: <input type="text" name="valor2"><br><br>
            <input type="submit" value="Calcular"><br>
        </form>
    </center>

    <?php
        if($_POST){
            $v1=$_POST['valor1'];
            $v2=$_POST['valor2'];
            $total=$v1%$v2;
            echo "<p align='center'><b> O resto da divisão é $total </b></p>";
        }
    ?>
</body>
</html>