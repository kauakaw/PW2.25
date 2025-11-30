<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    Selecione o tipo do investimento <br>
    
    <form action="" method="post">

    <select name="tipo">
    <option value="Poupança">Poupança</option>
    <option value="Fundo Simples">Fundo Simples</option>
    </select><br>

        <input type="text" name="valor" placeholder="Valor Investido" id="valor"><br>
        <input type="text" name="mes" placeholder="Meses" id="mes">
        <input type="submit" value="Calcular">
    </form>
    
    

    <?php 
        if($_POST) {
            include_once ("exercicio_103.2.php");
            $p = new poupanca();
            $f = new fundo();
            $valor = $_POST['valor'];
            $mes = $_POST['mes'];
            $tipo = $_POST['tipo'];
            if ($tipo == 'Poupança') {
                $p->setValorInvest($valor);
                $p->setMeses($mes);
                echo 'Valor final do seu investimento na Poupança: ' . $p->calcularInvest();
            } else if ($tipo == 'Fundo Simples'){
                $f->setValorInvest($valor);
                $f->setMeses($mes);
                echo 'Valor final do seu investimento no Fundo Simples: ' . $f->calcularInvest();
            } else {
                echo 'Opção inválida';
            }
        }
        ?>
</body>
</html>