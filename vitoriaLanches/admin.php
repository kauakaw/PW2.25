<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Vitória Lanches</title>
    <link rel="stylesheet" href="xstyle.css">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            background: #f8f9fa;
            color: #333;
        }

        header {
            background: #d32f2f;
            color: white;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            background: #b71c1c;
            padding: 10px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 15px;
            border-radius: 6px;
            transition: background 0.3s;
        }

        nav a:hover {
            background: #f44336;
        }

        main {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #d32f2f;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            padding: 15px;
            background: #f1f1f1;
            margin-top: 40px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>

    <header>
        <h1>Vitória Lanches - Admin</h1>
    </header>

    <nav>
        <a href="admin.php?pagina=cadProduto">📦 Produtos</a>
        <a href="admin.php?pagina=cadPedido">📝 Cadastrar Pedido</a>
        <a href="admin.php?pagina=acompPedido">⏳ Acompanhar</a>
        <a href="admin.php?pagina=relatorio">📊 Relatórios</a>
    </nav>

    <main>
        <h2>Área Administrativa</h2>

        <?php      
        if(isset($_GET['pagina'])) {
            $pagina = $_GET['pagina'] . '.php';
            if (file_exists($pagina)) {
                include($pagina);
            } else {
                echo "<p style='text-align:center; color:red;'>Página não encontrada.</p>";
            }
        } else {
            echo "<p style='text-align:center;'>Bem-vindo ao painel administrativo! Escolha uma opção acima.</p>";
        }
        ?>
    </main>

</body>
</html>
