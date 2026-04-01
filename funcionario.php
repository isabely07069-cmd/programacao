<?php

class funcionario{
public $nome;
public $cargo;
public $salario;
public $dataadmissao;
}

$f1 = new funcionario();
$f1->nome = "joana";
$f1->cargo = "enfermeira";
$f1->salario = 4200;
$f1->dataadmissao = "05/06/2024";

$salarioanual1 = $f1->salario * 12;

echo "Primeiro funcionário: " . $f1->nome . "<br>";
echo "Cargo: " . $f1->cargo . "<br>";
echo "Data de admissão: " . $f1->dataadmissao . "<br>";
echo "Salário: " . $f1->salario . "<br>";
echo "Salário anual: " . $salarioanual1 . "<br><br>";

$f2 = new funcionario();
$f2->nome = "João";
$f2->cargo = "médico";
$f2->salario = 8000;
$f2->dataadmissao = "15/012/2021";

$salarioanual2 = $f2->salario * 12;

echo "Segundo funcionário: " . $f2->nome . "<br>";
echo "Cargo: " . $f2->cargo . "<br>";
echo "Data de admissão: " . $f2->dataadmissao . "<br>";
echo "Salário: " . $f2->salario . "<br>";
echo "Salário anual: " . $salarioanual2;

