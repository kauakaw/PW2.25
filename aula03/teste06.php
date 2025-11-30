<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado</title>
</head>
<body>
    <h1 align="center">Estado</h1>
    <center>
        <form method="post">
            Selecione um Estado:
            <select name="uf">
                <option value="SP">São Paulo</option>
                <option value="RJ">Rio De Janeiro</option>
                <option value="MG">Minas Gerais</option>
            </select>
            <br><br>
            <input type="submit" value="Calcular"><br>
        </form>
    </center>

    <?php
        if($_POST){
            $uf=$_POST['uf'];
            echo "<p align='center'><b> O estado selecionado é $uf </b></p>";
        }
    ?>
</body>
</html>