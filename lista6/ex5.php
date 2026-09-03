<?php
$opcao = 3;
echo "Bem Vindo ao AETHERIA <br>";
echo "1 - Jogar <br>";
echo "2 - Ver personagens <br>";
echo "3 - Ver ranking <br>";
echo "4 - Configurações <br>";
echo "5 - Sair <br><br>";
switch($opcao){
    case 1:
        echo"Entrando no jogo...";
        break;
    case 2:
        echo"Lila, Akira, Vaelion e Blaze>";
        break; 
    case 3:
        echo"Top 1- Murilo<br>Top 2- Bruno<br>Top 3- Tabelis<br>";
        break;
    case 4:
        echo"Entrando nas configurações...";
        break;
    case 5:
        echo"Obrigado por utilizar o Aetheria!";
        break;
    default:
        echo"Opção inválida";
        break;
}