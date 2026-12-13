<?php
require_once 'funciones/sesion.php';
exigirAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    ejecutar('DELETE FROM citas WHERE socio = ? AND fecha = ? AND hora = ? AND fecha > ?', 'isss',
        [$_POST['socio'], $_POST['fecha'], $_POST['hora'], date('Y-m-d')]);
}

irA('citas.php');
