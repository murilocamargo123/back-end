<?php

$nome = "Tabelis";
$senha = "lapide";
$confirmar_senha = "lapide";
$data_nasc = "2000-01-01";

if($senha != $confirmar_senha){
    echo "As senhas não conferem! <br>";
}
else{
    echo "Senha confirmada! <br>";
}

if($data_nasc > "2005-01-01"){
    echo "Menor de idade... Volte quando for maior de idade! <br>";
}
else{
    echo "Acesso Liberado!!! <br>";
}

if($nome == "Tabelis" && $senha == "lapide"){
    echo "Login realizado com sucesso! <br>";
}
else{
    echo "Login ou senha incorretos! <br>";
}
