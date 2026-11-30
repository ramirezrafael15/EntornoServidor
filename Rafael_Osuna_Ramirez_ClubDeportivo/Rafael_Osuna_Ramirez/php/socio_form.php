<?php
// Formulario para insertar y modificar socios
require_once 'funciones/plantilla.php';

// 0 = socio nuevo
$id = (int) ($_GET['id'] ?? 0);
$socio = ['nombre' => '', 'edad' => '', 'usuario' => '', 'password' => '', 'telefono' => '', 'foto' => ''];

// Si estoy modificando, cargo los datos actuales del socio
if ($id > 0) {
    $socio = consultarUno('SELECT nombre, edad, usuario, password, telefono, foto FROM socio WHERE id = ?', 'i', [$id]);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $foto = $socio['foto'];

    // Solo se sube la foto si se ha elegido una
    if ($_FILES['foto']['name'] != '') {
        $foto = subirImagen($_FILES['foto'], 'socios');
    }

    // Si no hay errores con la foto, guardo el socio
    if ($foto == '') {
        $error = 'No se ha podido subir la foto.';
    } else {
        $datos = [$_POST['nombre'], $_POST['edad'], $_POST['usuario'], $_POST['password'], $_POST['telefono'], $foto];

        // Sin id inserto un socio nuevo y con id lo modifico
        if ($id == 0) {
            ejecutar('INSERT INTO socio (nombre, edad, usuario, password, telefono, foto) VALUES (?, ?, ?, ?, ?, ?)', 'sissss', $datos);
        } else {
            $datos[] = $id;
            ejecutar('UPDATE socio SET nombre = ?, edad = ?, usuario = ?, password = ?, telefono = ?, foto = ? WHERE id = ?', 'sissssi', $datos);
        }
        header('Location: socios.php');
        exit;
    }
}

cabecera('Socios');
?>
<h2><?= $id ? 'Modificar socio' : 'Nuevo socio' ?></h2>
<p><?= $error ?></p>
<form class="formulario" method="post" enctype="multipart/form-data">
    <label>Nombre <input type="text" name="nombre" required value="<?= e($socio['nombre']) ?>"></label>
    <label>Edad <input type="number" name="edad" required value="<?= e($socio['edad']) ?>"></label>
    <label>Usuario <input type="text" name="usuario" required value="<?= e($socio['usuario']) ?>"></label>
    <label>Contraseña <input type="text" name="password" required value="<?= e($socio['password']) ?>"></label>
    <label>Teléfono <input type="tel" name="telefono" required value="<?= e($socio['telefono']) ?>"></label>
    <label>Foto <input type="file" name="foto" <?= $id ? '' : 'required' ?>></label>
    <button type="submit">Guardar</button>
</form>
<?php
pie();
