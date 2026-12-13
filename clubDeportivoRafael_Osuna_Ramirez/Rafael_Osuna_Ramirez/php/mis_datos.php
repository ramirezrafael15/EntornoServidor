<?php
require_once 'funciones/plantilla.php';
exigirSocio();

$socio = consultarUno('SELECT dni, nombre, edad, email, usuario, telefono, foto FROM socio WHERE id = ?', 'i', [$_SESSION['id']]);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $foto = $socio['foto'];

    if ($_FILES['foto']['name'] != '') {
        $foto = subirImagen($_FILES['foto'], 'socios');
    }

    if ($foto == '') {
        $error = 'No se ha podido subir la foto.';
    } elseif ($_POST['password'] != '') {
        ejecutar('UPDATE socio SET telefono = ?, foto = ?, password = ? WHERE id = ?', 'sssi',
            [$_POST['telefono'], $foto, password_hash($_POST['password'], PASSWORD_DEFAULT), $_SESSION['id']]);
        irA('mis_datos.php');
    } else {
        ejecutar('UPDATE socio SET telefono = ?, foto = ? WHERE id = ?', 'ssi',
            [$_POST['telefono'], $foto, $_SESSION['id']]);
        irA('mis_datos.php');
    }
}

cabecera('Mis datos personales');
?>
<h2>Mis datos personales</h2>
<?php if ($error != ''): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>
<table class="datos">
    <tr><th>Foto</th><td><img class="miniatura" src="../<?= e($socio['foto']) ?>" alt="Foto"></td></tr>
    <tr><th>DNI</th><td><?= e($socio['dni']) ?></td></tr>
    <tr><th>Nombre</th><td><?= e($socio['nombre']) ?></td></tr>
    <tr><th>Edad</th><td><?= $socio['edad'] ?></td></tr>
    <tr><th>Email</th><td><?= e($socio['email']) ?></td></tr>
    <tr><th>Usuario</th><td><?= e($socio['usuario']) ?></td></tr>
    <tr><th>Teléfono</th><td><?= e($socio['telefono']) ?></td></tr>
</table>

<h2>Modificar datos</h2>
<form class="formulario" method="post" enctype="multipart/form-data">
    <label>Teléfono <input type="tel" name="telefono" required value="<?= e($socio['telefono']) ?>"></label>
    <label>Nueva contraseña <input type="password" name="password" placeholder="Vacía para no cambiarla"></label>
    <label>Nueva foto <input type="file" name="foto"></label>
    <button type="submit">Guardar</button>
</form>
<?php
pie();
