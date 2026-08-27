<?php

$nota1 = 7;
$nota2= 8;
$nota3 = 9;
$soma= $nota1 + $nota2 + $nota3;
$media = $soma/3;

if($media >= 7){

    echo"Aluno aprovado!";


}
elseif($media >= 5 && $media < 7){
    echo"Tem direito a recuperação";
}
else{

echo"Aluno reprovado";
}