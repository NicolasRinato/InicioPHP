<?php

echo "<table border='1'>";
for ($x = 1; $x <= 30; $x++){
    echo "<tr>";
    echo "<td>$x</td>";
    echo "<td>" . $x**2 . "</td>";
    echo "</tr>";
}
echo "</table>";
?>