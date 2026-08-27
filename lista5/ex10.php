<?php
$altura = 1.78;
$peso = 54;
$imc = $peso / ($altura*$altura);


if($imc < 18.5){
    echo"Abaixo do peso";
}
elseif($imc < 25 && $imc > 18.5){
    echo"Peso Normal";
}
elseif($imc < 30 && $imc > 25){
    echo"excesso de peso";
}
elseif($imc > 30){
    echo"Obesidade";
}
elseif($imc > 35    ){
    echo"Obesidade extrema";
}