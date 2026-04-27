<?php
/**
 * El Faro - Front Controller
 * Punto de entrada único de la aplicación.
 * Según el parámetro 'action', deriva al controlador correspondiente.
 */

// Iniciar sesión para persistencia temporal entre peticiones
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtener acción solicitada (por defecto: index)
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Router simple
switch ($action) {

    case 'registro':
        // Registro de nuevos usuarios/lectores
        require_once 'controller/UsuarioController.php';
        $controller = new UsuarioController();
        $controller->registrar();
        break;

    case 'contacto':
        // Formulario de contacto
        require_once 'controller/ContactoController.php';
        $controller = new ContactoController();
        $controller->enviar();
        break;

    case 'agregar_articulo':
        // Procesar nuevo artículo desde formulario
        require_once 'controller/ArticuloController.php';
        $controller = new ArticuloController();
        $controller->agregar();
        break;

    case 'index':
    default:
        // Página principal con artículos
        require_once 'controller/ArticuloController.php';
        $controller = new ArticuloController();
        $controller->index();
        break;
}
?>
