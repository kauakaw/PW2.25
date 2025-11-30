<?php 
    class Cheque {
        private $valor;

        public function setValor($valor) {
            $this->valor = $valor; 
        }
        public function getValor() {
            return $this->valor; 
        }
        public function calculaJuros(){
            return 0;
        }
    }

    class ChequeC extends Cheque{
        public function calculaJuros(){
            return $this->getValor() * 1.25;
        }
    }

    class ChequeE extends Cheque{
        public function calculaJuros(){
            return $this->getValor() * 1.10;
        }
    }
?>