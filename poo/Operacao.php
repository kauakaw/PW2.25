<?php
    class Operacao {
        private $v1;
        private $v2;
        private $op;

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

	public function getOp() {
		return $this->op;
	}

    public function setOp($value) {
		$this->op = $value;
	}

}