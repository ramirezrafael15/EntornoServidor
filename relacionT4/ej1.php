<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
    <style>
        table { border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 6px 12px; text-align: left; }
        th { background-color: #9bbb59; color: white; }
        tr:nth-child(odd) td { background-color: #e6eed5; }
        tr:nth-child(even) td { background-color: white; }
        td:first-child { font-weight: bold; }
    </style>
</head>
<body>
    <?php
        $array = ["Granada" => 150000, "Madrid" => 3000000, "Barcelona" => 2879200, "Málaga" => 240000, "Sevilla" => 500000, "Valencia" => 1584600, "Tarragona" => 485210];

        echo "<h3>Desordenado</h3>";
        echo "<table border='1'>";
            echo "<tr><th>Ciudad</th><th>Población</th></tr>";
                foreach($array as $ciudad => $poblacion){
                    echo "<tr>";
                    echo "<td>" . $ciudad . "</td>";
                    echo "<td>" . $poblacion . "</td>";
                    echo "</tr>";
                }
        echo "</table>";

        echo "<h3>Ordenado por ciudad</h3>";
        ksort($array);
        echo "<table border='1'>";
        echo "<tr><th>Ciudad</th><th>Población</th></tr>";
        foreach($array as $ciudad => $poblacion){
            echo "<tr>";
            echo "<td>" . $ciudad . "</td>";
            echo "<td>" . $poblacion . "</td>";
            echo "</tr>";
        }
        echo "</table>";

        echo "<h3>Ordenado por población</h3>";
        asort($array);
        echo "<table border='1'>";
        echo "<tr><th>Ciudad</th><th>Población</th></tr>";
        foreach($array as $ciudad => $poblacion){
            echo "<tr>";
            echo "<td>" . $ciudad . "</td>";
            echo "<td>" . $poblacion . "</td>";
            echo "</tr>";
        }
        echo "</table> <br>";

        echo "Ciudad con menos población: " . array_key_first($array) . "<br>";
        echo "Ciudad con más población: " . array_key_last($array);
    ?>
</body>
</html>