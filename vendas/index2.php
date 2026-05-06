<?php
$venda = [
    [
        "cliente" => "Adrielly",
        "vip" => true, 
        "produto" => "Celular",
        "estoque" => 50,
        "valor_unitario" => 5000.00,
        "qtd_vendida" => 4
    ]
];

foreach ($venda as $item) {
    echo "<h2>Resumo da Venda</h2>";

    if ($item["qtd_vendida"] > $item["estoque"]) {
        echo "Quantidade insuficiente.";
    } else {
        
      
        $valor_final_unitario = $item["valor_unitario"];
        
        if ($item["vip"]) {
          
            $valor_final_unitario = $item["valor_unitario"] - ($item["valor_unitario"] * 0.20);
        }

     
        $total_venda = $valor_final_unitario * $item["qtd_vendida"];

        
        echo "Cliente: " . $item["cliente"] . "<br>";
        echo "Produto: " . $item["produto"] . "<br>";
        echo "Estoque disponível: " . $item["estoque"] . "<br>";
        echo "Quantidade vendida: " . $item["qtd_vendida"] . "<br>";
        echo "Valor unitário aplicado: R$ " . number_format($valor_final_unitario, 2, ',', '.') . "<br>";

       
        echo "<h3>Total da Venda: R$ " . number_format($total_venda, 2, ',', '.') . "</h3>";
    }
}
?>