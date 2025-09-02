<?php
echo "<h1>Tabuada de 1 a 10</h1>";
for ($i = 1; $i <= 10; $i++) {
    echo "<h2>Tabuada do $i</h2>";
    for ($c = 1; $c <=10; $c++){
        echo "<p>$i x $c = " . $i*$c . "</p>";
    }
    echo "<br>";
}   

?>