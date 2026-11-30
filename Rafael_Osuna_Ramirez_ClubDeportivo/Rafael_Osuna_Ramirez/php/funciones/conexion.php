<?php
// Conexión con la base de datos y consultas preparadas

date_default_timezone_set('Europe/Madrid');

$conexion = new mysqli('localhost', 'root', '', 'clubdeportivo');
$conexion->set_charset('utf8mb4');

// Prepara y ejecuta una consulta.
// $tipos: una letra por cada parámetro (i = entero, d = decimal, s = texto)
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

// SELECT que devuelve varias filas
function consultar($sql, $tipos = '', $parametros = [])
{
    return ejecutar($sql, $tipos, $parametros)->get_result()->fetch_all(MYSQLI_ASSOC);
}

// SELECT que devuelve una sola fila
function consultarUno($sql, $tipos = '', $parametros = [])
{
    return ejecutar($sql, $tipos, $parametros)->get_result()->fetch_assoc();
}
