<?php
    $clientes = array (
        1 => array('nome' => 'Jose Silva',
        'telefone' => '99999-9999',
        'idade' => '29'        
        ),
        2 => array('nome' => 'Maria Costa',
        'telefone' => '98888-8888',
        'idade' => '23'        
        ),
        1 => array('nome' => 'Carlos Ferreira',
        'telefone' => '99999-7777',
        'idade' => '57'        
        )
    );
    echo "<br>";
    echo $clientes[2]['nome'];
    echo "<br>";
    echo $clientes[2]['idade'];

    
?>