<?php
    class investimento {
        private $valorInvest;
        private $meses;
        public function setValorInvest($valorInvest) {
            $this->valorInvest = $valorInvest;
        }
        public function getValorInvest() {
            return $this->valorInvest;
        }
        public function setMeses($meses) {
            $this->meses = $meses;
        }
        public function getMeses() {
            return $this->meses;
        }

        public function calcularValor() {
            return 0;
        }
    }