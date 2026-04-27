<?php
/**
 * Clase Usuario - Entidad lector/suscriptor del sitio El Faro
 */
class Usuario {
    // Atributos privados
    private $id;
    private $nombre;
    private $apellido;
    private $email;
    private $password;
    private $fechaRegistro;
    private $localidad;

    /**
     * Constructor con datos esenciales de registro
     */
    public function __construct($nombre, $apellido, $email, $password, $localidad = '') {
        $this->id = time(); // ID temporal basado en timestamp
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
        $this->password = $password; // En producción usar password_hash()
        $this->fechaRegistro = date('Y-m-d H:i:s');
        $this->localidad = $localidad;
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getApellido() {
        return $this->apellido;
    }

    public function getNombreCompleto() {
        return $this->nombre . ' ' . $this->apellido;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getFechaRegistro() {
        return $this->fechaRegistro;
    }

    public function getLocalidad() {
        return $this->localidad;
    }

    // Setters
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function setApellido($apellido) {
        $this->apellido = $apellido;
    }

    public function setLocalidad($localidad) {
        $this->localidad = $localidad;
    }

    /**
     * Valida que el email tenga formato correcto
     */
    public function validarEmail() {
        return filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Valida que la contraseña tenga al menos 6 caracteres
     */
    public function validarPassword() {
        return strlen($this->password) >= 6;
    }

    /**
     * Valida que el nombre tenga al menos 2 caracteres
     */
    public function validarNombre() {
        return strlen(trim($this->nombre)) >= 2 && strlen(trim($this->apellido)) >= 2;
    }

    /**
     * Verifica si todos los datos del registro son válidos
     */
    public function esValido() {
        return $this->validarNombre() && $this->validarEmail() && $this->validarPassword();
    }

    /**
     * Obtiene mensajes de error específicos según validación
     */
    public function getErrores() {
        $errores = [];
        if (!$this->validarNombre()) {
            $errores[] = "El nombre y apellido deben tener al menos 2 caracteres.";
        }
        if (!$this->validarEmail()) {
            $errores[] = "El correo electrónico no tiene un formato válido.";
        }
        if (!$this->validarPassword()) {
            $errores[] = "La contraseña debe tener al menos 6 caracteres.";
        }
        return $errores;
    }
}
?>
