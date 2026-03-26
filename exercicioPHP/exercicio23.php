<?php

class Produto {
    public string $nome;
    public int $preco; 

    public function __construct( string $nome, int $preco) {
        $this->nome = $nome;
        $this->preco = $preco; 
    }

    //public function __construct(public string $nome, public int $preco) {}
}

$mouse = new Produto("Mouse", 50);
$teclado = new Produto("Teclado", 150);
$monitor = new Produto("Monitor", 800);

$carrinho = [$mouse, $teclado, $monitor];
$total = 0;

echo "\n--- CUPOM FISCAL ---\n";

foreach ($carrinho as $produto) {
    echo $produto->nome . ": R$ " . $produto->preco . "\n";
    $total += $produto->preco;
}

echo "------------------\n";
echo "Total a Pagar: R$ " . $total . "\n\n";

?>