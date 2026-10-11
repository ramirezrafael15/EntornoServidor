<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    table { border-collapse: collapse; margin-bottom: 20px; }
    th, td { border: 1px solid #ccc; padding: 6px 12px; text-align: left; }
    th { background-color: #8064a2; color: white; }
    </style>
</head>
<body>
    <?php
        $array = ["Antonio" => [5, 8.3, 9, 7], "Ana" => [8, 7, 4.5, 9], "Laura" => [9, 5.4, 0, 6], "Juan" => [1, 7.3, 8, 9], "Valentina" => [6, 8.9, 4.2, 5]];
        echo "<table border='1'>";
        echo "<tr><th>Alumno </th><th>Matemáticas </th><th>Lengua </th><th>Ciencias Naturales </th><th>Geografía </th><th>Media </th></tr>";
        
        foreach ($array as $nombre => $nota) {
            echo "<tr>";
            echo "<td>" . $nombre . "</td>";
            echo "<td>" . $nota[0] . "</td>";
            echo "<td>" . $nota[1] . "</td>";
            echo "<td>" . $nota[2] . "</td>";
            echo "<td>" . $nota[3] . "</td>";

            $media = array_sum($nota) / count($nota);
            echo "<td>" . round($media, 3) . "</td>";
            echo "</tr>";
        }
        echo "</table>";

        $buscar = "Juan";
        $notasAlumno = $array[$buscar];
        echo "<br>";
        echo "<table border='1'>";
        echo "<tr><th>Alumno </th><th>Matemáticas </th><th>Lengua </th><th>Ciencias Naturales </th><th>Geografía </th><th>Media </th></tr>";
        echo "<tr>";
        echo "<td>" . $buscar . "</td>";
        echo "<td>" . $notasAlumno[0] . "</td>";
        echo "<td>" . $notasAlumno[1] . "</td>";
        echo "<td>" . $notasAlumno[2] . "</td>";
        echo "<td>" . $notasAlumno[3] . "</td>";
        $media = array_sum($notasAlumno) / count($notasAlumno);
        echo "<td>" . round($media, 3) . "</td>";
        echo "</tr>";
        echo "</table>";
    ?>
</body>
</html>
