<?php
require_once 'funciones/plantilla.php';
exigirAdmin();

$id = (int) ($_GET['id'] ?? 0);
$servicio = ['descripcion' => '', 'duracion' => '', 'precio' => ''];

if ($id > 0) {
    $servicio = consultarUno('SELECT descripcion, duracion, precio FROM servicio WHERE id = ?', 'i', [$id]);
    if (!$servicio) {
        irA('servicios.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $datos = [$_POST['descripcion'], $_POST['duracion'], $_POST['precio']];

    if ($id == 0) {
        ejecutar('INSERT INTO servicio (descripcion, duracion, precio) VALUES (?, ?, ?)', 'sid', $datos);
    } else {
        $datos[] = $id;
        ejecutar('UPDATE servicio SET descripcion = ?, duracion = ?, precio = ? WHERE id = ?', 'sidi', $datos);
    }
    irA('servicios.php');
}

cabecera('Servicios');
?>
<h2><?= $id ? 'Modificar servicio' : 'Nuevo servicio' ?></h2>
<form class="formulario" method="post">
    <label>Descripción <input type="text" name="descripcion" required value="<?= e($servicio['descripcion']) ?>"></label>
    <label>Duración (minutos) <input type="number" name="duracion" required value="<?= e($servicio['duracion']) ?>"></label>
    <label>Precio (€) <input type="number" name="precio" step="0.01" required value="<?= e($servicio['precio']) ?>"></label>
    <button type="submit">Guardar</button>
</form>
<?php
pie();
