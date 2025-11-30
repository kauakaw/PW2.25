<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Filtro por categoria </title>
    <link rel="stylesheet" href="xstyle.css">
</head>
<body>
    <h1 align="center" class="titulo1">Vitória Lanches</h1>
    <center>
            <h2>CADASTRO DE CLIENTE</h2>
            </form>
            <form method="post">
                <?php
                session_start(); // Sempre no início!

                // Acessando as variáveis de sessão
                if (isset($_SESSION['nome'])) {
                    echo "Usuário: " . $_SESSION['nome'];
                }
                ?>
                <br>
                Digite o seu nome completo: <input type="text" name="nome" required>
                <br>
                Digite o seu telefone: <input type="text" name="tel" required>
                <br>
                Digite o seu endereço: <input type="text" name="end" required>
                <br>
                Digite o seu número: <input type="text" name="num" required>
                <br><br>
            <button type="submit" name="verificar">CADASTRAR</button>
            </form>

    </center>

    <?php      
    if($_POST){
        require_once 'funcoes.php';

        $nome = $_SESSION['nome'];
        $cliente = $_POST['nome'];
        $tel = $_POST['tel'];
        $end = $_POST['end'];
        $num = $_POST['num'];

        cadCliente($nome, $tel, $end, $num, $nome);
    }
    ?>

</body>
</html>