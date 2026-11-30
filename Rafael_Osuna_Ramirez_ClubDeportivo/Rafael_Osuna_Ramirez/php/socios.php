<?php
// Listado de socios con buscador
require_once 'funciones/plantilla.php';

$buscar = $_GET['buscar'] ?? '';
$sql = 'SELECT id, nombre, edad, usuario, password, telefono, foto FROM socio';

if ($buscar != '') {
    // Búsqueda por nombre o por teléfono
    $patron = '%' . $buscar . '%';
    $socios = consultar($sql . ' WHERE nombre LIKE ? OR telefono LIKE ?', 'ss', [$patron, $patron]);
} else {
    $socios = consultar($sql);
}

cabecera('Socios');
?>
<h2>Socios</h2>
<a class="boton" href="socio_form.php">Nuevo socio</a>

<form class="buscador" method="get">
    <input type="text" name="buscar" placeholder="Nombre o teléfono" value="<?= e($buscar) ?>">
    <button type="submit">Buscar</button>
    <a href="socios.php">Ver todos</a>
</form>

<table>
    <tr><th>Foto</th><th>Id</th><th>Nombre</th><th>Edad</th><th>Usuario</th><th>Contraseña</th><th>Teléfono</th><th></th></tr>
    <?php foreach ($socios as $socio): ?>
    <tr>
        <td><img class="miniatura" src="../<?= e($socio['foto']) ?>" alt="Foto"></td>
        <td><?= $socio['id'] ?></td>
        <td><?= e($socio['nombre']) ?></td>
        <td><?= $socio['edad'] ?></td>
        <td><?= e($socio['usuario']) ?></td>
        <td><?= e($socio['password']) ?></td>
        <td><?= e($socio['telefono']) ?></td>
        <td><a href="socio_form.php?id=<?= $socio['id'] ?>">Modificar</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php
pie();
