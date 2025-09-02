<?php
echo "<h1>Atividade 4</h1>";
$chamados = [
    101 => "aberto",
    102 => "concluído",
    103 => "em andamento",
    104 => "aberto"
];
$aberto = 0;
$andamento = 0;
$concluido = 0;
echo "<h2>Quantidade de Chamados</h1>";
foreach ($chamados as $id => $status) {
    switch ($status) {
        case ("aberto"):
            $aberto += 1;
            break;
        case ("concluído"):
            $concluido += 1;
            break;
        case ("em andamento"):
            $andamento += 1;
            break;
    }
}
echo "<p><strong>Chamados Abertos:</strong> $aberto</p>";
echo "<p><strong>Chamados Em Andamento:</strong> $andamento</p>";
echo "<p><strong>Chamados Concluídos:</strong> $concluido</p>";

echo "<h2>Porcentagem dos Chamados</h2>";
$total = $aberto + $andamento + $concluido;
$pConcluido = ($concluido/$total) * 100;
$pAndamento = ($andamento/$total) * 100;
$pAberto = ($aberto/$total) * 100;

echo "<p>Porcentagem de chamado em aberto é de <strong>$pAberto%</strong></p>";
echo "<p>Porcentagem de chamado em Em andamento é de <strong>$pAndamento%</strong></p>";
echo "<p>Porcentagem de chamado concluido é de <strong>$pConcluido%</strong></p>";

echo "<h2>Lista ID de chamados Abertos</h1>";
foreach ($chamados as $id => $status) {
    if ($status == "aberto") {
        echo "<p><strong>ID:</strong> $id </p>";
    }
}

?>