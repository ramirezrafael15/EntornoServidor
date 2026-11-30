<?php
session_start();
// Página principal: últimas noticias, un testimonio aleatorio y contacto
require_once 'php/funciones/plantilla.php';

// Las 3 últimas noticias que ya están publicadas (hoy o antes)
$noticias = consultar(
    'SELECT id, titulo, contenido, imagen, fecha_publicacion FROM noticia
     WHERE fecha_publicacion <= ? ORDER BY fecha_publicacion DESC, id DESC LIMIT 3',
    's', [date('Y-m-d')]
);

// Testimonio aleatorio distinto al de la última visita (se guarda en la sesión)
$anterior = $_SESSION['testimonio'] ?? 0;
$sql = 'SELECT t.id, t.contenido, s.nombre FROM testimonio t
        INNER JOIN socio s ON t.autor = s.id';

$testimonio = consultarUno($sql . ' WHERE t.id <> ? ORDER BY RAND() LIMIT 1', 'i', [$anterior]);

// Si solo hay un testimonio en la base de datos, se muestra ese
if (!$testimonio) {
    $testimonio = consultarUno($sql . ' LIMIT 1');
}
if ($testimonio) {
    $_SESSION['testimonio'] = $testimonio['id'];
}

cabecera('Inicio', '');
?>
<h2>Últimas noticias</h2>
<div class="rejilla">
    <?php foreach ($noticias as $noticia) { tarjetaNoticia($noticia, ''); } ?>
</div>
<?php if (!$noticias): ?>
    <p>Todavía no hay noticias publicadas.</p>
<?php endif; ?>

<h2>Nuestros testimonios</h2>
<?php if ($testimonio): ?>
    <blockquote>
        <p>"<?= e($testimonio['contenido']) ?>"</p>
        <cite>- <?= e($testimonio['nombre']) ?></cite>
    </blockquote>
<?php else: ?>
    <p>Todavía no hay testimonios.</p>
<?php endif; ?>

<h2>Contacto</h2>
<?php // Esta zona no se gestiona (lo indica el enunciado) ?>
<form class="formulario">
    <label>Nombre <input type="text"></label>
    <label>Email <input type="email"></label>
    <label>Mensaje <textarea rows="4"></textarea></label>
    <button type="button">Pedir información</button>
</form>
<?php
pie('');
