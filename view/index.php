<?php
// Variables esperadas desde el controlador:
// $rowset -> array de objetos Articulo
// $categoriaActiva -> string con categoría filtrada o 'todos'

require 'view/plantilla/header.php';

// Determinar qué artículos mostrar según filtro
$articulosMostrar = $rowset;
if (isset($categoriaActiva) && $categoriaActiva !== 'todos') {
    $articulosMostrar = array_filter($rowset, function($art) use ($categoriaActiva) {
        return $art->getCategoria() === $categoriaActiva;
    });
}

// Separar destacado y secundarios
$destacado = !empty($articulosMostrar) ? reset($articulosMostrar) : null;
$secundarios = [];
if (count($articulosMostrar) > 1) {
    $secundarios = array_slice($articulosMostrar, 1, null, true);
}

// Contadores para el hero (usamos todos los artículos, no solo filtrados)
$totalInicio = count(array_filter($rowset, function($a) { return $a->getCategoria() === 'inicio'; }));
$totalDeportes = count(array_filter($rowset, function($a) { return $a->getCategoria() === 'deportes'; }));
$totalNegocios = count(array_filter($rowset, function($a) { return $a->getCategoria() === 'negocios'; }));

$tituloSeccion = 'Últimas Noticias';
if (isset($categoriaActiva)) {
    switch($categoriaActiva) {
        case 'deportes': $tituloSeccion = 'Noticias de Deportes'; break;
        case 'negocios': $tituloSeccion = 'Noticias de Negocios'; break;
        case 'todos': default: $tituloSeccion = 'Últimas Noticias'; break;
    }
}
?>

<!-- HERO SECTION CON CONTADORES -->
<section class="hero is-primary is-small">
    <div class="hero-body">
        <div class="container">
            <div class="columns is-multiline">
                <!-- Contador Inicio -->
                <div class="column is-4 has-text-centered">
                    <div class="box has-background-dark has-text-white">
                        <span class="icon is-large"><i class="fas fa-home fa-2x"></i></span>
                        <p class="title is-3 has-text-white" id="contador-inicio"><?php echo $totalInicio; ?></p>
                        <p class="subtitle is-6 has-text-grey-lighter">Artículos Inicio</p>
                    </div>
                </div>
                <!-- Contador Deportes -->
                <div class="column is-4 has-text-centered">
                    <div class="box has-background-dark has-text-white">
                        <span class="icon is-large"><i class="fas fa-futbol fa-2x"></i></span>
                        <p class="title is-3 has-text-success" id="contador-deportes"><?php echo $totalDeportes; ?></p>
                        <p class="subtitle is-6 has-text-grey-lighter">Artículos Deportes</p>
                    </div>
                </div>
                <!-- Contador Negocios -->
                <div class="column is-4 has-text-centered">
                    <div class="box has-background-dark has-text-white">
                        <span class="icon is-large"><i class="fas fa-briefcase fa-2x"></i></span>
                        <p class="title is-3 has-text-info" id="contador-negocios"><?php echo $totalNegocios; ?></p>
                        <p class="subtitle is-6 has-text-grey-lighter">Artículos Negocios</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTENIDO PRINCIPAL -->
