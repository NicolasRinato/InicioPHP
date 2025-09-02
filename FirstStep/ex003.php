<?php

$tecnicoA = "Notebook";
$tecnicoB = "Martelo";

echo "<p>O primerio técnico recebeu um $tecnicoA como ferramenta, porém a sua ferramenta era um $tecnicoB</p>";
echo "<p>O segundo técnico recebeu um $tecnicoB como ferramenta, porém a sua ferramenta era um $tecnicoA</p>";

$temp = $tecnicoA;
$tecnicoA = $tecnicoB;
$tecnicoB = $temp; 

?>