<?php
require_once 'funciones/plantilla.php';
exigirAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $socio = $_POST['socio'];
    $servicio = $_POST['servicio'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    if ("$fecha $hora" < date('Y-m-d H:i')) {
        $error = 'No se puede crear una cita en una fecha ya pasada.';
    } elseif (consultarUno('SELECT socio FROM citas WHERE socio = ? AND fecha = ? AND hora = ?', 'iss', [$socio, $fecha, $hora])) {
        $error = 'Ese socio ya tiene una cita en esa fecha y hora.';
    } else {
        ejecutar('INSERT INTO citas (socio, servicio, fecha, hora) VALUES (?, ?, ?, ?)', 'iiss', [$socio, $servicio, $fecha, $hora]);
        irA('citas.php');
    }
}

$socios = consultar('SELECT id, nombre FROM socio WHERE id <> 0 ORDER BY nombre');
$servicios = consultar('SELECT id, descripcion FROM servicio ORDER BY descripcion');

cabecera('Citas');
?>
<h2>Nueva cita</h2>
<?php if ($error != ''): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>
<form class="formulario" method="post">
    <label>Socio
        <select name="socio" required>
            <option value="">-- Elige un socio --</option>
            <?php foreach ($socios as $fila): ?>
                <option value="<?= $fila['id'] ?>"><?= e($fila['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Servicio
        <select name="servicio" required>
            <option value="">-- Elige un servicio --</option>
            <?php foreach ($servicios as $fila): ?>
                <option value="<?= $fila['id'] ?>"><?= e($fila['descripcion']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Fecha <input type="date" name="fecha" required></label>
    <label>Hora <input type="time" name="hora" required></label>
    <button type="submit">Guardar cita</button>
</form>
<?php
pie();
