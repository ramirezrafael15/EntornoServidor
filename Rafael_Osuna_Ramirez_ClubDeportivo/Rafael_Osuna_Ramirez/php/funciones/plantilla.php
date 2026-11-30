<?php
// Estructura común de la web: cabecera con menú y pie de página.
// $base es la ruta relativa hasta la carpeta principal:
// '' desde index.php y '../' desde las páginas de la carpeta php

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/utilidades.php';

function cabecera($titulo, $base = '../')
{
    // Texto del menú => página
    $menu = [
        'Inicio' => 'index.php',
        'Socios' => 'php/socios.php',
        'Servicios' => 'php/servicios.php',
        'Testimonios' => 'php/testimonios.php',
        'Noticias' => 'php/noticias.php',
        'Citas' => 'php/citas.php'
    ];
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> - Club Deportivo Osuna</title>
    <link rel="stylesheet" href="<?= $base ?>css/estilos.css">
</head>
<body>
<header>
    <h1>Club Deportivo Osuna</h1>
    <nav>
        <?php foreach ($menu as $texto => $pagina): ?>
            <a href="<?= $base . $pagina ?>"><?= $texto ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main>
    <?php
}

function pie($base = '../')
{
    ?>
</main>
<footer>
    <p>Club Deportivo Osuna · Granada · Tel. 958 000 000</p>
    <p>Proyecto de Desarrollo Web en Entorno Servidor - Rafael Osuna Ramírez - 2º DAW</p>
</footer>
</body>
</html>
    <?php
}

// Pinta una noticia en formato tarjeta (se usa en la portada y en el listado)
function tarjetaNoticia($noticia, $base = '../', $mostrarFecha = false)
{
    ?>
    <article class="tarjeta">
        <img src="<?= $base . e($noticia['imagen']) ?>" alt="<?= e($noticia['titulo']) ?>">
        <h3><?= e($noticia['titulo']) ?></h3>
        <?php if ($mostrarFecha): ?>
            <p class="fecha">Publicación: <?= fechaBonita($noticia['fecha_publicacion']) ?></p>
        <?php endif; ?>
        <p><?= e(resumen($noticia['contenido'])) ?></p>
        <a class="boton" href="<?= $base ?>php/noticia.php?id=<?= (int) $noticia['id'] ?>">Leer más</a>
    </article>
    <?php
}
