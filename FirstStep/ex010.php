<?php

$aguaMagica = 10;
$poCristal = 4;
$essenciaFogo = 15;
$sementeTerra = 20;
$criada = 0;

if ($aguaMagica > ($poCristal*2) ){
    if ($essenciaFogo > ($aguaMagica+$poCristal) && $essenciaFogo < 20){
        if ($sementeTerra > 5 and $sementeTerra < $essenciaFogo){
            $criada = 1;
            echo "<p>Poção criada com sucesso!</p>";
        }

    }
}
if ($criada == 0){
    echo "Poção não foi criada! Leia novamente a receita.";
}

?>