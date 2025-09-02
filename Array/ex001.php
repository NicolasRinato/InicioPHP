<?php

$maior = -9999;
$menor = 9999;
$media = 0;
$acessos = [120, 135, 160, 200, 180, 90, 150];
foreach ($acessos as $indice => $value) {
    if ($value > $maior){
        $maior = $value;
    }
    if ($value < $menor){
        $menor  = $value;
    }
    if ($value > 150) {
        echo "<p>Dia " . $indice+1 . " teve $value acessos, foi maior que 150!</p>";
    }
    $media += $value;
}
echo "<p>O maior acesso na semana foi de <strong>$maior</strong> e o menor acesso foi de <strong>$menor</strong></p>";
$media /= count($acessos);
echo "<p>A média semanal dos acessos é de <strong>" . round($media, 2) . "</strong></p>";

?>