<?php
require_once 'funciones/plantilla.php';
require_once 'funciones/citas_funciones.php';
exigirSocio();

$yo = $_SESSION['id'];

$meses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
          'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

$mes = min(12, max(1, (int) ($_GET['mes'] ?? date('n'))));
$anio = (int) ($_GET['anio'] ?? date('Y'));
$dia = (int) ($_GET['dia'] ?? 0);

$anterior = mktime(0, 0, 0, $mes - 1, 1, $anio);
$siguiente = mktime(0, 0, 0, $mes + 1, 1, $anio);

$primero = sprintf('%04d-%02d-01', $anio, $mes);
$ultimo = date('Y-m-t', strtotime($primero));
$citasMes = consultar(sqlCitas() . ' WHERE c.socio = ? AND c.fecha BETWEEN ? AND ? ORDER BY c.fecha, c.hora', 'iss', [$yo, $primero, $ultimo]);

$citasPorDia = [];
foreach ($citasMes as $cita) {
    $citasPorDia[(int) substr($cita['fecha'], 8, 2)][] = $cita;
}

$servicioBuscado = $_GET['servicio'] ?? '';
$fechaBuscada = $_GET['fecha'] ?? '';
$resultados = null;

if ($servicioBuscado != '') {
    $resultados = consultar(sqlCitas() . ' WHERE c.socio = ? AND v.descripcion LIKE ? ORDER BY c.fecha, c.hora', 'is', [$yo, '%' . $servicioBuscado . '%']);
} elseif ($fechaBuscada != '') {
    $resultados = consultar(sqlCitas() . ' WHERE c.socio = ? AND c.fecha = ? ORDER BY c.hora', 'is', [$yo, $fechaBuscada]);
}

cabecera('Mis citas');
?>
<h2>Mis citas</h2>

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

<?php calendario($mes, $anio, $citasPorDia, 'mis_citas.php'); ?>

<div id="detalle">
<?php if ($dia > 0): ?>
    <h3>Citas del día <?= sprintf('%02d/%02d/%04d', $dia, $mes, $anio) ?></h3>
    <?php tablaCitas($citasPorDia[$dia] ?? [], false); ?>
<?php else: ?>
    <h3>Citas de <?= $meses[$mes] ?></h3>
    <?php tablaCitas($citasMes, false); ?>
<?php endif; ?>
</div>

<h2 id="buscar">Buscar cita</h2>
<form class="buscador" method="get" action="mis_citas.php#buscar">
    <input type="text" name="servicio" placeholder="Nombre del servicio" required>
    <button type="submit">Buscar por servicio</button>
</form>
<form class="buscador" method="get" action="mis_citas.php#buscar">
    <input type="date" name="fecha" required>
    <button type="submit">Buscar por fecha</button>
</form>
<?php
if ($resultados !== null) {
    tablaCitas($resultados, false);
}
pie();
