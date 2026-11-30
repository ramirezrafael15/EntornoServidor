<?php
// Funciones que se usan en varias páginas

// Para mostrar texto sin que se interprete como HTML
function e($texto)
{
    return htmlspecialchars($texto ?? '');
}

// Pasa la fecha de 2026-11-28 a 28/11/2026
function fechaBonita($fecha)
{
    return date('d/m/Y', strtotime($fecha));
}

// Primeros caracteres de un texto
function resumen($texto)
{
    if (mb_strlen($texto) <= 90) {
        return $texto;
    }
    return mb_substr($texto, 0, 90) . '...';
}

// Guarda la imagen subida en img/socios o img/noticias y devuelve su ruta.
// Si no es una imagen devuelve una cadena vacía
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
