<?php
/**
 * Clase Articulo - Modelo de datos para noticias del sitio El Faro
 */
class Articulo {
    // Atributos privados (encapsulamiento)
    private $id;
    private $titulo;
    private $descripcion;
    private $categoria;
    private $fecha;
    private $imagen;

    /**
     * Constructor: inicializa un artículo con sus datos esenciales
     */
    public function __construct($id, $titulo, $descripcion, $categoria, $fecha, $imagen = null) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->categoria = $categoria;
        $this->fecha = $fecha;
        $this->imagen = $imagen ?? 'https://picsum.photos/seed/' . $id . '/800/600';
    }

    // Métodos GET para acceder a los atributos
    public function getId() {
        return $this->id;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getDescripcion() {
        return $this->descripcion;
    }

    public function getCategoria() {
        return $this->categoria;
    }

    public function getFecha() {
        return $this->fecha;
    }

    public function getImagen() {
        return $this->imagen;
    }

    // Métodos SET para modificar valores
    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }

    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion;
    }

    public function setCategoria($categoria) {
        $this->categoria = $categoria;
    }

    /**
     * Obtiene un resumen corto de la descripción
     */
    public function getResumen($longitud = 120) {
        if (strlen($this->descripcion) > $longitud) {
            return substr($this->descripcion, 0, $longitud) . '...';
        }
        return $this->descripcion;
    }

    /**
     * Devuelve la clase de color según categoría (para Bulma)
     */
    public function getColorCategoria() {
        $colores = [
            'inicio' => 'is-primary',
            'deportes' => 'is-success',
            'negocios' => 'is-info'
        ];
        return $colores[$this->categoria] ?? 'is-light';
    }

    /**
     * Devuelve el icono Font Awesome según categoría
     */
    public function getIconoCategoria() {
        $iconos = [
            'inicio' => 'fa-home',
            'deportes' => 'fa-futbol',
            'negocios' => 'fa-briefcase'
        ];
        return $iconos[$this->categoria] ?? 'fa-newspaper';
    }
}
?>
