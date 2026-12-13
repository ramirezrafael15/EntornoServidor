<?php
require_once 'funciones/plantilla.php';
exigirAdmin();

$id = (int) ($_GET['id'] ?? 0);
$socio = ['dni' => '', 'nombre' => '', 'edad' => '', 'email' => '', 'usuario' => '', 'telefono' => '', 'foto' => ''];

if ($id > 0) {
    $socio = consultarUno('SELECT dni, nombre, edad, email, usuario, telefono, foto FROM socio WHERE id = ?', 'i', [$id]);
    if (!$socio) {
        irA('socios.php');
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $repetido = consultarUno('SELECT id FROM socio WHERE (usuario = ? OR dni = ?) AND id <> ?', 'ssi',
        [$_POST['usuario'], $_POST['dni'], $id]);

    if ($repetido) {
        $error = 'Ya existe un socio con ese usuario o con ese DNI.';
    } else {
        $foto = $socio['foto'];

        if ($_FILES['foto']['name'] != '') {
            $foto = subirImagen($_FILES['foto'], 'socios');
        }

        if ($foto == '') {
            $error = 'No se ha podido subir la foto.';
        } else {
            $datos = [$_POST['dni'], $_POST['nombre'], $_POST['edad'], $_POST['email'], $_POST['usuario']];

            if ($id == 0) {
                $datos[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $datos[] = $_POST['telefono'];
                $datos[] = $foto;
                ejecutar('INSERT INTO socio (dni, nombre, edad, email, usuario, password, telefono, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', 'ssisssss', $datos);
            } elseif ($_POST['password'] != '') {
                $datos[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $datos[] = $_POST['telefono'];
                $datos[] = $foto;
                $datos[] = $id;
                ejecutar('UPDATE socio SET dni = ?, nombre = ?, edad = ?, email = ?, usuario = ?, password = ?, telefono = ?, foto = ? WHERE id = ?', 'ssisssssi', $datos);
            } else {
                $datos[] = $_POST['telefono'];
                $datos[] = $foto;
                $datos[] = $id;
                ejecutar('UPDATE socio SET dni = ?, nombre = ?, edad = ?, email = ?, usuario = ?, telefono = ?, foto = ? WHERE id = ?', 'ssissssi', $datos);
            }
            irA('socios.php');
        }
    }
    $socio = ['dni' => $_POST['dni'], 'nombre' => $_POST['nombre'], 'edad' => $_POST['edad'], 'email' => $_POST['email'],
              'usuario' => $_POST['usuario'], 'telefono' => $_POST['telefono'], 'foto' => $socio['foto']];
}

cabecera('Socios');
?>
<h2><?= $id ? 'Modificar socio' : 'Nuevo socio' ?></h2>
<?php if ($error != ''): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>
<form class="formulario" method="post" enctype="multipart/form-data">
    <label>DNI <input type="text" name="dni" maxlength="9" required value="<?= e($socio['dni']) ?>"></label>
    <label>Nombre <input type="text" name="nombre" required value="<?= e($socio['nombre']) ?>"></label>
    <label>Edad <input type="number" name="edad" required value="<?= e($socio['edad']) ?>"></label>
    <label>Email <input type="email" name="email" required value="<?= e($socio['email']) ?>"></label>
    <label>Usuario <input type="text" name="usuario" required value="<?= e($socio['usuario']) ?>"></label>
    <label>Contraseña <input type="password" name="password" <?= $id ? 'placeholder="Vacía para no cambiarla"' : 'required' ?>></label>
    <label>Teléfono <input type="tel" name="telefono" required value="<?= e($socio['telefono']) ?>"></label>
    <label>Foto <input type="file" name="foto" <?= $id ? '' : 'required' ?>></label>
    <button type="submit">Guardar</button>
</form>
<?php
pie();
