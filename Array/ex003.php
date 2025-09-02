<?php

$tarefas = [
    "Revisar contratos" => "pendente",
    "Enviar relatórios" => "concluída",
    "Atualizar planilhas" => "pendente",
    "Backup do sistema" => "concluída",
    "Responder e-mails" => "pendente"
];

$concluidas = 0;
echo "<h1> Tarefas Pendentes </h1>";
echo "<ol>";
foreach ($tarefas as $tarefa => $status) {
    if ($status == "pendente") {
        echo "<li>$tarefa</li>";
    } else {
        $concluidas += 1;
    }
}
echo "</ul>";
echo "<p><strong>Tarefas Concluidas:</strong> $concluidas</p>";

?>