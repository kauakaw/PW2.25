<?php
    require_once 'conexao.php';

    function listar_tipo(){
        $conn = conectarBanco();
        $sql = "SELECT * FROM tb_tipo_login";
        $result = $conn->query($sql);

        $tipos = array();
        while ($tipo = $result->fetch_assoc()) {
            $tipos[] = $tipo;
        }        
        $conn->close();
        return $tipos;
    }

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

    function verificar($nome, $senha, $tipo){
    $conn = conectarBanco();

    $sql = "SELECT * FROM tb_login WHERE tb_login_username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nome);
    $stmt->execute();
    $result = $stmt->get_result();

    $sql2 = "SELECT * FROM tb_login WHERE tb_login_senha = ?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("s", $senha);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $sql3 = "SELECT * FROM tb_login WHERE fk_tipo_login_id = ?";
    $stmt3 = $conn->prepare($sql3);
    $stmt3->bind_param("s", $tipo);
    $stmt3->execute();
    $result3 = $stmt3->get_result();

    $sql4 = "SELECT * FROM tb_cliente WHERE fk_login_username = ?";
    $stmt4 = $conn->prepare($sql4);
    $stmt4->bind_param("s", $nome);
    $stmt4->execute();
    $result4 = $stmt4->get_result();

    // Verifica se existe
    if ($result->num_rows > 0 && $result2->num_rows > 0 && $result3->num_rows > 0 && $result4->num_rows > 0) {
        header("Location: cliente.php");
    }
    elseif ($result->num_rows > 0 && $result2->num_rows > 0 && $result3->num_rows > 0) {
        if($tipo == '1'){
            header("Location: cadCliente.php");
            exit();
        }elseif ($tipo == '2'){
            header("Location: admin.php");
            exit();
        }
    } else {
        echo "<script>alert('Usuário não encontrado!');</script>";
    }

    $stmt->close();
    $stmt2->close();
    $stmt3->close();
    $conn->close();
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
?>