<style>
/* Container do form e da tabela */
.form-table-container {
    width: 90%;
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    animation: fadeIn 1s ease-in-out;
}

/* Títulos */
.form-table-container h2,
.form-table-container h3 {
    text-align: center;
    color: #b71c1c;
}

/* Formulário */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 20px;
}

label {
    font-weight: bold;
    margin-bottom: 5px;
}

input, select {
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    transition: 0.3s;
    width: 100%;
}

input:focus, select:focus {
    border-color: #f44336;
    outline: none;
    box-shadow: 0 0 6px #f44336;
}

/* Botões */
.btn-group {
    display: flex;
    justify-content: space-between;
    margin-top: 15px;
}

button {
    flex: 1;
    margin: 5px;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button[name="acao"][value="btc"] { background: #4caf50; color: #fff; }
button[name="acao"][value="bta"] { background: #ff9800; color: #fff; }
button[name="acao"][value="bte"] { background: #d32f2f; color: #fff; }
button[name="acao"][value="btb"] { background: #1976d2; color: #fff; }

button:hover {
    transform: scale(1.05);
    opacity: 0.9;
}

/* Tabela */
table {
    width: 100%;
    margin-top: 30px;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th {
    background: #b71c1c;
    color: #fff;
}

tr:hover {
    background: #f9f9f9;
}

/* Animação */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>


<div class="form-table-container">
    <h2>CADASTRO DE PRODUTO</h2>

    <?php 
        require_once 'funcoes.php';
        if (isset($_POST['acao']) && $_POST['acao'] == 'btb'){
            $cod = $_POST['cod'];
            $produtos= buscar_produto($cod);
        }
    ?>

    <form method="post">
        <label>CÓDIGO:</label>
        <input type="text" name="cod" value="<?php echo isset($produtos['tb_produto_id']) ? htmlspecialchars($produtos['tb_produto_id']) : ''; ?>">

        <label>TIPO PRODUTO:</label>
        <select name="tipoProduto">
            <?php 
            $tipos = listar_tipoProduto();
            foreach ($tipos as $item):
                $selected = (isset($produtos['fk_tipo_produto_id']) && $produtos['fk_tipo_produto_id'] == $item['tb_tipo_produto_id']) ? "selected" : "";
                echo "<option value='{$item['tb_tipo_produto_id']}' $selected>{$item['tb_tipo_produto_desc']}</option>";
            endforeach;
            ?>
        </select>

        <label>NOME:</label>
        <input type="text" name="nomeProduto" value="<?php echo isset($produtos['tb_produto_nome']) ? htmlspecialchars($produtos['tb_produto_nome']) : ''; ?>">

        <label>PREÇO UNITÁRIO:</label>
        <input type="text" name="preco" value="<?php echo isset($produtos['tb_produto_preco_unit']) ? htmlspecialchars($produtos['tb_produto_preco_unit']) : ''; ?>">

        <label>DESCRIÇÃO:</label>
        <input type="text" name="desc" value="<?php echo isset($produtos['tb_produto_desc']) ? htmlspecialchars($produtos['tb_produto_desc']) : ''; ?>">

        <div class="btn-group">
            <button type="submit" name="acao" value="btc">CADASTRAR</button>
            <button type="submit" name="acao" value="bta">ATUALIZAR</button>
            <button type="submit" name="acao" value="bte">EXCLUIR</button>
            <button type="submit" name="acao" value="btb">BUSCAR</button>
        </div>
    </form>

    <h3>PRODUTOS CADASTRADOS</h3>
    <table>
        <tr><th>ID</th><th>PRODUTO</th><th>PREÇO</th><th>DESCRIÇÃO</th></tr>
        <?php 
        $produtos = listar_produtos();
        foreach ($produtos as $umprodutoporvez): ?>
            <tr>
                <td><?= htmlspecialchars($umprodutoporvez['tb_produto_id']) ?></td>
                <td><?= htmlspecialchars($umprodutoporvez['tb_produto_nome']) ?></td>
                <td>R$ <?= number_format($umprodutoporvez['tb_produto_preco_unit'], 2, ',', '.') ?></td>
                <td><?= htmlspecialchars($umprodutoporvez['tb_produto_desc']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php      
if($_POST){
require_once 'funcoes.php';

$acao = $_POST['acao'];
$cod = $_POST['cod'];
$tipoProduto = $_POST['tipoProduto'];
$nomeProduto = $_POST['nomeProduto'];
$preco = $_POST['preco'];
$desc = $_POST['desc'];

if ($acao == "btc") {
    cadProduto($tipoProduto, $nomeProduto, $preco, $desc);
} elseif ($acao == "bta") {
    atualizarProduto($tipoProduto, $nomeProduto, $preco, $desc, $cod);
}
elseif ($acao == "bte") {
    excluirProduto($cod);
}elseif ($acao == "btb") {
    $produtos = buscar_produto($cod); 
}
}
?>