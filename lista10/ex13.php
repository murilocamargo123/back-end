<?php

// 1. Nossa lista de produtos (Array Associativo)
$produtos = [
    ["nome" => "Teclado Gamer", "preco" => 150.00, "em_promocao" => true],
    ["nome" => "Mouse Óptico",  "preco" => 45.00,  "em_promocao" => true],
    ["nome" => "Fone de Ouvido", "preco" => 89.90,  "em_promocao" => true],
    ["nome" => "Monitor 24'",    "preco" => 850.00, "em_promocao" => false],
    ["nome" => "Mousepad",       "preco" => 25.00,  "em_promocao" => false],
];

// 2. Usando array_filter com uma função anônima para filtrar os dados
$achados_imperdiveis = array_filter($produtos, function($produto) {
    // A condição: deve estar em promoção E custar menos de 100
    return $produto['em_promocao'] === true && $produto['preco'] < 100.00;
});

// 3. Exibindo os produtos filtrados na tela
echo "--- PROMOÇÕES IMPERDÍVEIS DE HOJE ---\n";

foreach ($achados_imperdiveis as $item) {
    echo "• " . $item['nome'] . " por apenas R$ " . number_format($item['preco'], 2, ',', '.') . "\n";
}

?>