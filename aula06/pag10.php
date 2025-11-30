<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1 align="center"> Calculadora de Seleção </h1>
    <center>
        <form method="post" action="selecoes.php">
            Valor 1 : <input type="text" name="txtv1"
            placeholder="Digite o 1° valor"><br><br>

            Valor 2: <input type="text" name="txtv2"
            placeholder="Digite o 2° valor"><br><br>

            <select name="operacao">
                <option> Soma </option>
                <option> Subtração </option>
                <option> Multiplicação </option>
                <option> Divisão </option>
            </select>
            <br><br>
            <input type="submit" value="Calcular">
        </form>
    </center>
</body>
</html>