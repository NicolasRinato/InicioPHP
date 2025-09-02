<?php

$Peso = $_GET['peso'];
$QntAgua = round($Peso * 0.035, 1);
echo "Uma pessoa com $Peso KG deve beber $QntAgua Litros de Água por dia!";

?>