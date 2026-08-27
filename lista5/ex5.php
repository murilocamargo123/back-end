<?php

$nome = "Jhon Wick";
$acesso = 3;

if($acesso == 1){
    echo"Bem vindo $nome. Você tem Acesso básico ao sistema";
}
elseif($acesso == 2){
    echo"Bem vindo $nome.Você tem Acesso intermediario";
}
else{
    echo"Erro. Numero de acesso invalido";
}