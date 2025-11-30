<?php
class Produto {
    public $id;
    public $nome;
    public $descricao;
    public $preco_unitario;
    public $tipo;
    public $imagem;
    
    // cria o construtor da classe com valor predefinido como null para os atributos se não forem fornecidos
    public function __construct($id = null, $nome = null, $descricao = null, $preco_unitario = null, $tipo = null, $imagem = null) {
        $this->id = $id;
        $this->nome = $nome;
        $this->descricao = $descricao;
        $this->preco_unitario = $preco_unitario;
        $this->tipo = $tipo;
    }
}
?>