<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Potência</title>
</head>
<body>
    <h1 align="center">Potência</h1>
    <center>
        <form method="post">
            Valor 1: <input type="text" name="valor1"><br><br>
            Valor 2: <input type="text" name="valor2"><br><br>
            <input type="submit" value="Calcular"><br><br>
        </form>
    </center>
    <?php
        if($_REQUEST){
            $v1=$_REQUEST['valor1'];
            $v2=$_REQUEST['valor2'];
            $total=pow($v1,$v2);
            echo "<p align='center'><b> O resultado da potência é $total </b></p>";
        }
    ?>
</body>
</html>