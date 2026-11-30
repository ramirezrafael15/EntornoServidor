<?php
// Funciones propias de la sección de citas

// Consulta base: une las citas con el socio y el servicio
function sqlCitas()
{
    return 'SELECT c.socio, c.servicio, c.fecha, c.hora, s.nombre, s.telefono, v.descripcion
            FROM citas c
            INNER JOIN socio s ON c.socio = s.id
            INNER JOIN servicio v ON c.servicio = v.id';
}

// Tabla de citas. Solo sale el botón de borrar en las citas futuras
function tablaCitas($citas)
{
    if (!$citas) {
        echo '<p>No hay citas.</p>';
        return;
    }
    ?>
    <table>
        <tr><th>Día</th><th>Hora</th><th>Socio</th><th>Teléfono</th><th>Servicio</th><th></th></tr>
        <?php foreach ($citas as $cita): ?>
        <tr>
            <td><?= fechaBonita($cita['fecha']) ?></td>
            <td><?= substr($cita['hora'], 0, 5) ?></td>
            <td><?= e($cita['nombre']) ?></td>
            <td><?= e($cita['telefono']) ?></td>
            <td><?= e($cita['descripcion']) ?></td>
            <td>
                <?php // El botón solo sale en las citas futuras ?>
                <?php if ($cita['fecha'] > date('Y-m-d')): ?>
                    <form method="post" action="cita_borrar.php">
                        <input type="hidden" name="socio" value="<?= $cita['socio'] ?>">
                        <input type="hidden" name="fecha" value="<?= $cita['fecha'] ?>">
                        <input type="hidden" name="hora" value="<?= $cita['hora'] ?>">
                        <button type="submit" class="borrar">Cancelar cita</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php
}

// Dibuja el calendario de un mes. $citasPorDia es un array [día => lista de citas]
function calendario($mes, $anio, $citasPorDia)
{
    $primerDia = mktime(0, 0, 0, $mes, 1, $anio);
    $diasMes = (int) date('t', $primerDia);
    // 1 = lunes ... 7 = domingo
    $huecos = (int) date('N', $primerDia) - 1;

    echo '<table class="calendario"><tr>';
    foreach (['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $nombreDia) {
        echo "<th>$nombreDia</th>";
    }
    echo '</tr><tr>';

    // Casillas vacías antes del día 1
    for ($i = 0; $i < $huecos; $i++) {
        echo '<td></td>';
    }

    for ($dia = 1; $dia <= $diasMes; $dia++) {
        // Los días con citas se pintan de otro color
        $clase = isset($citasPorDia[$dia]) ? 'con-cita' : '';
        echo '<td class="' . $clase . '">';
        echo "<a href=\"citas.php?mes=$mes&amp;anio=$anio&amp;dia=$dia#detalle\">$dia";
        if (isset($citasPorDia[$dia])) {
            $num = count($citasPorDia[$dia]);
            echo '<span>' . $num . ($num === 1 ? ' cita' : ' citas') . '</span>';
        }
        echo '</a></td>';

        // Al llegar al domingo se empieza otra fila
        if (($huecos + $dia) % 7 === 0 && $dia < $diasMes) {
            echo '</tr><tr>';
        }
    }

    // Casillas vacías para completar la última semana
    $sobran = (7 - ($huecos + $diasMes) % 7) % 7;
    for ($i = 0; $i < $sobran; $i++) {
        echo '<td></td>';
    }
    echo '</tr></table>';
}
