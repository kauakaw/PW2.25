<?php
    $produtos = [
        ["nome" => "Produto A", "preço" => 10.00, "quantidade" => 100],
        ["nome" => "Produto B", "preço" => 20.00, "quantidade" => 50],
        ["nome" => "Produto C", "preço" => 30.00, "quantidade" => 30],
        ["nome" => "Produto D", "preço" => 70.00, "quantidade" => 35],
        ["nome" => "Produto E", "preço" => 90.00, "quantidade" => 10],
    ];

    echo "<br>Preço:";
    echo $produtos[2]['preço'];
    echo "<br>";
    for ($x = 0; $x < 5; $x++) {
        echo "<br>" .$produtos[$x]['nome'];
    }
?>