<?php
// Iniciar sesión para persistencia temporal
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Faro - Periódico Digital Moderno</title>

    <!-- Bulma CSS desde CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">

    <!-- Font Awesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <!-- SECCIÓN SUPERIOR DE AVISOS -->
    <div id="aviso-superior" class="notification is-warning is-light mb-0 has-text-centered">
        <button class="delete" onclick="cerrarAviso()"></button>
        <span class="icon"><i class="fas fa-bullhorn"></i></span>
        <strong>¡Atención!</strong> Nuevo sistema de noticias implementado. Disfruta de nuestra nueva versión con PHP.
    </div>

    <!-- NAVBAR PRINCIPAL -->
    <nav class="navbar is-dark" role="navigation" aria-label="main navigation">
        <div class="navbar-brand">
            <a class="navbar-item" href="index.php">
                <span class="icon is-large has-text-warning">
                    <i class="fas fa-lightbulb fa-2x"></i>
                </span>
                <span class="title is-4 has-text-white ml-2">El Faro</span>
            </a>

            <a role="button" class="navbar-burger burger" aria-label="menu" aria-expanded="false" data-target="navbarMenu">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </a>
        </div>
        <div id="navbarMenu" class="navbar-menu">
            <div class="navbar-start">
                <a class="navbar-item <?php echo (!isset($_GET['action']) && !isset($_GET['cat'])) ? 'is-active' : ''; ?>" href="index.php">
                    <span class="icon"><i class="fas fa-home"></i></span>
                    <span>Inicio</span>
                </a>
                <a class="navbar-item <?php echo (isset($_GET['cat']) && $_GET['cat'] == 'deportes') ? 'is-active' : ''; ?>" href="index.php?cat=deportes">
                    <span class="icon"><i class="fas fa-futbol"></i></span>
                    <span>Deportes</span>
                </a>
                <a class="navbar-item <?php echo (isset($_GET['cat']) && $_GET['cat'] == 'negocios') ? 'is-active' : ''; ?>" href="index.php?cat=negocios">
                    <span class="icon"><i class="fas fa-briefcase"></i></span>
                    <span>Negocios</span>
                </a>
                <a class="navbar-item <?php echo (isset($_GET['action']) && $_GET['action'] == 'contacto') ? 'is-active' : ''; ?>" href="index.php?action=contacto">
                    <span class="icon"><i class="fas fa-envelope"></i></span>
                    <span>Contacto</span>
                </a>
            </div>
            <div class="navbar-end">
                <div class="navbar-item">
                    <a class="button is-warning is-small has-text-weight-bold mr-2" href="index.php?action=registro">
                        <span class="icon"><i class="fas fa-user-plus"></i></span>
                        <span>Suscribirse</span>
                    </a>
                </div>
                <div class="navbar-item">
                    <!-- RELOJ EN VIVO -->
                    <div id="reloj" class="tag is-warning is-medium has-text-weight-bold">
                        Cargando...
                    </div>
                </div>
            </div>
        </div>
    </nav>
