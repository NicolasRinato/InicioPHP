<?php

$vendas = [
    "Caneca Geek" => 34,
    "Camiseta Dev" => 52,
    "Mousepad RGB" => 27,
    "Chaveiro USB" => 41
];
$maisVendido = 0;
$totalVendas = 0;

foreach ($vendas as $produto => $vendeu) {
    echo "<p><strong>$produto</strong> unidades de <strong>$vendeu</strong> foram vendidas!</p>";
    if ($vendeu > $maisVendido) {
        $maisVendido = $vendeu;
    }
    $totalVendas += $vendeu;
}

echo "<p><strong>Total de vendas:</strong> $totalVendas </p>";
foreach ($vendas as $produto => $vendeu) {
    if ($vendeu == $maisVendido) {
        echo "<p>O produto mais vendido foi <strong>$produto</strong> com <strong>$vendeu</strong> vendas!</p>";
    }
}

?>