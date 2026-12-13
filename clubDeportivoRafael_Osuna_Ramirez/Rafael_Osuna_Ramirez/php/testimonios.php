<?php
require_once 'funciones/plantilla.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    exigirSocio();
    ejecutar('INSERT INTO testimonio (autor, contenido, fecha) VALUES (?, ?, ?)', 'iss',
        [$_SESSION['id'], $_POST['contenido'], date('Y-m-d')]);
    irA('testimonios.php');
}

$testimonios = consultar(
    'SELECT t.id, t.contenido, t.fecha, s.nombre FROM testimonio t
     INNER JOIN socio s ON t.autor = s.id
     ORDER BY t.fecha DESC, t.id DESC'
);

cabecera('Testimonios');
?>
<?php if (esSocio()): ?>
<h2>Nuevo testimonio</h2>
<form class="formulario" method="post">
    <label>Testimonio <textarea name="contenido" rows="4" required></textarea></label>
    <button type="submit">Guardar</button>
</form>
<?php endif; ?>

<h2>Testimonios</h2>
<table>
    <tr><th>Id</th><th>Autor</th><th>Contenido</th><th>Fecha</th></tr>
    <?php foreach ($testimonios as $testimonio): ?>
    <tr>
        <td><?= $testimonio['id'] ?></td>
        <td><?= e($testimonio['nombre']) ?></td>
        <td><?= e($testimonio['contenido']) ?></td>
        <td><?= fechaBonita($testimonio['fecha']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php
pie();
