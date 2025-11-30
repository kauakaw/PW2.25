<?php
    require_once 'conexao.php';

    function listar_tipoProduto(){
        $conn = conectarBanco();
        $sql = "SELECT * FROM tb_tipo_produto";
        $result = $conn->query($sql);

        $tipos = array();
        while ($tipo = $result->fetch_assoc()) {
            $tipos[] = $tipo;
        }        
        $conn->close();
        return $tipos;
    }

    function verificar($nome, $senha){
        $conn = conectarBanco();

        $sql = "SELECT * FROM tb_login WHERE tb_login_username = ? and tb_login_senha = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $nome, $senha);
        $stmt->execute();
        $result = $stmt->get_result();

        // Verifica se existe
        if ($result->num_rows > 0) { 
            $dados = $result->fetch_assoc();
            $tipo = $dados['tb_login_tipo'];

            if($tipo == 'client'){
                header("Location: cliente.php");
                exit();
            }elseif ($tipo == 'admin'){
                header("Location: admin.php");
                exit();
            }
        }else {
            echo "
            <script>
            Swal.fire({
            icon: 'error', // pode ser 'info', 'warning', 'error', 'success'
            title: 'Atenção!',
            text: 'Usuário não encontrado',
            showConfirmButton: true,
            confirmButtonColor: '#3085d6',
            timer: 3000
            });
            </script>
            ";
        }
        $stmt->close();
    }

    function cad($nome, $senha, $tipo){
        $conn = conectarBanco();
        try{
            if($tipo == "1"){
            $sql = "INSERT INTO tb_login ( tb_login_username, tb_login_senha, fk_tipo_login_id)VALUES('$nome', '$senha', $tipo);";
            $result = $conn->prepare($sql);
            $result->execute(); 
            echo "
            <script>
            Swal.fire({
            icon: 'info', // pode ser 'info', 'warning', 'error', 'success'
            title: 'Atenção!',
            text: 'Dados salvos com sucesso!',
            showConfirmButton: true,
            confirmButtonColor: '#3085d6',
            timer: 3000
            });
            </script>
            ";
            }elseif($tipo == "2"){
                echo "
                <script>
                Swal.fire({
                icon: 'info', // pode ser 'info', 'warning', 'error', 'success'
                title: 'Atenção!',
                text: 'Não é possível cadastrar um usuário!',
                showConfirmButton: true,
                confirmButtonColor: '#3085d6',
                timer: 3000
                });
                </script>
                ";
            }
        } catch(Exception){
            $sql = "SELECT * FROM tb_login WHERE tb_login_username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $nome);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0 ) {
                echo "
                <script>
                Swal.fire({
                icon: 'info', // pode ser 'info', 'warning', 'error', 'success'
                title: 'Atenção!',
                text: 'Este usuário já existe!',
                showConfirmButton: true,
                confirmButtonColor: '#3085d6',
                timer: 3000
                });
                </script>
                ";
            }else{
                echo "
                <script>
                Swal.fire({
                icon: 'info', // pode ser 'info', 'warning', 'error', 'success'
                title: 'Atenção!',
                text: 'Tente novamente!',
                showConfirmButton: true,
                confirmButtonColor: '#3085d6',
                timer: 3000
                });
                </script>
                ";
            }
                        
        }
        
        $conn->close();
    }

    function cadCliente($cliente, $tel, $end, $num, $nome){
        $conn = conectarBanco();
        $sql = "INSERT INTO tb_cliente ( tb_cliente_nome, tb_cliente_tel, tb_cliente_endereco, tb_cliente_endereco_num, fk_login_username)VALUES('$nome', '$tel', '$end', '$num', '$nome');";
        $result = $conn->prepare($sql);
        $result->execute(); 
        echo "Cadastrado com sucesso";
        header("Location: CadPedido.php");
        
        $conn->close();
    }

    function cadProduto($tipoProduto, $nomeProduto, $preco, $desc){
    $conn = conectarBanco();
    $sql = "INSERT INTO tb_produto ( tb_produto_nome, tb_produto_desc, tb_produto_preco_unit, fk_tipo_produto_id)VALUES('$nomeProduto', '$desc', '$preco', $tipoProduto);";
    $result = $conn->prepare($sql);
    $result->execute(); 
    echo "
    <script>
    Swal.fire({
    icon: 'successr', // pode ser 'info', 'warning', 'error', 'success'
    title: 'Sucesso!',
    text: 'Dados salvos com sucesso!',
    showConfirmButton: true,
    confirmButtonColor: '#3085d6',
    timer: 3000
    });
    </script>
    ";
    
    $conn->close();
    }

    function atualizarProduto($tipoProduto, $nomeProduto, $preco, $desc, $cod){
    if($nomeProduto=='' && $preco=='' && $desc==''){
        echo "
        <script>
        Swal.fire({
        icon: 'info', // pode ser 'info', 'warning', 'error', 'success'
        title: 'Atenção!',
        text: 'Para atualizar faça uma busca antes.',
        showConfirmButton: true,
        confirmButtonColor: '#3085d6',
        timer: 3000
        });
        </script>
        ";
    }else{
        $conn = conectarBanco();
        $sql = "UPDATE tb_produto 
                SET tb_produto_nome = ?, 
                    tb_produto_preco_unit = ?, 
                    tb_produto_desc = ?, 
                    fk_tipo_produto_id = ?
                WHERE tb_produto_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdsii", $nomeProduto, $preco, $desc, $tipoProduto, $cod);
        $stmt->execute();
        $stmt->close(); 
        echo "
        <script>
        Swal.fire({
        icon: 'success',
        title: 'Sucesso!',
        text: 'Dados atualizados com sucesso!',
        showConfirmButton: true,
        confirmButtonColor: '#3085d6',
        timer: 2500
        });
        </script>
        ";
        
        $conn->close();
    }
    
    }

    function excluirProduto($cod){
    $conn = conectarBanco();
    $sql = "DELETE FROM tb_produto WHERE tb_produto_id = '$cod'";
    $result = $conn->prepare($sql);
    $result->execute(); 
    echo "
    <script>
    Swal.fire({
    icon: 'sucess', // pode ser 'info', 'warning', 'error', 'success'
    title: 'Sucesso!',
    text: 'Dados excluidos com sucesso!',
    showConfirmButton: true,
    confirmButtonColor: '#3085d6',
    timer: 3000
    });
    </script>
    ";

    
    $conn->close();
    }

    function listar_produtos(){
    $conn = conectarBanco();
    $sql = "SELECT * FROM tb_produto";
    $result = $conn->query($sql);

    $produtos = array();
    while ($produto = $result->fetch_assoc()) {
        $produtos[] = $produto;
    }
    $conn->close();
    return $produtos;
    }
    
    function buscar_produto($cod){
    $conn = conectarBanco();
    $sql = "SELECT * FROM tb_produto WHERE tb_produto_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cod);
    $stmt->execute();

    $result = $stmt->get_result();
    $produto = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

    return $produto;
    }

    function cardapio(){
        include_once 'class.php';
        // salva a string que será executdo no banco dentro da variável
        $sql = "SELECT * FROM tb_produto";
        // executa a consulta no banco de dados, que no meu caso também está em um arquivo separado só não fiz o include aqui, pois já foi feito no index.php
        $result = consulta($sql);
        // exibe os produtos em cards se houver resultados

        $produto = $result->fetch_assoc();
        
        $indice_de_produto = 0;
        if ($result->num_rows > 0) {
            //cria uma div para conter os cards bunitinhos e organizados 
            echo "<div class='cardapio-container'>";    
            while ($row = mysqli_fetch_assoc($result)) {
                // cria a instancia do objeto produto usado como refeência um indice
                // o arquivo onde tem a carrega da classe produto já foi incluido no index.php, 
                // o cardapio.php é chamado dentro do index.php
                $produto[$indice_de_produto] = new Produto(htmlspecialchars($row['tb_produto_id'], ENT_QUOTES, 'UTF-8'),
                                                        htmlspecialchars($row['tb_produto_nome'], ENT_QUOTES, 'UTF-8'),
                                                        htmlspecialchars($row['tb_produto_desc'], ENT_QUOTES, 'UTF-8'),
                                                        htmlspecialchars($row['tb_produto_preco_unit'], ENT_QUOTES, 'UTF-8'),
                                                        htmlspecialchars($row['fk_tipo_produto_id'], ENT_QUOTES, 'UTF-8'),
                                                        htmlspecialchars($row['tb_produto_img'], ENT_QUOTES, 'UTF-8')
                                                        );

                echo "<div class='card'>";
                // e Quando for relevante mostra na tela, por exemplo id e tipo não são mostrados       
                echo "<h3>" . htmlspecialchars($produto[$indice_de_produto]->nome) . "</h3>";
                echo "<img src='" . htmlspecialchars($produto[$indice_de_produto]->imagem) . "' alt='" . htmlspecialchars($produto[$indice_de_produto]->nome) . "'>";
                echo "<p>" . htmlspecialchars($produto[$indice_de_produto]->descricao) . "</p>";
                echo "<p>Preço: R$ " . htmlspecialchars($produto[$indice_de_produto]->preco_unitario) . "</p>";        
                $quantidade = 1;
                $observacao = '';
                ?>
                <form method="POST" action="controls/adicionar_carrinho.php">
                    <input type="hidden" name="id_produto" value="<?php echo htmlspecialchars($produto[$indice_de_produto]->id); ?>">
                    <input type="hidden" name="nome_produto" value="<?php echo htmlspecialchars($produto[$indice_de_produto]->nome); ?>">
                    <input type="hidden" name="descricao_produto" value="<?php echo htmlspecialchars($produto[$indice_de_produto]->descricao); ?>">
                    <input type="hidden" name="preco_unitario" value="<?php echo htmlspecialchars(number_format($produto[$indice_de_produto]->preco_unitario, 2, ',', '.')); ?>">
                    <input type="hidden" name="quantidade" value="1">
                    <input type="hidden" name="observacao" value="">
                    <button class="btn-atualizar" type="submit">Adicionar ao Carrinho</button>
                </form>
                <?php
                // professor burrou aqui errou umas três vezes o fechamento da div do card de produto...
                // para não ter de ficar colocando um monte de echo para fazer o botao de formulários
                // eu fechei o PHP e abri o form normal do html depois abri novamente a tag de php 
                // e continuei o fechamento da div e restante do código normalmente
                echo "</div>"; // fecha o card
                $indice_de_produto++;
            } // fecha o while
            echo "</div>"; // fecha o container de produtos
        }  // fecha o if
        else {
            echo "<p>Nenhum produto encontrado no cardápio.</p>";  
                }
                ?>
                <?php
        // views/cardapio.php
        
        }       
?>