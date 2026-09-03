<?php
$opcao = 3;
echo '<h1 style="color: red;">NETFLIX</h1><br>';
echo "1 - Assistir filmes <br>";
echo "2 - Assistir series <br>";
echo "3 - Ver Minha Lista <br>";
echo "4 - Sair <br><br>";
switch($opcao){
    case 1:
        echo"Abrindo filmes...";
        break;
    case 2:
        echo"Abrindo series...";        
        break;
    case 3: 
        echo"Abrindo sua lista...";
        break;
    default:
        echo"Opção inválida";
        break;
}