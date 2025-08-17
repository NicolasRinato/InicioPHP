<?php

$pulgas = 2;
$dia = 0;
$remedio = 1;
while (true) {
    $dia += 1;
    $pulgas += ($pulgas/2)*6;
    if ($dia % 3 == 0) {
        $pulgas -= 2;
    }
    $pulgas -= $remedio;
    $remedio *= 4;
    if ($pulgas <= 0) {
        break;
    }
}
echo "O PHP ficará livre das pulgas em $dia dias";

?>