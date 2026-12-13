<?php
require_once 'funciones/plantilla.php';
exigirIdentificado();

$total = consultarUno('SELECT COUNT(*) AS total FROM noticia')['total'];
$totalPaginas = max(1, ceil($total / 4));
$pagina = min($totalPaginas, max(1, (int) ($_GET['pagina'] ?? 1)));
$inicio = ($pagina - 1) * 4;

$noticias = consultar(
    'SELECT id, titulo, contenido, imagen, fecha_publicacion FROM noticia
     ORDER BY fecha_publicacion DESC, id DESC LIMIT ?, 4', 'i', [$inicio]
);

cabecera('Noticias');
?>
<h2>Noticias</h2>
<?php if (esAdmin()): ?>
<a class="boton" href="noticia_form.php">Nueva noticia</a>
<?php endif; ?>

<div class="rejilla">
    <?php foreach ($noticias as $noticia) { tarjetaNoticia($noticia, '../', true); } ?>
</div>

<div class="paginacion">
    <?php if ($pagina > 1): ?>
        <a href="noticias.php?pagina=<?= $pagina - 1 ?>">Anterior</a>
    <?php endif; ?>
    <span>Página <?= $pagina ?> de <?= $totalPaginas ?></span>
    <?php if ($pagina < $totalPaginas): ?>
        <a href="noticias.php?pagina=<?= $pagina + 1 ?>">Siguiente</a>
    <?php endif; ?>
</div>
<?php
pie();
