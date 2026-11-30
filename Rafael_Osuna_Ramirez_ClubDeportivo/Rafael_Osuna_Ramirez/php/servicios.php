<?php
// Listado de servicios con buscador por nombre
require_once 'funciones/plantilla.php';

$buscar = $_GET['buscar'] ?? '';
$sql = 'SELECT id, descripcion, duracion, precio FROM servicio';

// Se ordenan alfabéticamente para encontrarlos más rápido
if ($buscar != '') {
    $servicios = consultar($sql . ' WHERE descripcion LIKE ? ORDER BY descripcion', 's', ['%' . $buscar . '%']);
} else {
    $servicios = consultar($sql . ' ORDER BY descripcion');
}

cabecera('Servicios');
?>
<h2>Servicios</h2>
<a class="boton" href="servicio_form.php">Nuevo servicio</a>

<form class="buscador" method="get">
    <input type="text" name="buscar" placeholder="Nombre del servicio" value="<?= e($buscar) ?>">
    <button type="submit">Buscar</button>
    <a href="servicios.php">Ver todos</a>
</form>

<table>
    <tr><th>Servicio</th><th>Duración</th><th>Precio</th><th></th></tr>
    <?php foreach ($servicios as $servicio): ?>
    <tr>
        <td><?= e($servicio['descripcion']) ?></td>
        <td><?= $servicio['duracion'] ?> min</td>
        <td><?= $servicio['precio'] ?> €</td>
        <td><a href="servicio_form.php?id=<?= $servicio['id'] ?>">Modificar</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php
pie();
