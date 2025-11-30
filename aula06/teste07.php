<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1 align="center"> Cáculo de graus </h1>
<p align="center">
    <img src="img/triangulo.png" width="200" heigth="200"/>
</p>
    <center>
        <form method="post" action="selecoes2.php">
            Grau: <input type="text" name="txtgrau"
            placeholder="Digite o grau"><br><br>

            <select name="operacao">
                <option value="o"> Selecione uma opção </option>
                <option value="s"> Seno </option>
                <option value="c"> Cosseno </option>
                <option value="t"> Tangente </option>
            </select>
            <br><br>

            <input type="submit" value="Calcular">
        </form>
    </center>
</body>
</html>