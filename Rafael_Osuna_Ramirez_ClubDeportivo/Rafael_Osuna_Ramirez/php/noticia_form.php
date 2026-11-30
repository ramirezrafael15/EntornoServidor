<?php
// Formulario para publicar una noticia nueva
require_once 'funciones/plantilla.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Primero subo la imagen y luego guardo su ruta
    $imagen = subirImagen($_FILES['imagen'], 'noticias');

    if ($imagen == '') {
        $error = 'No se ha podido subir la imagen.';
    } else {
        ejecutar('INSERT INTO noticia (titulo, contenido, imagen, fecha_publicacion) VALUES (?, ?, ?, ?)', 'ssss',
            [$_POST['titulo'], $_POST['contenido'], $imagen, $_POST['fecha_publicacion']]);
        header('Location: noticias.php');
        exit;
    }
}

cabecera('Noticias');
?>
<h2>Nueva noticia</h2>
<p><?= $error ?></p>
<form class="formulario" method="post" enctype="multipart/form-data">
    <label>Título <input type="text" name="titulo" required></label>
    <label>Contenido <textarea name="contenido" rows="8" required></textarea></label>
    <label>Imagen <input type="file" name="imagen" required></label>
    <label>Publicar a partir del día <input type="date" name="fecha_publicacion" required></label>
    <button type="submit">Guardar</button>
</form>
<?php
pie();
