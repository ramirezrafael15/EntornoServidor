<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: panel.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php if (isset($_GET['error'])): ?>
        <p>Usuario o clave incorrectos.</p>
    <?php endif; ?>

    <form method="post"
          action="procesar_login.php">
        <label for="login">Usuario</label>
        <input type="text" id="login"
               name="login" required>

        <label for="clave">Clave</label>
        <input type="password" id="clave"
               name="clave" required>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>