<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <a href="./index.php?p=p1">Página 01</a>
     <a href="./index.php?p=p2">Página 02</a>

     <br>

    <?php 
        $valor=@$_GET['p'];
        if($valor == 'p1'){
            require_once 'pag01.php';
        }
        else if($valor == 'p2'){
            require_once 'pag06.php';
        }
    ?>
</body>
</html>