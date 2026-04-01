<?php

class Conta {
    public $numeroConta;
    public $titular;
    public $saldo;
    public $taxaJuros;

    
    public function depositar($valor) {
        $this->saldo += $valor;
        echo "Depósito de R$ $valor realizado.<br>";
    }

    
    public function sacar($valor) {
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
            echo "Saque de R$ $valor realizado.<br>";
        } else {
            echo "Saldo insuficiente.<br>";
        }
    }

    
    public function exibirInformacoes() {
        echo "Número da conta: $this->numeroConta <br>";
        echo "Titular: $this->titular <br>";
        echo "Saldo: R$ $this->saldo <br>";
        echo "Taxa de juros: $this->taxaJuros% <br><br>";
    }
}



$conta1 = new Conta();

$conta1->numeroConta = "001";
$conta1->titular = "joao";
$conta1->saldo = 1000;
$conta1->taxaJuros = 5;

$conta1->depositar(200);
$conta1->sacar(300);
$conta1->exibirInformacoes();



$conta2 = new Conta();

$conta2->numeroConta = "002";
$conta2->titular = "pedro";
$conta2->saldo = 800;
$conta2->taxaJuros = 2;

$conta2->depositar(100);
$conta2->sacar(200); 
$conta2->exibirInformacoes();

