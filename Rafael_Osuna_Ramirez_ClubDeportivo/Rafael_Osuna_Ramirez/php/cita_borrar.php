<?php
// Cancela y borra una cita. Solo si es de un día posterior a hoy
require_once 'funciones/conexion.php';

ejecutar('DELETE FROM citas WHERE socio = ? AND fecha = ? AND hora = ? AND fecha > ?', 'isss',
    [$_POST['socio'], $_POST['fecha'], $_POST['hora'], date('Y-m-d')]);

header('Location: citas.php');
