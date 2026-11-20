<?php
    function pintarPregunta($numero, $pregunta) {
        echo "<div class='pregunta'>";
        echo "<h3>" . ($numero + 1) . ". " . htmlspecialchars($pregunta["enunciado"]) . "</h3>";

        foreach ($pregunta["respuestas"] as $clave => $texto) {
            echo "<label>";
            echo "<input type='radio' name='p" . $numero . "' value='" . $clave . "' required> ";
            echo htmlspecialchars($texto);
            echo "</label><br>";
        }

        echo "</div>";
    }

    function pintarTest($preguntas) {
        foreach ($preguntas as $numero => $pregunta) {
            pintarPregunta($numero, $pregunta);
        }
    }

    function corregirTest($preguntas) {
        $aciertos = 0;
        $fallos = "";

        foreach ($preguntas as $numero => $pregunta) {
            $marcada = $_POST["p" . $numero] ?? -1;

            if ($marcada == $pregunta["correcta"]) {
                $aciertos++;
            } else {
                $fallos .= "<p><b>" . ($numero + 1) . ". " . htmlspecialchars($pregunta["enunciado"]) . "</b><br>";
                $fallos .= "Respuesta correcta: " . htmlspecialchars($pregunta["respuestas"][$pregunta["correcta"]]) . "</p>";
            }
        }

        $nota = round($aciertos / count($preguntas) * 10, 1);

        echo "<h2>Has acertado " . $aciertos . " de " . count($preguntas) . "</h2>";
        echo "<h2>Tu nota: " . $nota . "</h2>";

        if ($fallos != "") {
            echo "<h3>Preguntas falladas:</h3>";
            echo $fallos;
        }
    }
?>