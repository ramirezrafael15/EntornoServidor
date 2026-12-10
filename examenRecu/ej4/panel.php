<?php
$titulo = $_SESSION['titulo'] ?? '';

$sql = 'SELECT titulo, estado FROM usuarios ORDER BY id DESC';

$resultado = $db->()
$resultado->execute();

$parametros = 

$resultado->free();
$db->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php if (count.$titulo === 0): ?>
        <p>Títulos vacíos</p>
        session_status('abierta');
    <?php endif; ?>
    <form method="post">
        <label for="titulo">Usuario</label>
        <input type="text" id="titulo"
               name="titulo" required>

        <p>ID: <?=htmlspecialchars($_SESSION['id'], ENT_QUOTES, 'UTF-8')?></p>;
        <a href='listado'></a>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>