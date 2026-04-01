<?php

class Carro {
    public $marca;
    public $modelo;
    public $ano;
    public $cor;
    public $velocidademaxima;
    public $velocidadeatual = 0;

    
    public function acelerar($valor) {
        $this->velocidadeatual += $valor;

        if ($this->velocidadeatual > $this->velocidademaxima) {
            $this->velocidadeatual = $this->velocidademaxima;
        }

        echo "Acelerou para $this->velocidadeatual km/h <br>";
    }

    public function frear($valor) {
        $this->velocidadeatual -= $valor;

        if ($this->velocidadeatual < 0) {
            $this->velocidadeatual = 0;
        }

        echo "Reduziu para $this->velocidadeatual km/h <br>";
    }

    public function exibirInformacoes() {
        echo "Marca: $this->marca <br>";
        echo "Modelo: $this->modelo <br>";
        echo "Ano: $this->ano <br>";
        echo "Cor: $this->cor <br>";
        echo "Velocidade Máxima: $this->velocidademaxima km/h <br>";
        echo "Velocidade Atual: $this->velocidadeatual km/h <br><br>";
    }
}



$carro1 = new Carro();

$carro1->marca = "Chevrolet";
$carro1->modelo = "Camaro";
$carro1->ano = "2009";
$carro1->cor = "amarelo";
$carro1->velocidademaxima = 290;

$carro1->acelerar(100);
$carro1->frear(50);
$carro1->exibirInformacoes();


$carro2 = new Carro();

$carro2->marca = " Chevrolet";
$carro2->modelo = "Impala";
$carro2->ano = "1967";
$carro2->cor = "Preto";
$carro2->velocidademaxima = 190;

$carro2->acelerar(100);
$carro2->frear(50);
$carro2->exibirInformacoes();

