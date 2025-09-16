<?php

$arquivo = "frases exercicio 1 e 2 Aula5.txt";

$frases = "Frase 1.\n";
$frases .= "Frase 2.\n";
$frases .= "Frase 3.\n";

file_put_contents($arquivo, $frases);

echo "Arquivo criado e frases gravadas com sucesso!";
?>
