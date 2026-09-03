<?php

function caucularMedia($nota1, $nota2, $nota3)
{
    $media = ($nota1 + $nota2 + $nota3) / 3;
    return "A média do aluno é: $media";
}

echo caucularMedia(3, 4, 5);