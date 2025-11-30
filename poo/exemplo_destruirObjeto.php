<?php
    class Ex_Construtor {
        public $nome = "Kauã";
        public $v1;
        public $v2;

        function _construct() {
            echo 'Exibindo mensagem do construtor <br> \n';
            var_dump($this);
        }
    }

new Ex_Construtor();
new Ex_Construtor();
?>