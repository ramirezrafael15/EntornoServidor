<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/utilidades.php';

function cabecera($titulo, $base = '../')
{
    $salir = '';
    if (esAdmin()) {
        $menu = [
            'Inicio' => 'index.php',
            'Socios' => 'php/socios.php',
            'Servicios' => 'php/servicios.php',
            'Testimonios' => 'php/testimonios.php',
            'Noticias' => 'php/noticias.php',
            'Citas' => 'php/citas.php',
            'Productos' => 'php/productos.php'
        ];
        $salir = 'Cerrar sesión de ' . $_SESSION['nombre'];
    } elseif (esSocio()) {
        $menu = [
            'Inicio' => 'index.php',
            'Servicios' => 'php/servicios.php',
            'Testimonios' => 'php/testimonios.php',
            'Noticias' => 'php/noticias.php',
            'Productos' => 'php/productos.php',
            'Mis datos personales' => 'php/mis_datos.php',
            'Mis citas' => 'php/mis_citas.php'
        ];
        $salir = 'Cerrar sesión de ' . $_SESSION['nombre'];
    } else {
        $menu = [
            'Inicio' => 'index.php',
            'Servicios' => 'php/servicios.php',
            'Testimonios' => 'php/testimonios.php',
            'Acceder' => 'php/acceso.php'
        ];
    }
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
        <?php if ($salir != ''): ?>
            <a class="salir" href="<?= $base ?>php/salir.php"><?= e($salir) ?></a>
        <?php endif; ?>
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
