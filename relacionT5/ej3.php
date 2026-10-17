<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3</title>
    <style>
            .estilo1{
                background-color: lightblue;
                width: 200px;
                height: 50px;
            }
            .estilo2{
                background-color: red;
                width: 200px;
                font-weight: bold;
                height: 65px;
            }
            .estilo3{
                background-color: green;
                width: 200px;
                font-weight: bold;
                height: 100px;
            }
        </style>
</head>
<body>
    <?php
        $estilo1 = "estilo1";
        $estilo2 = "estilo2";
        $estilo3 = "estilo3";
        
        funcionEstilos($estilo1, $estilo2, $estilo3);

        function funcionEstilos($e1, $e2, $e3){
            echo "<table border = 1>";

            echo "<tr>";
            echo "<th class = '$e1'></th>";
            echo "</tr>";

            echo "<tr>";
            echo "<th class = '$e2'></th>";
            echo "</tr>";

            echo "<tr>";
            echo "<th class = '$e3'></th>";
            echo "</tr>";

            echo "</table>";
        }
    ?>
</body>
</html>