<?php
        include('index.php');
        $nome = $_POST['nome'];
        $data = $_POST['data'];

        $dados = array();

        $dados[] = array('nome' => $nome, 'data' => $data);
        $json = json_encode($dados);
        file_put_contents('dados.json', $json);

        $json= file_get_contents('dados.json');
        $dados = json_decode($json, true);

        $v = count($dados);
        for($i = 0, $i < $v, $i++){
            echo "Tarefa:".$dados[$i]['nome']."<br>";
            echo "Data:".$dados[$i]['data']."<br>";
        };
?>