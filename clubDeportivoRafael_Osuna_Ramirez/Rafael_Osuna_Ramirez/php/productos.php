<?php
require_once 'funciones/plantilla.php';
exigirIdentificado();

$productos = consultar('SELECT id, nombre, descripcion, precio, stock FROM producto ORDER BY nombre');

cabecera('Productos');
?>
<h2>Productos</h2>
<?php if (esAdmin()): ?>
<a class="boton" href="producto_form.php">Nuevo producto</a>
<?php endif; ?>

<table>
    <tr><th>Producto</th><th>Descripción</th><th>Precio</th><th>Stock</th><?php if (esAdmin()): ?><th></th><?php endif; ?></tr>
    <?php foreach ($productos as $producto): ?>
    <tr>
        <td><?= e($producto['nombre']) ?></td>
        <td><?= e($producto['descripcion']) ?></td>
        <td><?= $producto['precio'] ?> €</td>
        <td><?= $producto['stock'] ?></td>
        <?php if (esAdmin()): ?>
        <td>
            <a href="producto_form.php?id=<?= $producto['id'] ?>">Modificar</a>
            <form class="en-linea" method="post" action="producto_borrar.php">
                <input type="hidden" name="id" value="<?= $producto['id'] ?>">
                <button type="submit" class="borrar">Borrar</button>
            </form>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
<?php
pie();
