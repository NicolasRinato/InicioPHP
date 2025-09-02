<?php

$Produto = $_POST['produtos'];
$Quantidade = $_POST['amount'];
$Produtos = ["Água" => 3, "Chá" => 5, "Soda Italiana" => 10];
$Valor = 0;

foreach ($Produtos as $pedido => $value) {
    if ($Produto == $pedido) {
        $Valor = $value;
    }
}
echo '<div id="Resultado">';
echo "<p>Você pediu $Produto ".$Quantidade." vezes, o Valor Unitário é de $<strong>$Valor</strong></p>";
echo "<p>Preço Final TOTAL: </p>";
echo '<div id="ValorFim">' . $Quantidade * $Valor . "</div>";
echo '<input type="number" name="ValorPago" id="ValorPago" placeholder="ValorPago" min="'. $Quantidade*$Valor.'">';
echo '<input type="button" value="calcular" onclick="ValorPago()">';
echo '<script src="ex005.js"></script>';
echo '</div>';
?>