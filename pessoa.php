<?php
class Pessoa {
    public $nome;
    public $idade;
    public $genero;

    public function calcularidadeDetalhada() {
        $anos = $this->idade;
        $meses = $anos * 12;
        $dias = $anos * 365;

        return "Anos: $anos, Meses: $meses, Dias: $dias";
    }

    public function exibir() {
        echo "Nome: $this->nome <br>";
        echo "Idade: $this->idade <br>";
        echo "Gênero: $this->genero <br>";
        echo $this->calcularidadeDetalhada() . "<br><br>";
    }
}


$p1 = new Pessoa();
$p1->nome = "maria";
$p1->idade = 20;
$p1->genero = "Feminino";
$p1->exibir();

$p2 = new Pessoa();
$p2->nome = "joao";
$p2->idade = 25;
$p2->genero = "Masculino";
$p2->exibir();