<?php
date_default_timezone_set('Europe/Madrid');

$conexion = new mysqli('localhost', 'root', '', 'clubdeportivo');
$conexion->set_charset('utf8mb4');

function ejecutar($sql, $tipos = '', $parametros = [])
{
    global $conexion;
    $sentencia = $conexion->prepare($sql);
    if ($tipos != '') {
        $sentencia->bind_param($tipos, ...$parametros);
    }
    $sentencia->execute();
    return $sentencia;
}

function consultar($sql, $tipos = '', $parametros = [])
{
    return ejecutar($sql, $tipos, $parametros)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function consultarUno($sql, $tipos = '', $parametros = [])
{
    return ejecutar($sql, $tipos, $parametros)->get_result()->fetch_assoc();
}
