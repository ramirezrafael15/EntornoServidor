<?php
require_once 'funciones/sesion.php';
exigirAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    ejecutar('DELETE FROM producto WHERE id = ?', 'i', [$_POST['id']]);
}

irA('productos.php');
