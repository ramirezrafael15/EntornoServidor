<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
</head>
<body>
    <?php
        $boletin = [
            "Matemáticas" => "Sobresaliente",
            "Lengua" => "Notable",
            "Historia" => "Notable",
            "Dibujo" => "Insuficiente",
        ];

        function mostrarBoletin ($nombre, $calificacion){
            echo "<table border=1>";
            echo "<tr>";
            echo "<th> Alumno </th><th>" . $nombre . "</th>";
            echo "</tr>";
            foreach ($calificacion as $asignatura => $nota) {
                echo "<tr>";
                echo "<td>$asignatura</td>";
                echo "<td>$nota</td>";
                echo "</tr>";
            }
                echo "</table>";
        }
        mostrarBoletin("Juan Ramírez", $boletin);
    ?>
</body>
</html>