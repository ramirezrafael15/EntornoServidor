<?php
// Noticia completa
require_once 'funciones/plantilla.php';

// Busco la noticia con el id que llega por la URL
$noticia = consultarUno(
    'SELECT titulo, contenido, imagen, fecha_publicacion FROM noticia WHERE id = ?',
    'i', [$_GET['id'] ?? 0]
);

// Si no existe, vuelvo al listado
if (!$noticia) {
    header('Location: noticias.php');
    exit;
}

cabecera('Noticias');
?>
<article class="noticia">
    <h2><?= e($noticia['titulo']) ?></h2>
    <p class="fecha">Publicación: <?= fechaBonita($noticia['fecha_publicacion']) ?></p>
    <img src="../<?= e($noticia['imagen']) ?>" alt="Imagen de la noticia">
    <p><?= nl2br(e($noticia['contenido'])) ?></p>
</article>
<?php
pie();
