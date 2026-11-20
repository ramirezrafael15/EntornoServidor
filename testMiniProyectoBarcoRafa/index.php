<?php
require_once __DIR__ . "/preguntas.php";
require_once __DIR__ . "/funciones.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test PER</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>⚓ Test del PER ⚓</h1>

    <form method="post">
        <?php pintarTest($preguntas); ?>
        <input type="submit" name="enviar" value="Enviar">
    </form>

    <?php
    if (isset($_POST["enviar"])) {
        corregirTest($preguntas);
    }
    ?>
</body>
</html>