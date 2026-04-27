<?php
require_once 'model/Contacto.php';

/**
 * Controlador de Contacto - Gestiona mensajes de visitantes
 */
class ContactoController {

    /**
     * Muestra formulario de contacto o procesa el envío
     */
    public function enviar() {
        $errores = [];
        $exito = false;
        $contacto = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Recibir y sanitizar datos del formulario
            $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
            $email = htmlspecialchars(trim($_POST['email'] ?? ''));
            $mensaje = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

            // Crear objeto Contacto
            $contacto = new Contacto($nombre, $email, $mensaje);

            // Validar
            if ($contacto->esValido()) {
                $exito = true;

                // Simulamos el envío/guardado
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['ultimo_contacto'] = [
                    'nombre' => $contacto->getNombre(),
                    'email' => $contacto->getEmail(),
                    'mensaje' => $contacto->getResumenMensaje(),
                    'fecha' => $contacto->getFecha()
                ];
            } else {
                $errores = $contacto->getErrores();
            }
        }

        // Cargar vista según resultado
        if ($exito) {
            require 'view/contacto_exitoso.php';
        } else {
            require 'view/contacto.php';
        }
    }
}
?>
