<?php
require_once 'model/Usuario.php';

/**
 * Controlador de Usuarios - Gestiona registro de lectores
 */
class UsuarioController {

    /**
     * Muestra el formulario de registro o procesa los datos enviados
     */
    public function registrar() {
        $errores = [];
        $exito = false;
        $usuario = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Recibir y sanitizar datos
            $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
            $apellido = htmlspecialchars(trim($_POST['apellido'] ?? ''));
            $email = htmlspecialchars(trim($_POST['email'] ?? ''));
            $password = htmlspecialchars(trim($_POST['password'] ?? ''));
            $localidad = htmlspecialchars(trim($_POST['localidad'] ?? ''));

            // Crear objeto Usuario
            $usuario = new Usuario($nombre, $apellido, $email, $password, $localidad);

            // Validar
            if ($usuario->esValido()) {
                $exito = true;
                // En una versión con base de datos, aquí se guardaría
                // Por ahora simulamos el éxito del registro

                // Guardamos en sesión para demostrar persistencia temporal
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['usuario_registrado'] = [
                    'nombre' => $usuario->getNombre(),
                    'apellido' => $usuario->getApellido(),
                    'email' => $usuario->getEmail(),
                    'fecha' => $usuario->getFechaRegistro()
                ];
            } else {
                $errores = $usuario->getErrores();
            }
        }

        // Cargar vista correspondiente
        if ($exito) {
            require 'view/registro_exitoso.php';
        } else {
            require 'view/registro.php';
        }
    }
}
?>
