<?php
require_once __DIR__ . '/conexion.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', 1);
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function identificado()
{
    return isset($_SESSION['id']);
}

function esAdmin()
{
    return identificado() && $_SESSION['rol'] === 'admin';
}

function esSocio()
{
    return identificado() && $_SESSION['rol'] === 'socio';
}

function irA($destino)
{
    header('Location: ' . $destino);
    exit;
}

function exigirIdentificado()
{
    if (!identificado()) {
        irA('acceso.php');
    }
}

function exigirAdmin()
{
    if (!esAdmin()) {
        irA(identificado() ? '../index.php' : 'acceso.php');
    }
}

function exigirSocio()
{
    if (!esSocio()) {
        irA(identificado() ? '../index.php' : 'acceso.php');
    }
}

function cerrarSesion()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
