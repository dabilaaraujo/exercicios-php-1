<?php


class Conta {
    public int $saldo = 0;
    public string $titular;

    public function __construct($nome) {
        $this->titular = $nome;
    }

    public function depositar($valor) {
        if ($valor > 0) {
            $this->saldo += $valor;
            echo "Depositando $valor \n";
        }
    }

    public function sacar($valor) {
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
            echo "Sacando $valor \n";
        } 
        else {
            echo "Erro: Saldo insuficiente! \n";
        }
    }

    public function verSaldo() {
        echo "Saldo atual $this->saldo \n";
    }
}

$nome = readline("Digite o nome: ");
$valorDeDeposito = readline("Digite um valor para deposito: ");
$valorDeSaque = readline("Digite um valor de saque: ");

$conta = new Conta($nome);

$conta->depositar($valorDeDeposito);
$conta->verSaldo();
$conta->sacar($valorDeSaque);
$conta->verSaldo();

?>