<?php
    class Cheque {
        private $valor;
        public function setValor($valor) {
            $this->valor = $valor;
        }
        public function getValor() {
            return $this->valor;
        }
        public function calcularJuros() {
            return 0;
        }
    }