<section class="section">
    <div class="container">

        <!-- TÍTULO DINÁMICO DE SECCIÓN -->
        <h1 class="title is-2 has-text-centered mb-6">
            <?php echo $tituloSeccion; ?>
        </h1>

        <?php if ($destacado && (!isset($categoriaActiva) || $categoriaActiva === 'todos' || $categoriaActiva === 'inicio')): ?>
        <!-- ARTÍCULO DESTACADO -->
        <div id="articulo-destacado" class="mb-6">
            <div class="card has-background-light">
                <div class="card-image">
                    <figure class="image is-16by9">
                        <img src="<?php echo $destacado->getImagen(); ?>" alt="<?php echo $destacado->getTitulo(); ?>">
                    </figure>
                    <span class="tag is-danger is-large" style="position:absolute; top:1rem; left:1rem;">
                        <i class="fas fa-star"></i> DESTACADO
                    </span>
                </div>
                <div class="card-content">
                    <div class="media">
                        <div class="media-left">
                            <span class="icon is-large has-text-<?php echo str_replace('is-', '', $destacado->getColorCategoria()); ?>">
                                <i class="fas <?php echo $destacado->getIconoCategoria(); ?> fa-2x"></i>
                            </span>
                        </div>
                        <div class="media-content">
                            <p class="title is-4"><?php echo $destacado->getTitulo(); ?></p>
                            <p class="subtitle is-6">
                                <span class="tag <?php echo $destacado->getColorCategoria(); ?>">
                                    <?php echo ucfirst($destacado->getCategoria()); ?>
                                </span>
                                <span class="has-text-grey"><?php echo $destacado->getFecha(); ?></span>
                            </p>
                        </div>
                    </div>
                    <div class="content">
                        <?php echo $destacado->getDescripcion(); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- GRID DE ARTÍCULOS SECUNDARIOS -->
        <div id="lista-articulos" class="columns is-multiline">
            <?php foreach ($secundarios as $articulo): ?>
            <div class="column is-4-desktop is-6-tablet is-12-mobile">
                <div class="card">
                    <div class="card-image">
                        <figure class="image is-4by3">
                            <img src="<?php echo $articulo->getImagen(); ?>" alt="<?php echo $articulo->getTitulo(); ?>">
                        </figure>
                    </div>
                    <div class="card-content">
                        <div class="content">
                            <p class="title is-5"><?php echo $articulo->getTitulo(); ?></p>
                            <p><?php echo $articulo->getResumen(); ?></p>
                            <div class="tags mt-3">
                                <span class="tag <?php echo $articulo->getColorCategoria(); ?>">
                                    <i class="fas <?php echo $articulo->getIconoCategoria(); ?> mr-1"></i>
                                    <?php echo ucfirst($articulo->getCategoria()); ?>
                                </span>
                                <span class="tag is-light"><?php echo $articulo->getFecha(); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($articulosMostrar)): ?>
        <div class="notification is-info has-text-centered">
            <p class="title is-5">No hay artículos en esta categoría aún.</p>
            <p>¡Sé el primero en publicar una noticia!</p>
        </div>
        <?php endif; ?>

        <!-- SECCIÓN AGREGAR ARTÍCULO (Formulario) -->
        <div id="seccion-agregar" class="box has-background-light mt-6">
            <h3 class="title is-4 has-text-centered">
                <span class="icon has-text-success"><i class="fas fa-plus-circle"></i></span>
                Agregar Nueva Noticia
            </h3>

            <form method="POST" action="index.php?action=agregar_articulo">
                <div class="field">
                    <label class="label">Título de la noticia</label>
                    <div class="control has-icons-left">
                        <input class="input is-medium" type="text" name="titulo" placeholder="Ej: Huachipato campeón 2026" required>
                        <span class="icon is-small is-left"><i class="fas fa-heading"></i></span>
                    </div>
                </div>

                <div class="field">
                    <label class="label">Descripción</label>
                    <div class="control">
                        <textarea class="textarea" name="descripcion" placeholder="Escribe el contenido completo aquí..." required></textarea>
                    </div>
                </div>

                <div class="field">
                    <label class="label">Categoría</label>
                    <div class="control has-icons-left">
                        <div class="select is-fullwidth is-medium">
                            <select name="categoria">
                                <option value="inicio">Inicio (General)</option>
                                <option value="deportes">Deportes</option>
                                <option value="negocios">Negocios</option>
                            </select>
                        </div>
                        <span class="icon is-small is-left"><i class="fas fa-tag"></i></span>
                    </div>
                </div>

                <div class="field is-grouped is-grouped-centered">
                    <div class="control">
                        <button type="submit" class="button is-success is-medium is-fullwidth">
                            <span class="icon"><i class="fas fa-paper-plane"></i></span>
                            <span>Publicar Noticia</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</section>

<?php require 'view/plantilla/footer.php'; ?>
