<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <script type="text/javascript">
        function data(valor) {
            if (valor == 2)
        {
            document.getElementById("comum").style.display = 'block';
            document.getElementById("especial").style.display = 'none';
        } else if(valor == 3){
            document.getElementById("comum").style.display = 'none';
            document.getElementById("especial").style.display = 'block';
        }
        }
    </script>
    <form action="" method="post">
        Selecione o tipo do cheque <br>
        <input type="radio" name="cheque" value="comum" onclick=data(2)>Cheque Comum<br>
        <input type="radio" name="cheque" value="comum" onclick=data(3)>Cheque Especial<br>
        <input type="text" name="txtv" placeholder="Valor cheque comum" id="comum" style="display:none">
        <input type="text" name="txtv1" placeholder="Valor cheque especial" id="especial" style="display:none">
        <input type="submit" value="Calcular">
    </form>

    <?php 
        if($_POST) {
            include_once ("exercicio_polimorfismo_class.php");
            include_once ("exercicio_polimorfismo_class2.php");
            $c = new ChequeC();
            $e = new ChequeE();
            $valor = $_POST['txtv'];
            $valor1 = $_POST['txtv1'];
            $tipo = $_POST['cheque'];
            if ($tipo == 'comum') {
                $c->setValor($valor);
                echo 'Valor cheque comum é ' . $c->calcularJuros();
            } else if ($tipo == 'especial'){
                $e->setValor ($valor1);
                echo 'Valor chque especial é ' . $e->calcularJuros();
            } else {
                echo 'Opção inválida';
            }
        }
        ?>
</body>
</html>