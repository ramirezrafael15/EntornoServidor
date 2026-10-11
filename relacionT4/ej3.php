<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3</title>
    <style>
        table { border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px 12px; text-align: left; }
        th { background-color: #f79646; color: white; }
    </style>
</head>
<body>
    <?php
    $mascotas = [
        0 => ["nombre" => "Pepe",    "peso" => 4.5, "color" => "Marrón", "edad" => 12],
        1 => ["nombre" => "Sparky",  "peso" => 3,   "color" => "Blanco", "edad" => 2],
        2 => ["nombre" => "Tobby",   "peso" => 7.2, "color" => "Beige",  "edad" => 8],
        3 => ["nombre" => "Bigotes", "peso" => 4,   "color" => "Negro",  "edad" => 9],
        4 => ["nombre" => "Ricky",   "peso" => 0.1, "color" => "Verde",  "edad" => 2]
    ];

    echo "<table border=1>";
    echo "<tr><th> FILA </th><th> NOMBRE </th><th> PESO </th><th> COLOR </th><th> EDAD </th></tr>";
    
    foreach ($mascotas as $fila => $mascota) {
        echo "<tr>";
        echo "<td>" . $fila . "</td>";
        echo "<td>" . $mascota["nombre"] . "</td>";
        echo "<td>" . $mascota["peso"] . "</td>";
        echo "<td>" . $mascota["color"] . "</td>";
        echo "<td>" . $mascota["edad"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<br>";

    echo "<table border=1>";
    echo "<tr><th> PESO MASCOTA 3 </th></tr>";
    echo "<tr>";
    echo "<td>" . $mascotas[3]["peso"] . "</td>"; 
    echo "</tr>";
    echo "</table>";

    echo "<br>";

    echo "<table border=1>";
    echo "<tr><th> COLOR SPARKY </th></tr>";
    foreach ($mascotas as $fila => $mascota) {
        if ($mascota["nombre"] == "Sparky") {
            echo "<tr>";
            echo "<td>" . $mascota["color"] . "</td>";
            echo "</tr>";
        }
    }
    echo "</table>";

    echo "<br>";

    echo "<table border = 1>";
    echo "<tr><th> FILA </th><th> NOMBRE </th><th> PESO </th><th> COLOR </th><th> EDAD </th></tr>";
    $mayorEdad = 0;
    $posMayor = 0;
    foreach ($mascotas as $fila => $mascota) {
        if ($mascota["edad"] > $mayorEdad) {
            $mayorEdad = $mascota["edad"];
            $posMayor = $fila;
        }
    }
    echo "<tr>";
    echo "<td>" . $posMayor . "</td>";
    echo "<td>" . $mascotas[$posMayor]["nombre"] . "</td>";
    echo "<td>" . $mascotas[$posMayor]["peso"] . "</td>";
    echo "<td>" . $mascotas[$posMayor]["color"] . "</td>";
    echo "<td>" . $mascotas[$posMayor]["edad"] . "</td>";
    echo "</tr>";
    echo "</table>";

    echo "<br>";

    echo "<table border = 1>";
    echo "<tr><th> FILA </th><th> NOMBRE </th><th> PESO </th><th> COLOR </th><th> EDAD </th></tr>";
    $menorPeso = $mascotas[0]["peso"];
    $posMenor = 0;
    foreach ($mascotas as $fila => $mascota) {
        if ($mascota["peso"] < $menorPeso) {
            $menorPeso = $mascota["peso"];
            $posMenor = $fila;
        }
    }
    echo "<tr>";
    echo "<td>" . $posMenor . "</td>";
    echo "<td>" . $mascotas[$posMenor]["nombre"] . "</td>";
    echo "<td>" . $mascotas[$posMenor]["peso"] . "</td>";
    echo "<td>" . $mascotas[$posMenor]["color"] . "</td>";
    echo "<td>" . $mascotas[$posMenor]["edad"] . "</td>";
    echo "</tr>";
    echo "</table>";
?>
</body>
</html>