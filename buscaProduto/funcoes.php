<?php
    require_once 'conexao.php';

    function listar_categoria(){
        $conn = conectarBanco();
        $sql = "SELECT * FROM tb_categorias";
        $result = $conn->query($sql);

        $categorias = array();
        while ($categoria = $result->fetch_assoc()) {
            $categorias[] = $categoria;
        }        
        $conn->close();
        return $categorias;
    }

    function listar_produto($cat){
        $conn = conectarBanco();
        $sql = "SELECT * FROM tb_produto WHERE fk_categorias_id = $cat";
        $result = $conn->query($sql);

        $produtos = array();
        while ($produto = $result->fetch_assoc()) {
            $produtos[] = $produto;
        }
        $conn->close();
        return $produtos;
    }

    function cad_produto($nome_produto, $preco, $cat){
        $conn = conectarBanco();
        $sql = "INSERT INTO tb_produto ( tb_produto_nome, tb_produto_preco, fk_categorias_id)VALUES('$nome_produto', '$preco', $cat);";
        $result = $conn->prepare($sql);

        $result->execute();
        $conn->close();
    }

?>