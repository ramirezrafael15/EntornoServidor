<?php
function sqlCitas()
{
    return 'SELECT c.socio, c.servicio, c.fecha, c.hora, s.nombre, s.telefono, v.descripcion
            FROM citas c
            INNER JOIN socio s ON c.socio = s.id
            INNER JOIN servicio v ON c.servicio = v.id';
}

function tablaCitas($citas, $admin = true)
{
    if (!$citas) {
        echo '<p>No hay citas.</p>';
        return;
    }
    ?>
    <table>
        <tr>
            <th>Día</th><th>Hora</th>
            <?php if ($admin): ?><th>Socio</th><th>Teléfono</th><?php endif; ?>
            <th>Servicio</th>
            <?php if ($admin): ?><th></th><?php endif; ?>
        </tr>
        <?php foreach ($citas as $cita): ?>
        <tr>
            <td><?= fechaBonita($cita['fecha']) ?></td>
            <td><?= substr($cita['hora'], 0, 5) ?></td>
            <?php if ($admin): ?>
                <td><?= e($cita['nombre']) ?></td>
                <td><?= e($cita['telefono']) ?></td>
            <?php endif; ?>
            <td><?= e($cita['descripcion']) ?></td>
            <?php if ($admin): ?>
            <td>
                <?php if ($cita['fecha'] > date('Y-m-d')): ?>
                    <form method="post" action="cita_borrar.php">
                        <input type="hidden" name="socio" value="<?= $cita['socio'] ?>">
                        <input type="hidden" name="fecha" value="<?= $cita['fecha'] ?>">
                        <input type="hidden" name="hora" value="<?= $cita['hora'] ?>">
                        <button type="submit" class="borrar">Cancelar cita</button>
                    </form>
                <?php endif; ?>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php
}

function calendario($mes, $anio, $citasPorDia, $pagina = 'citas.php')
{
    $primerDia = mktime(0, 0, 0, $mes, 1, $anio);
    $diasMes = (int) date('t', $primerDia);
    $huecos = (int) date('N', $primerDia) - 1;

    echo '<table class="calendario"><tr>';
    foreach (['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $nombreDia) {
        echo "<th>$nombreDia</th>";
    }
    echo '</tr><tr>';

    for ($i = 0; $i < $huecos; $i++) {
        echo '<td></td>';
    }

    for ($dia = 1; $dia <= $diasMes; $dia++) {
        $clase = isset($citasPorDia[$dia]) ? 'con-cita' : '';
        echo '<td class="' . $clase . '">';
        echo "<a href=\"$pagina?mes=$mes&amp;anio=$anio&amp;dia=$dia#detalle\">$dia";
        if (isset($citasPorDia[$dia])) {
            $num = count($citasPorDia[$dia]);
            echo '<span>' . $num . ($num === 1 ? ' cita' : ' citas') . '</span>';
        }
        echo '</a></td>';

        if (($huecos + $dia) % 7 === 0 && $dia < $diasMes) {
            echo '</tr><tr>';
        }
    }

    $sobran = (7 - ($huecos + $diasMes) % 7) % 7;
    for ($i = 0; $i < $sobran; $i++) {
        echo '<td></td>';
    }
    echo '</tr></table>';
}
