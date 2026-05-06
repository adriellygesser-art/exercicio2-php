<?php

$produto = [
    [
        "nome" => "Geladeira",
        "preco" => 9.999,99,
        "Qtestoque" => 99
    ]
];
    
echo "Iterando com foreach em arrays multidimensionais associativos <br><br>";

foreach ($produto as $item) {
  
    $totalEstoque = $item["preco"] * $item["Qtestoque"];

    echo "Nome: " . $item["nome"] . "<br>";
    echo "Preço: R$ " . number_format($item["preco"], 2, ',', '.') . "<br>";
    echo "Qtestoque: " . $item["Qtestoque"] . "<br>";
    
    
    echo "<strong>Total do estoque: R$ " . number_format($totalEstoque, 2, ',', '.') . "</strong><br><br>";
}

?>