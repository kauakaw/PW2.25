<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 align="center">PI</h1>
    <center>
        <form method="post">
            Valor 1: <input type="text" name="valor1"><br><br>
            <input type="submit" value="Calcular"><br>
        </form>
    </center>

    <?php
        if($_POST){
            $v1=$_POST['valor1'];
            $total=$v1*pi();
            echo "<p align='center'><b> O valor de $v1 X pi é $total </b></p>";
        }
    ?>
</body>
</html>