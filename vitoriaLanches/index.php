<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Vitória Lanches</title>
  <head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(135deg, #b71c1c, #ff6512ff); /* gradiente vermelho */
    }
    .container {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.3);
      text-align: center;
      width: 350px;
      animation: fadeIn 1s ease-in-out;
    }
    .container h1 {
      margin-bottom: 10px;
      color: #b71c1c;
    }
    .container h2 {
      margin-bottom: 25px;
      color: #333;
    }
    input, select {
      width: 90%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: 0.3s;
    }
    input:focus, select:focus {
      border-color: #b71c1c;
      outline: none;
      box-shadow: 0 0 6px #f44336;
    }
    button {
      width: 45%;
      padding: 12px;
      margin: 10px 5px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    button[name="acao"][value="1"] {
      background: #b71c1c;
      color: #fff;
    }
    button[name="acao"][value="2"] {
      background: #f44336;
      color: #fff;
    }
    button:hover {
      transform: scale(1.05);
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Vitória Lanches</h1>
    <h2>Login</h2>
    <form method="post">
      <input type="text" name="username" placeholder="Digite o usuário" required>
      <input type="password" name="senha" placeholder="Digite a senha" required>
      <select name="tipouser">
        <?php 
        require_once 'funcoes.php';
        $tipos = listar_tipo();
        foreach ($tipos as $item):
          echo "<option value=".$item['tb_tipo_login_id'].">".$item['tb_tipo_login_desc']."</option>";
        endforeach;
        ?>
      </select>
      <br>
      <button type="submit" name="acao" value="1">ENTRAR</button>
      <button type="submit" name="acao" value="2">CADASTRAR</button>
    </form>
  </div>

  <?php if($_POST){ require_once 'funcoes.php'; session_start(); //
  // Sempre no início! 
  // Criando variáveis de sessão
   $_SESSION['nome'] = $_POST['username']; 
   $acao = $_POST['acao']; 
   $nome = $_POST['username']; 
   $senha = $_POST['senha']; 
   $tipo = $_POST['tipouser']; 
   if($acao == "1"){ 
    verificar($nome, $senha, $tipo); 
    } elseif ($acao == "2") { 
        cad($nome, $senha, $tipo); } 
    } ?>
</body>
</html>
