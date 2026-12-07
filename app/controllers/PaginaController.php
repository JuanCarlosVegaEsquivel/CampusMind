<?php
require_once '../app/core/Controller.php';

// Pantallas públicas y generales que no necesitan iniciar sesión
class PaginaController extends Controller {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index() {
        $this->inicio();
    }

    public function inicio() {
        $this->mostrar('inicio/inicio', 'Inicio', 'inicio', 'inicio');
    }

    public function ayuda() {
        $this->mostrar('ayuda-crisis/ayuda-crisis', 'Ayuda en crisis', 'ayuda', 'ayuda-crisis');
    }

    public function privacidad() {
        $this->mostrar('privacidad-terminos/privacidad-terminos', 'Privacidad y términos', 'privacidad', 'privacidad-terminos');
    }

    // Página no encontrada (404) o acceso denegado (403)
    public function error($tipo = 'noEncontrada') {
        $denegado = $tipo === 'denegado';
        http_response_code($denegado ? 403 : 404);

        $this->view('../../Pantallas publicas y generales/error-404/error-404', [
            'titulo' => $denegado ? 'Acceso denegado' : 'Página no encontrada',
            'pagina' => '',
            'css' => 'Pantallas publicas y generales/error-404/css/error-404.css',
            'denegado' => $denegado
        ]);
    }

    private function mostrar($vista, $titulo, $pagina, $carpeta) {
        $this->view('../../Pantallas publicas y generales/' . $vista, [
            'titulo' => $titulo,
            'pagina' => $pagina,
            'css' => 'Pantallas publicas y generales/' . $carpeta . '/css/' . $carpeta . '.css',
            'js' => 'Pantallas publicas y generales/' . $carpeta . '/js/' . $carpeta . '.js'
        ]);
    }
}
