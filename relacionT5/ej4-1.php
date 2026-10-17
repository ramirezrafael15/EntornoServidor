<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
</head>
<body>
    <?php
    $arrayBoletin = [
        "nombre" => "Rafael",
        "apellidos" => "Osuna Ramírez",
        "nota1" => 7,
        "nota2" => 7,
        "nota3" => 8,
    ];

    function mostrar($arrayBoletin){
        $html = "<table border = 1>";
            $html .="<tr>";
            $html .="<th> Nombre </th><td>" . $arrayBoletin["nombre"] . "</td>";
            $html .="</tr>";

            $html .="<tr>";
            $html .="<th> Apellidos </th><td>" . $arrayBoletin["apellidos"] . "</td>";
            $html .="</tr>";

            $html .="<tr>";
            $html .="<th> Nota 1 </th><td>" . $arrayBoletin["nota1"] . "</td>";
            $html .="</tr>";

            $html .="<tr>";
            $html .="<th> Nota 2 </th><td>" . $arrayBoletin["nota2"] . "</td>";
            $html .="</tr>";

            $html .="<tr>";
            $html .="<th> Nota 3 </th><td>" . $arrayBoletin["nota3"] . "</td>";
            $html .="</tr>";

            $media = ($arrayBoletin["nota1"]  + $arrayBoletin["nota2"] + $arrayBoletin["nota3"]) / 3;
            
            $html .="<tr>";
            $html .="<th> Media </th><td>" . round($media, 2) . "</td>";
            $html .="</tr>";

        $html .= "</table>";
        return $html;
    }

    echo mostrar($arrayBoletin);
    ?>
</body>
</html>