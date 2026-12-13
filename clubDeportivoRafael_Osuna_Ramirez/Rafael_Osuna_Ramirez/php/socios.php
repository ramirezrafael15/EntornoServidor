<?php
require_once 'funciones/plantilla.php';
exigirAdmin();

$buscar = $_GET['buscar'] ?? '';
$sql = 'SELECT id, dni, nombre, edad, email, usuario, password, telefono, foto FROM socio WHERE id <> 0';

if ($buscar != '') {
    $patron = '%' . $buscar . '%';
    $socios = consultar($sql . ' AND (nombre LIKE ? OR telefono LIKE ?)', 'ss', [$patron, $patron]);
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
    <tr><th>Foto</th><th>Id</th><th>DNI</th><th>Nombre</th><th>Edad</th><th>Email</th><th>Usuario</th><th>Contraseña</th><th>Teléfono</th><th></th></tr>
    <?php foreach ($socios as $socio): ?>
    <tr>
        <td><img class="miniatura" src="../<?= e($socio['foto']) ?>" alt="Foto"></td>
        <td><?= $socio['id'] ?></td>
        <td><?= e($socio['dni']) ?></td>
        <td><?= e($socio['nombre']) ?></td>
        <td><?= $socio['edad'] ?></td>
        <td><?= e($socio['email']) ?></td>
        <td><?= e($socio['usuario']) ?></td>
        <td class="hash"><?= e($socio['password']) ?></td>
        <td><?= e($socio['telefono']) ?></td>
        <td><a href="socio_form.php?id=<?= $socio['id'] ?>">Modificar</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php
pie();
