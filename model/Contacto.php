<?php
/**
 * Clase Contacto - Mensaje enviado por visitantes del sitio
 */
class Contacto {
    // Atributos privados
    private $id;
    private $nombre;
    private $email;
    private $mensaje;
    private $fecha;

    /**
     * Constructor
     */
    public function __construct($nombre, $email, $mensaje) {
        $this->id = time();
        $this->nombre = $nombre;
        $this->email = $email;
        $this->mensaje = $mensaje;
        $this->fecha = date('Y-m-d H:i:s');
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getMensaje() {
        return $this->mensaje;
    }

    public function getFecha() {
        return $this->fecha;
    }

    // Setters
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setMensaje($mensaje) {
        $this->mensaje = $mensaje;
    }

    /**
     * Valida que todos los campos cumplan reglas básicas
     */
    public function esValido() {
        return strlen(trim($this->nombre)) >= 3 
            && filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false
            && strlen(trim($this->mensaje)) >= 10;
    }

    /**
     * Obtiene errores de validación específicos
     */
    public function getErrores() {
        $errores = [];
        if (strlen(trim($this->nombre)) < 3) {
            $errores[] = "El nombre debe tener al menos 3 caracteres.";
        }
        if (filter_var($this->email, FILTER_VALIDATE_EMAIL) === false) {
            $errores[] = "El correo electrónico no es válido.";
        }
        if (strlen(trim($this->mensaje)) < 10) {
            $errores[] = "El mensaje debe tener al menos 10 caracteres.";
        }
        return $errores;
    }

    /**
     * Devuelve un resumen del mensaje para previsualización
     */
    public function getResumenMensaje($longitud = 80) {
        if (strlen($this->mensaje) > $longitud) {
            return substr($this->mensaje, 0, $longitud) . '...';
        }
        return $this->mensaje;
    }
}
?>
