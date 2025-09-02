<?php

$ValorCheio = $_POST['valor'];
$Dolares = [100, 50, 20, 10, 5, 2, 1];

echo "<p>Valor digitado $ $ValorCheio</p>";

foreach ($Dolares as $Valor) {
    $cedulas = floor($ValorCheio/$Valor);
    echo "<p> $cedulas nota de $ $Valor</p>";
    $ValorCheio = $ValorCheio%$Valor;
}

?>
