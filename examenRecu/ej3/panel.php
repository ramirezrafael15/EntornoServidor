<?php
session_start();

if (!isset($usuario_id)) {
    header('Location: login.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Hola <?=htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8')?></p>;
</body>
</html>

<?php
require 'conexion.php';
?>