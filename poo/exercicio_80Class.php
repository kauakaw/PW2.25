<?php

include_once('exercicio_80.php');

class oitenta {
    private $nome;
    private $precoCusto;
    private $precoVenda;
    private $margemLucro;

	public function getNome() {
		return $this->nome;
	}

	public function setNome($value) {
		$this->nome = $value;
	}

	public function getPrecoCusto() {
        if($this->precoCusto < $this->precoVenda){
            return $this->precoCusto;
        }else{
            echo "O Preço de Compra tem q ser inferior ao preço de Venda";
        }
	}

	public function setPrecoCusto($value) {
		$this->precoCusto = $value;
	}

    public function getPrecoVenda() {
        return $this->precoVenda;
	}

	public function setPrecoVenda($value) {
		$this->precoVenda = $value;
	}

	public function getMargemLucro() {
		return $this->margemLucro;
	}

    public function setMargemLucro() {
		$this->margemLucro;
	}

    public function calcularMargemLucro() {
		return $this->precoVenda - $this->precoCusto;
    }

	public function getMargemLucroPorcentagem() {
		$lucro = $this->calcularMargemLucro();
        return ($lucro / $this->precoCusto) * 100;
	}
}

?>