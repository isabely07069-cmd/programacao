<?php

class livro{
public $titulo;
public $autor;
public $numerodepaginas;
public $anodepublicacao;
}

$OAlienista = new livro ();
$OAlienista->titulo = "O alienista";
$OAlienista->autor = "Machado de Assis";
$OAlienista->numerodepaginas = "110";
$OAlienista->anodepublicacao = "1882";

echo "O título do primeiro livro é: " . $OAlienista->titulo . "<br>";
echo "O autor do primeiro livro é: " . $OAlienista->autor . "<br>";
echo "O número de páginas do primeiro livro é: " . $OAlienista->numerodepaginas . "<br>";
echo "O ano de publicação do primeiro livro é: " . $OAlienista->anodepublicacao . "<br><br>";

$ametamorfose = new livro ();
$ametamorfose->titulo = "A metamorfose";
$ametamorfose->autor = "Franz Kafka";
$ametamorfose->numerodepaginas = "110";
$ametamorfose->anodepublicacao = "1915";

echo "O título do segundo livro é: " . $ametamorfose->titulo . "<br>";
echo "O autor do segundo livro é: " . $ametamorfose->autor . "<br>";
echo "O número de páginas do segundo livro é: " . $ametamorfose->numerodepaginas . "<br>";
echo "O ano de publicação do segundo livro é: " . $ametamorfose->anodepublicacao . "<br>";

