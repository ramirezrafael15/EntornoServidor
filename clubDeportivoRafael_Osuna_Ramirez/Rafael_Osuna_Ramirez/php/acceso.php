<?php
require_once 'funciones/plantilla.php';

if (identificado()) {
    irA('../index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = $_POST['password'] ?? '';

    $socio = consultarUno('SELECT id, nombre, password FROM socio WHERE usuario = ?', 's', [$usuario]);

    if ($socio && password_verify($clave, $socio['password'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = (int) $socio['id'];
        $_SESSION['nombre'] = $socio['nombre'];
        $_SESSION['rol'] = (int) $socio['id'] === 0 ? 'admin' : 'socio';
        irA('../index.php');
    }
    $error = 'Usuario o contraseña incorrectos.';
}

cabecera('Acceder');
?>
<h2>Acceder</h2>
<?php if ($error != ''): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>
<form class="formulario" method="post">
    <label>Usuario <input type="text" name="usuario" required value="<?= e($_POST['usuario'] ?? '') ?>"></label>
    <label>Contraseña <input type="password" name="password" required></label>
    <button type="submit">Acceder</button>
</form>
<?php
pie();
