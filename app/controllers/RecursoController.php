<?php
require_once '../app/core/Controller.php';

class RecursoController extends Controller {
    private $recursoModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'administrador') {
            $this->redirect('/auth/index');
        }
        $this->recursoModel = $this->model('Recurso');
    }

    public function index() {
        $this->view('../../Modulo Administrador/recursos/recursos', ['titulo' => 'Recursos de autocuidado', 'pagina' => 'recursos', 'css' => 'Modulo Administrador/recursos/css/recursos.css']);
    }


    public function apiList() {
        header('Content-Type: application/json');
        $recursos = $this->recursoModel->getAll();
        echo json_encode($recursos);
    }

    public function apiCategorias() {
        header('Content-Type: application/json');
        $categorias = $this->model('Categoria')->getAll();
        echo json_encode($categorias);
    }

    public function apiStore() {
        header('Content-Type: application/json');
        $data = $this->limpiarDatos(json_decode(file_get_contents('php://input'), true));

        $error = $this->validar($data);
        if($error){
            echo json_encode(["success" => false, "message" => $error]);
            return;
        }

        $data['usuario_id'] = $_SESSION['user_id'];
        $result = $this->recursoModel->create($data);

        if($result){
            echo json_encode(['success' => true, 'message' => $data['publicado'] ? 'Recurso publicado' : 'Recurso guardado como borrador']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar el recurso']);
        }

    }

    public function apiShow($id) {
        header('Content-Type: application/json');
        $recurso = $this->recursoModel->getById($id);
        if($recurso) {
            echo json_encode(['success' => true, 'data' => $recurso]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Recurso no encontrado']);
        }
    }

    public function apiUpdate($id) {
        header('Content-Type: application/json');
        $data = $this->limpiarDatos(json_decode(file_get_contents('php://input'), true));

        if(!$this->recursoModel->getById($id)){
            echo json_encode(['success' => false, 'message' => 'Recurso no encontrado']);
            return;
        }

        $error = $this->validar($data);
        if($error){
            echo json_encode(["success" => false, "message" => $error]);
            return;
        }

        $result = $this->recursoModel->update($id, $data);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Recurso actualizado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el recurso']);
        }

    }

    private function limpiarDatos($data) {
        $limpio = [];
        foreach (['titulo', 'descripcion', 'contenido', 'url', 'formato'] as $campo) {
            $valor = trim($data[$campo] ?? '');
            $limpio[$campo] = $valor === '' ? null : $valor;
        }
        $limpio['categoria_id'] = (int) ($data['categoria_id'] ?? 0);
        $limpio['duracion'] = (int) ($data['duracion'] ?? 0);
        $limpio['publicado'] = !empty($data['publicado']) ? 1 : 0;
        return $limpio;
    }

    private function validar($data) {
        if(mb_strlen($data['titulo'] ?? '') < 3){
            return 'Escriba un título de al menos 3 letras';
        }

        if(!$this->model('Categoria')->getById($data['categoria_id'])){
            return 'Seleccione una categoría';
        }

        if(!in_array($data['formato'], ['articulo', 'audio', 'video', 'ejercicio'])){
            return 'Seleccione un formato';
        }

        if($data['duracion'] < 1 || $data['duracion'] > 120){
            return 'La duración debe estar entre 1 y 120 minutos';
        }

        if(empty($data['descripcion'])){
            return 'Escriba una descripción corta';
        }

        if(!empty($data['url']) && !filter_var($data['url'], FILTER_VALIDATE_URL)){
            return 'El enlace no es válido';
        }

        // Un recurso publicado tiene que traer algo para el estudiante: el contenido o un enlace
        if($data['publicado'] && empty($data['contenido']) && empty($data['url'])){
            return 'Para publicarlo, escriba el contenido o agregue un enlace. Si todavía no lo tiene, guárdelo como borrador';
        }

        return null;
    }
}
