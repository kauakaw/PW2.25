<?php 
    class PrimeiraClasse{
        public $a = 1;
        public $b = 2;
        public $c = 3;

        public function referencia() {
            return $this->a; 
        }
    }

    $obj3 = new PrimeiraClasse();
    echo "O valor de referência é " .$obj3->referencia() . "<br>";
?>