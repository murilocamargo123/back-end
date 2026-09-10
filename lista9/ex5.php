<?php

$soma = 0;
$telefones = ["(11) 99999-9999", "(21) 88888-8888", "(31) 77777-7777", "(41) 66666-6666", "(51) 55555-5555"];
foreach($telefones as $indice) {
    echo $indice . "<br>";
    $soma ++;
}
echo "Total de telefones: $soma";