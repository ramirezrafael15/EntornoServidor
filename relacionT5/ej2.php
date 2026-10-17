<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio2</title>
</head>
<body>
    <?php
$color1 = "#FF6B35";
$color2 = "#FFC145";
$color3 = "#2D1B14";


funcionColores ($color1, $color2, $color3);


function funcionColores($c1, $c2, $c3){
    echo "<table border = 1>";


    echo "<tr>";
    echo "<th style = 'background-color: $c1; width: 200px; height: 50px;'></th>";
    echo "</tr>";


    echo "<tr>";
    echo "<th style = 'background-color: $c2; width: 200px; height: 50px;'></th>";
    echo "</tr>";


    echo "<tr>";
    echo "<th style = 'background-color: $c3; width: 200px; height: 50px;'></th>";
    echo "</tr>";


    echo "</table>";
}


?>
</body>
</html>

