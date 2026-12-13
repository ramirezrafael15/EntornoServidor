<?php
function e($texto)
{
    return htmlspecialchars($texto ?? '');
}

function fechaBonita($fecha)
{
    return date('d/m/Y', strtotime($fecha));
}

function resumen($texto)
{
    if (mb_strlen($texto) <= 90) {
        return $texto;
    }
    return mb_substr($texto, 0, 90) . '...';
}

function subirImagen($archivo, $carpeta)
{
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ['jpg', 'jpeg', 'jfif', 'png', 'gif', 'webp'])) {
        return '';
    }
    $ruta = 'img/' . $carpeta . '/' . time() . '.' . $extension;
    if (!move_uploaded_file($archivo['tmp_name'], '../' . $ruta)) {
        return '';
    }
    return $ruta;
}
