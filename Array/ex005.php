<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 5</title>
    <style>
        body {
            background: orange;
            font: normal 13pt Arial;
        }
        header {
            display: flex;
            justify-content: center;
            width: 100%;

        }
        main {
            margin: auto;
            padding: 10px;
            width: 50%;
            font: normal 12pt Arial;
        }

        p#numalunos {
            padding: 5px;
        }
        p#alunos {
            background: green;
            padding: 5px;
            border-radius: 5px;
            color: #fff;

        }
        #Curso {
            display: flex;
        }

        .block {
            display: flex;
            padding: 10px;
            gap: 15px;
            width: 100%;
            flex-wrap: wrap;
            justify-content: center;
        }
        .square {
            background: #fff;
            height: 150px;
            justify-content: center;
            width: 300px;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 3px 3px 5px gray;
        }
        p, h2 {
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <?php
    $total = 0;
    $maisAlunos = 0;
    $materiaMaior = "";
    $cursos = ["PHP" => 25, "Python" => 30, "Redes" => 20, "Portugues" => 50, "Espanhol" => 100];
    foreach ($cursos as $materia => $alunos) {
        if ($alunos > $maisAlunos) {
            $maisAlunos = $alunos;
            $materiaMaior = $materia;
        }
        $total += $alunos;
    }
    ?>
    <header>
        <h1>Dashboard de Cursos</h1>
    </header>
    <main>
        <div class="block">
            <section class="square">
                <h2>Total de alunos</h2>
                <p><?php echo "<strong>$total</strong> alunos matriculados";?></p>
            </section>
            <section class="square">
                <h2>Cursos com mais alunos</h2>
                <div id="Curso">
                    <p id="numalunos"><?php echo "$materiaMaior";?></p>
                    <p id="alunos"><?php echo "$maisAlunos alunos";?></p>
                </div>
            </section>
            <?php 
                foreach ($cursos as $materia => $alunos) {
                    echo '<section class="square">';
                    echo "<h2>$materia</h2>";
                    $progresso = round(($alunos/$total)*100, 0);
                    echo "<p>$alunos alunos (" . $progresso ."%)</p>";
                    echo '<progress id="file" value="' . $progresso . '" max="100"></progress>';
                    echo "</section>";
                }
            ?>
        </div>
    </main>
</body>
</html>
