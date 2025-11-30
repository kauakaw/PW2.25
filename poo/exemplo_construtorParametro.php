<?php
    class Ex_Construtor {
        public $nome = "Kauã";
        public $v1;
        public $v2;

        function __construct($v1,$v2) {
            $this->v1=$v1;
            $this->v2=$v2;
            echo "Novo valor de v1= " . $this->v1 . "\n Novo valor de v2= " . $this->v2;
        }
    }

    $p1 = new Ex_Construtor(5,3);
?>