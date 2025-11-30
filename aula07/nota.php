<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="xstyle.css">
</head>
<body>
    <h1 align="center" class="titulo1">Busca de Notas</h1>
    <center>
        <form method="post">
            Nota: <input type="text" name="nota" placeholder="Digite a nota"><br><br>
            <input type="submit" value="Buscar" name="btnb">
 
        </form>
    </center>

    <?php
    $alunos = [
        ["nome" => "Kauã", "nota" => 10],
        ["nome" => "Kaique", "nota" => 8],
        ["nome" => "João", "nota" => 8],
        ["nome" => "Vitor", "nota" => 7],
        ["nome" => "Marcos", "nota" => 8],
    ];

    if ($_POST){

    $nota = $_POST['nota'];
    echo "<br>";
    echo  "<p align = 'center' class='titulo'> Alunos com essa nota: </p><br>";

    foreach($alunos as $item)
    {
        if($item['nota'] == $nota){
            echo "<p align='center'>" .$item['nome']. "</p>";
        }
    }

    }
?>
</body>
</html>