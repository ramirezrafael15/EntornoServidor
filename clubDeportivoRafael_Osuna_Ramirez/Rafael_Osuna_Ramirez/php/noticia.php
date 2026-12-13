<?php
require_once 'funciones/plantilla.php';

$noticia = consultarUno(
    'SELECT titulo, contenido, imagen, fecha_publicacion FROM noticia WHERE id = ?',
    'i', [$_GET['id'] ?? 0]
);

if (!$noticia) {
    irA(identificado() ? 'noticias.php' : '../index.php');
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
