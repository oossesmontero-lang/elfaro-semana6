<?php
require_once 'model/Articulo.php';

/**
 * Controlador de Artículos - Gestiona la lógica de noticias
 */
class ArticuloController {

    private $articulos;

    public function __construct() {
        // Inicializamos artículos de demostración (simula base de datos)
        $this->articulos = [
            1 => new Articulo(1, 
                'Huachipato se corona campeón del fútbol chileno 2026',
                'En una final épica disputada en el Estadio CAP, Huachipato logró su ansiado título tras vencer por 2-1 a su rival de turno. El equipo acerero demostró una temporada sólida que lo consolidó como el mejor del país. Los goles llegaron en los minutos 34 y 78, con celebraciones que quedarán para la historia del club.',
                'deportes',
                '2026-04-20',
                'https://picsum.photos/seed/huachipato/800/450'),
            2 => new Articulo(2,
                'Boom tecnológico en Talcahuano: nueva zona franca atrae inversiones',
                'El puerto de Talcahuano se consolida como el centro logístico más importante del sur de Chile. Con la inauguración de la nueva zona franca tecnológica, se espera la creación de más de 2.000 empleos directos en los próximos tres años. Empresas asiáticas y europeas ya muestran interés en instalarse.',
                'negocios',
                '2026-04-19',
                'https://picsum.photos/seed/talcahuano/800/450'),
            3 => new Articulo(3,
                'Descubren nueva especie marina en costas de la Región del Biobío',
                'Un equipo de biólogos marinos de la Universidad de Concepción logró identificar una nueva especie de molusco que habita los fondos rocosos de la bahía de Concepción. El hallazgo, publicado en una prestigiosa revista científica internacional, pone en valor la biodiversidad de nuestras costas.',
                'inicio',
                '2026-04-18',
                'https://picsum.photos/seed/molusco/800/450'),
            4 => new Articulo(4,
                'Feria gastronómica reúne a los mejores chefs de la zona',
                'Durante tres días, el Parque Bicentenario se transformó en un hervidero de sabores. Más de 40 food trucks y restaurantes locales ofrecieron propuestas que fusionan la cocina tradicional chilena con técnicas contemporáneas. El evento recibió a más de 15 mil visitantes.',
                'inicio',
                '2026-04-17',
                'https://picsum.photos/seed/gastronomia/800/450'),
            5 => new Articulo(5,
                'La selección chilena femenina clasifica al Mundial de fútbol',
                'Con un gol agónico en el minuto 92, La Roja Femenina aseguró su boleto al próximo Mundial. Las jugadoras celebraron con lágrimas en el campo mientras el país entero festejaba esta histórica clasificación que revive las ilusiones del fútbol nacional.',
                'deportes',
                '2026-04-16',
                'https://picsum.photos/seed/laroja/800/450'),
            6 => new Articulo(6,
                'Dólar baja y mercado bursátil celebra con alza histórica',
                'La moneda estadounidense registró una caída de $15 en la jornada de ayer, impulsando al IPSA a cerrar con una subida del 2.3%. Los analistas atribuyen el fenómeno a la estabilización política y a los buenos datos de exportación del último trimestre.',
                'negocios',
                '2026-04-15',
                'https://picsum.photos/seed/bolsa/800/450'),
        ];
    }

    /**
     * Acción por defecto: muestra el home con artículos
     */
    public function index() {
        $rowset = $this->articulos;
        $categoriaActiva = isset($_GET['cat']) ? $_GET['cat'] : 'todos';
        require 'view/index.php';
    }

    /**
     * Obtiene artículos filtrados por categoría
     */
    public function getPorCategoria($categoria) {
        if ($categoria === 'todos') {
            return $this->articulos;
        }
        return array_filter($this->articulos, function($art) use ($categoria) {
            return $art->getCategoria() === $categoria;
        });
    }

    /**
     * Cuenta artículos por categoría (para los contadores del hero)
     */
    public function contarPorCategoria($categoria) {
        if ($categoria === 'inicio') {
            return count(array_filter($this->articulos, function($a) {
                return $a->getCategoria() === 'inicio';
            }));
        }
        return count(array_filter($this->articulos, function($a) use ($categoria) {
            return $a->getCategoria() === $categoria;
        }));
    }

    /**
     * Agrega un nuevo artículo desde el formulario
     */
    public function agregar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = htmlspecialchars(trim($_POST['titulo'] ?? ''));
            $descripcion = htmlspecialchars(trim($_POST['descripcion'] ?? ''));
            $categoria = htmlspecialchars(trim($_POST['categoria'] ?? 'inicio'));

            if (!empty($titulo) && !empty($descripcion)) {
                $nuevoId = max(array_keys($this->articulos)) + 1;
                $nuevoArticulo = new Articulo(
                    $nuevoId,
                    $titulo,
                    $descripcion,
                    $categoria,
                    date('Y-m-d'),
                    'https://picsum.photos/seed/' . $nuevoId . '/800/450'
                );
                $this->articulos[$nuevoId] = $nuevoArticulo;

                // Guardamos en sesión para simular persistencia
                $_SESSION['articulos_extra'][$nuevoId] = [
                    'id' => $nuevoId,
                    'titulo' => $titulo,
                    'descripcion' => $descripcion,
                    'categoria' => $categoria,
                    'fecha' => date('Y-m-d')
                ];
            }
        }
        header('Location: index.php');
        exit;
    }

    /**
     * Obtiene el artículo destacado (el más reciente)
     */
    public function getDestacado() {
        if (!empty($this->articulos)) {
            return reset($this->articulos);
        }
        return null;
    }

    /**
     * Obtiene artículos secundarios (todos excepto el primero)
     */
    public function getSecundarios() {
        if (count($this->articulos) <= 1) {
            return [];
        }
        return array_slice($this->articulos, 1, null, true);
    }
}
?>
