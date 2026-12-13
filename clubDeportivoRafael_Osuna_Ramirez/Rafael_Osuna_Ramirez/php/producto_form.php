<?php
require_once 'funciones/plantilla.php';
exigirAdmin();

$id = (int) ($_GET['id'] ?? 0);
$producto = ['nombre' => '', 'descripcion' => '', 'precio' => '', 'stock' => ''];

if ($id > 0) {
    $producto = consultarUno('SELECT nombre, descripcion, precio, stock FROM producto WHERE id = ?', 'i', [$id]);
    if (!$producto) {
        irA('productos.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $datos = [$_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock']];

    if ($id == 0) {
        ejecutar('INSERT INTO producto (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)', 'ssdi', $datos);
    } else {
        $datos[] = $id;
        ejecutar('UPDATE producto SET nombre = ?, descripcion = ?, precio = ?, stock = ? WHERE id = ?', 'ssdii', $datos);
    }
    irA('productos.php');
}

cabecera('Productos');
?>
<h2><?= $id ? 'Modificar producto' : 'Nuevo producto' ?></h2>
<form class="formulario" method="post">
    <label>Nombre <input type="text" name="nombre" required value="<?= e($producto['nombre']) ?>"></label>
    <label>Descripción <input type="text" name="descripcion" required value="<?= e($producto['descripcion']) ?>"></label>
    <label>Precio (€) <input type="number" name="precio" step="0.01" min="0" required value="<?= e($producto['precio']) ?>"></label>
    <label>Stock <input type="number" name="stock" min="0" required value="<?= e($producto['stock']) ?>"></label>
    <button type="submit">Guardar</button>
</form>
<?php
pie();
