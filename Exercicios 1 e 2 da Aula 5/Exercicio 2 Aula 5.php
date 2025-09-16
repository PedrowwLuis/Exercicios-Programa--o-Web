<?php

$arquivo = "frases exercicio 2 Aula5.txt";

if (file_exists($arquivo)) {
    $conteudo = file_get_contents($arquivo);
    echo "<strong>Conteúdo do arquivo:</strong><br>";
    echo nl2br($conteudo); // nl2br() transforma \n em <br> se estiver rodando no navegador
} else {
    echo "O arquivo não existe.";
}
?>
