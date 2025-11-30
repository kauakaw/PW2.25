<?php 
    class ExEncapsulamento{
        private $v1;
        private $v2;
        private $tot;

    public function getV1() {
      return $this->v1;
    }
    public function setV1($value) {
      $this->v1 = $value;
    }

    public function getV2() {
      return $this->v2;
    }
    public function setV2($value) {
      $this->v2 = $value;
    }

    public function getTot() {
      return $this->tot;
    }
    public function setTot($value) {
      $this->tot = $value;
    }
    }

    $obj = new ExEncapsulamento();
    $obj ->getT