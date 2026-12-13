<?php
require_once 'funciones/plantilla.php';
exigirAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $imagen = subirImagen($_FILES['imagen'], 'noticias');

    if ($imagen == '') {
        $error = 'No se ha podido subir la imagen.';
    } else {
        ejecutar('INSERT INTO noticia (titulo, contenido, imagen, fecha_publicacion) VALUES (?, ?, ?, ?)', 'ssss',
            [$_POST['titulo'], $_POST['contenido'], $imagen, $_POST['fecha_publicacion']]);
        irA('noticias.php');
    }
}

cabecera('Noticias');
?>
<h2>Nueva noticia</h2>
<?php if ($error != ''): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>
<form class="formulario" method="post" enctype="multipart/form-data">
    <label>Título <input type="text" name="titulo" required></label>
    <label>Contenido <textarea name="contenido" rows="8" required></textarea></label>
    <label>Imagen <input type="file" name="imagen" required></label>
    <label>Publicar a partir del día <input type="date" name="fecha_publicacion" required></label>
    <button type="submit">Guardar</button>
</form>
<?php
pie();
