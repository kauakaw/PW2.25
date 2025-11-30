<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="xstyle.css">
</head>
<body>
    <h1 align="center" class="titulo1">Média Altura</h1>

    <?php
    $soma=0;
    $alunos = [
        ["nome" => "Marcos", "idade" => 10, "altura" => 1.30],
        ["nome" => "Ana", "idade" => 12, "altura" => 1.50],
        ["nome" => "Maria", "idade" => 15, "altura" => 1.61],
        ["nome" => "Pedro", "idade" => 14, "altura" => 1.62],
        ["nome" => "Mirta", "idade" => 14, "altura" => 1.40],
        ["nome" => "João", "idade" => 15, "altura" => 1.60],
        ["nome" => "Barbara", "idade" => 12, "altura" => 1.30],
        ["nome" => "Marcos", "idade" => 14, "altura" => 1.45],
        ["nome" => "Absalão", "idade" => 15, "altura" => 1.64],
        ["nome" => "Paulo", "idade" => 14, "altura" => 1.30]
    ];

    foreach($alunos as $item)
    {
        $soma = $soma + $item["altura"];
    }
    $media = $soma / 10;
    echo "<h4 align='center' class='titulo'>" .$media ."</h4><br>";
    
    echo "<h3 class='titulo'> Alunos com mais de 13 anos e altura abaixo da média: </h3><br>";
    foreach($alunos as $item)
    {
        if($item['altura'] < $media && $item['idade'] > 13){
            echo "<p class='bt'> Nome: " .$item['nome']. "<br><br> Idade: " .$item['idade']. "<br><br> Altura: " .$item['altura']."</p><br><hr>";
        }
    }

?>
</body>
</html>