<?php
session_start();

if (!isset($_POST['login'])) {
    header('Location: login.php');
    exit;
}

$login = $_POST['login'] ?? '';
$clave = $_POST['clave'] ?? '';

if (!is_string($login) || !is_string($clave)) {
    header('Location: login.php?error=1');
    exit;
}

$login = trim($login);

require 'conexion.php';

$stmt = $db->prepare(
    'SELECT id, nombre, clave_hash FROM usuarios WHERE login = ?'
);
$stmt->bind_param('s', $login);
$stmt->execute();
$stmt->bind_result($id, $nombre, $hash);
$resultado = $stmt->fetch() === true;
$stmt->close();
$db->close();

if (!$resultado || !password_verify($clave, $hash)) {
    header('Location: login.php?error=1');
    exit;
}

session_regenerate_id(true);
$_SESSION['usuario_id'] = $id;
$_SESSION['nombre'] = $nombre;

header('Location: panel.php');
exit;