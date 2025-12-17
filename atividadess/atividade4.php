<?php
//Integer
$idade = 30;

//Float
$altura = 1.75;

//String
$nome = "João";

//Boolean
$aprovado = true;

//Array
$frutas = ["maçã" , "banana" , "laranja"];

//NUUL
$semValor = null;

echo "O dia de hoje é: " . date("d/m/y") . "<br>";
date_default_timezone_set("America/Sao_Paulo");
echo "A hora de agora(atual) é: " . date("H:i:s") . "<br>";

echo "O seu nome é: " . $nome . "<br>";
echo "A sua idade é: " . $idade . "<br>";
echo "A sua altura é: " . $altura . "<br>";
echo "Será que foi aprovado? " . $aprovado . "<br>";
print_r($frutas);
echo " <br> Sem valor: " . $semValor . "<br>";
echo  "A data de Hoje é:". date("d/m/y") . "<br>";
echo " O Horario é:" . date("H:i:s") . "<br>";


$amanha = new DateTime();
$amanha -> modify("+1 dav");
echo "Amanhã será: " . $amanha -> format("d/m/Y") . "<br>";

$timestamp = strtotime("last Friday");
echo "Última sexta-feira foi: " . date("d/m/Y" , $timestamp);







