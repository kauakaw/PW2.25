<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1 align="center"> Calculadora de Radio </h1>

    <center>
        <form method="post" action="radios.php">
            Valor 1: <input type="text" name="txtv1"
            placeholder="Digite o 1° valor"><br><br>

            Valor 2: <input type="text" name="txtv2"
            placeholder="Digite o 1° valor"><br><br>

            <input type="radio" value="Somar" name="op">Somar
            <input type="radio" value="Subtrair" name="op">Subtrair
            <input type="radio" value="MUltiplicar" name="op">Multiplicar
            <input type="radio" value="Dividir" name="op">Dividir

            <br><br>

            <input type="submit" value="Calcular">
        </form>
    </center>
</body>
</html>