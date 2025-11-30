<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        $valor = 100;
        $x = 10;
        echo ("O 1° valor é $valor <br> O 2° valor  é $x");

        echo ("O 1° valor é  $valor <br> ");
        echo ("O 2° valor é  $x");

        printf("O 1° valor é %d <br> O 2° valor é %d ", $valor, $x);

    ?>
</body>
</html>