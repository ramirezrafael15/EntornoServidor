<?php
// Aquí inserto testimonios y muestro todos los que hay
require_once 'funciones/plantilla.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // La fecha es la del día en que se guarda
    ejecutar('INSERT INTO testimonio (autor, contenido, fecha) VALUES (?, ?, ?)', 'iss',
        [$_POST['autor'], $_POST['contenido'], date('Y-m-d')]);
    header('Location: testimonios.php');
    exit;
}

// Socios para la lista desplegable
$socios = consultar('SELECT id, nombre FROM socio ORDER BY nombre');

// Del más reciente al más antiguo
$testimonios = consultar(
    'SELECT t.id, t.contenido, t.fecha, s.nombre FROM testimonio t
     INNER JOIN socio s ON t.autor = s.id
     ORDER BY t.fecha DESC, t.id DESC'
);

cabecera('Testimonios');
?>
<h2>Nuevo testimonio</h2>
<form class="formulario" method="post">
    <label>Socio
        <select name="autor" required>
            <option value="">-- Elige un socio --</option>
            <?php foreach ($socios as $socio): ?>
                <option value="<?= $socio['id'] ?>"><?= e($socio['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Testimonio <textarea name="contenido" rows="4" required></textarea></label>
    <button type="submit">Guardar</button>
</form>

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
