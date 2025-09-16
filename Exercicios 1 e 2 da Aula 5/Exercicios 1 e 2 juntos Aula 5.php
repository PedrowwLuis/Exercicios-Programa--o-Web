<?php
$arquivo = "frases exercicio 1 e 2 Aula5.txt";

$frases = "Essa é a frase 1.\n";
$frases .= "Essa é a frase 2.\n";
$frases .= "Essa é a frase 3.\n";

file_put_contents($arquivo, $frases);
echo "Frases gravadas com sucesso!<br><br>";

if (file_exists($arquivo)) {
    $conteudo = file_get_contents($arquivo);
    
    echo "<strong>Conteúdo do arquivo:</strong><br>";
    echo nl2br($conteudo);
} else {
    echo "Erro: o arquivo não foi encontrado.";
}
?>
