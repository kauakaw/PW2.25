<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listando itens de pasta de arquivos</title>
</head>
<body>
    <h1>Página de Arquivos</h1>

    <?php 
        $path="arquivos/";
        $diretorio = dir($path);
        echo "Lista de arquivo do diretório <b>".$path."</b><br><br>";

        while($arquivo=$diretorio -> read()){
            echo "<a href='".$path.$arquivo."'>".$arquivo."</a><br>";
        }
        $diretorio -> close();
    ?>
</body>
</html>