<?php
require_once '../app/core/Controller.php';

// Estudiante: recursos de autocuidado y el detalle de cada uno
class AutocuidadoController extends Controller {
    private $recursoModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'estudiante') {
            $this->redirect('/auth/index');
        }
        $this->recursoModel = $this->model('Recurso');
    }

    public function index() {
        $this->view('../../Modulo Estudiante/recursos/recursos', ['titulo' => 'Recursos de autocuidado', 'pagina' => 'recursos', 'css' => 'Modulo Estudiante/recursos/css/recursos.css']);
    }

    public function detalle($id = null) {
        if (!$this->buscarRecurso($id)) {
            $this->redirect('/autocuidado/index');
        }
        $this->view('../../Modulo Estudiante/detalle-recurso/detalle-recurso', ['titulo' => 'Detalle del recurso', 'pagina' => 'recursos', 'css' => 'Modulo Estudiante/detalle-recurso/css/detalle-recurso.css', 'id' => (int) $id, 'volver' => ['texto' => 'Autocuidado', 'url' => '/autocuidado/index']]);
    }


    public function apiList() {
        header('Content-Type: application/json');
        echo json_encode([
            'recursos' => $this->recursoModel->getPublicados($_SESSION['user_id']),
            'categorias' => $this->model('Categoria')->getAll()
        ]);
    }

    public function apiDetalle($id) {
        header('Content-Type: application/json');

        $recurso = $this->buscarRecurso($id);
        if(!$recurso){
            echo json_encode(['success' => false, 'message' => 'Recurso no encontrado']);
            return;
        }

        $this->recursoModel->sumarConsulta($recurso['id']);
        $recurso['favorito'] = $this->model('Favorito')->existe($_SESSION['user_id'], $recurso['id']);

        // Otros recursos de la misma categoría para seguir leyendo
        $relacionados = array_values(array_filter($this->recursoModel->getPublicados($_SESSION['user_id']), function ($otro) use ($recurso) {
            return $otro['categoria_id'] == $recurso['categoria_id'] && $otro['id'] != $recurso['id'];
        }));

        unset($recurso['usuario_id']);

        echo json_encode(['success' => true, 'data' => ['recurso' => $recurso, 'relacionados' => array_slice($relacionados, 0, 3)]]);
    }

    // Agrega o quita el recurso de favoritos
    public function apiFavorito($id) {
        header('Content-Type: application/json');

        $recurso = $this->buscarRecurso($id);
        if(!$recurso){
            echo json_encode(['success' => false, 'message' => 'Recurso no encontrado']);
            return;
        }

        $favoritoModel = $this->model('Favorito');
        if($favoritoModel->existe($_SESSION['user_id'], $recurso['id'])){
            $result = $favoritoModel->delete($_SESSION['user_id'], $recurso['id']);
            $favorito = false;
        } else {
            $result = $favoritoModel->create($_SESSION['user_id'], $recurso['id']);
            $favorito = true;
        }

        if($result){
            echo json_encode(['success' => true, 'favorito' => $favorito, 'message' => $favorito ? 'Guardado en favoritos' : 'Quitado de favoritos']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar los favoritos']);
        }
    }

    // Los estudiantes solo ven los recursos publicados
    private function buscarRecurso($id) {
        $recurso = $this->recursoModel->getById((int) $id);
        if(!$recurso || !$recurso['publicado']){
            return null;
        }
        return $recurso;
    }
}
