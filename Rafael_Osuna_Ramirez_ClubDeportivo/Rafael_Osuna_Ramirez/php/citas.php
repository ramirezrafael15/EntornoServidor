<?php
// Agenda: calendario del mes, citas de cada día y buscador
require_once 'funciones/plantilla.php';
require_once 'funciones/citas_funciones.php';

$meses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
          'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

// Por defecto se muestra el mes actual
$mes = (int) ($_GET['mes'] ?? date('n'));
$anio = (int) ($_GET['anio'] ?? date('Y'));
$dia = (int) ($_GET['dia'] ?? 0);

// Mes anterior y siguiente (mktime ajusta solo el cambio de año)
$anterior = mktime(0, 0, 0, $mes - 1, 1, $anio);
$siguiente = mktime(0, 0, 0, $mes + 1, 1, $anio);

// Solo se consultan las citas del mes que se está viendo
$primero = sprintf('%04d-%02d-01', $anio, $mes);
$ultimo = date('Y-m-t', strtotime($primero));
$citasMes = consultar(sqlCitas() . ' WHERE c.fecha BETWEEN ? AND ? ORDER BY c.fecha, c.hora', 'ss', [$primero, $ultimo]);

// Se agrupan por día para pintarlas en el calendario
$citasPorDia = [];
foreach ($citasMes as $cita) {
    $citasPorDia[(int) substr($cita['fecha'], 8, 2)][] = $cita;
}

// Buscador: por socio, por servicio o por fecha
$socioBuscado = $_GET['socio'] ?? '';
$servicioBuscado = $_GET['servicio'] ?? '';
$fechaBuscada = $_GET['fecha'] ?? '';
// Null = no se ha buscado nada
$resultados = null;

if ($socioBuscado != '') {
    $resultados = consultar(sqlCitas() . ' WHERE s.nombre LIKE ? ORDER BY c.fecha, c.hora', 's', ['%' . $socioBuscado . '%']);
} elseif ($servicioBuscado != '') {
    $resultados = consultar(sqlCitas() . ' WHERE v.descripcion LIKE ? ORDER BY c.fecha, c.hora', 's', ['%' . $servicioBuscado . '%']);
} elseif ($fechaBuscada != '') {
    $resultados = consultar(sqlCitas() . ' WHERE c.fecha = ? ORDER BY c.hora', 's', [$fechaBuscada]);
}

cabecera('Citas');
?>
<h2>Agenda de citas</h2>
<a class="boton" href="cita_form.php">Nueva cita</a>

<div class="nav-mes">
    <a href="?mes=<?= date('n', $anterior) ?>&amp;anio=<?= date('Y', $anterior) ?>">&laquo; Anterior</a>
    <h3><?= $meses[$mes] . ' ' . $anio ?></h3>
    <a href="?mes=<?= date('n', $siguiente) ?>&amp;anio=<?= date('Y', $siguiente) ?>">Siguiente &raquo;</a>
</div>

<form class="buscador" method="get">
    <select name="mes">
        <?php foreach ($meses as $numero => $nombre): ?>
            <option value="<?= $numero ?>"<?= $numero === $mes ? ' selected' : '' ?>><?= $nombre ?></option>
        <?php endforeach; ?>
    </select>
    <input type="number" name="anio" min="2000" max="2100" value="<?= $anio ?>">
    <button type="submit">Ir al mes</button>
</form>

<?php calendario($mes, $anio, $citasPorDia); ?>

<div id="detalle">
<?php if ($dia > 0): ?>
    <h3>Citas del día <?= sprintf('%02d/%02d/%04d', $dia, $mes, $anio) ?></h3>
    <?php tablaCitas($citasPorDia[$dia] ?? []); ?>
<?php else: ?>
    <h3>Citas de <?= $meses[$mes] ?></h3>
    <?php tablaCitas($citasMes); ?>
<?php endif; ?>
</div>

<h2 id="buscar">Buscar cita</h2>
<form class="buscador" method="get" action="citas.php#buscar">
    <input type="text" name="socio" placeholder="Nombre del socio" required>
    <button type="submit">Buscar por socio</button>
</form>
<form class="buscador" method="get" action="citas.php#buscar">
    <input type="text" name="servicio" placeholder="Nombre del servicio" required>
    <button type="submit">Buscar por servicio</button>
</form>
<form class="buscador" method="get" action="citas.php#buscar">
    <input type="date" name="fecha" required>
    <button type="submit">Buscar por fecha</button>
</form>
<?php
if ($resultados !== null) {
    tablaCitas($resultados);
}
pie();
