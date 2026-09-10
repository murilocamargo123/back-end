<?php

$musicas = ["Trap", "Drill", "Boombap", "Rap", "Dretoid","Dancehall"];

foreach($musicas as $posicao_na_lista) {
    echo $posicao_na_lista . "<br>";
   
}
echo "Total de músicas: " . count($musicas);