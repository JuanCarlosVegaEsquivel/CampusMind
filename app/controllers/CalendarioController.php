<?php
require_once '../app/core/Controller.php';

// Estudiante: calendario académico (exámenes y entregas)
class CalendarioController extends Controller {
    private $eventoModel;
    private $tipos = ['examen', 'entrega', 'otro'];

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'estudiante') {
            $this->redirect('/auth/index');
        }
        $this->eventoModel = $this->model('Evento');
    }

    public function index() {
        $this->view('../../Modulo Estudiante/calendario/calendario', ['titulo' => 'Calendario académico', 'pagina' => 'calendario', 'css' => 'Modulo Estudiante/calendario/css/calendario.css']);
    }


    public function apiList() {
        header('Content-Type: application/json');

        $cuatrimestreModel = $this->model('Cuatrimestre');
        $cuatrimestre = $cuatrimestreModel->getActual();

        echo json_encode([
            'eventos' => $this->eventoModel->getByUsuario($_SESSION['user_id']),
            'cuatrimestre' => $cuatrimestre,
            'evaluaciones' => $cuatrimestre ? $cuatrimestreModel->getEvaluaciones($cuatrimestre['id']) : []
        ]);
    }

    // Crea un evento nuevo o, si viene un id, edita uno del estudiante
    public function apiStore() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $titulo = trim($data['titulo'] ?? '');
        $curso = trim($data['curso'] ?? '');
        $tipo = $data['tipo'] ?? '';
        $fecha = $data['fecha'] ?? '';
        $descripcion = trim($data['descripcion'] ?? '');

        if($titulo === '' || $fecha === ''){
            echo json_encode(['success' => false, 'message' => 'El título y la fecha son requeridos']);
            return;
        }

        if(mb_strlen($titulo) > 100 || mb_strlen($curso) > 80 || mb_strlen($descripcion) > 300){
            echo json_encode(['success' => false, 'message' => 'Alguno de los textos es muy largo']);
            return;
        }

        if(!in_array($tipo, $this->tipos)){
            echo json_encode(['success' => false, 'message' => 'Seleccione el tipo']);
            return;
        }

        $fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);
        if(!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha){
            echo json_encode(['success' => false, 'message' => 'La fecha no es válida']);
            return;
        }

        $evento = [
            'usuario_id' => $_SESSION['user_id'],
            'titulo' => $titulo,
            'curso' => $curso === '' ? null : $curso,
            'tipo' => $tipo,
            'fecha' => $fecha,
            'descripcion' => $descripcion === '' ? null : $descripcion
        ];

        if(!empty($data['id'])){
            if(!$this->buscarEvento($data['id'])){
                echo json_encode(['success' => false, 'message' => 'Evento no encontrado']);
                return;
            }
            $result = $this->eventoModel->update((int) $data['id'], $evento);
            $mensaje = 'Evento actualizado';
        } else {
            $result = $this->eventoModel->create($evento);
            $mensaje = 'Evento agregado al calendario';
        }

        if($result){
            echo json_encode(['success' => true, 'message' => $mensaje]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar el evento']);
        }
    }

    public function apiDelete($id) {
        header('Content-Type: application/json');

        if(!$this->buscarEvento($id)){
            echo json_encode(['success' => false, 'message' => 'Evento no encontrado']);
            return;
        }

        if($this->eventoModel->delete((int) $id)){
            echo json_encode(['success' => true, 'message' => 'Evento eliminado']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar el evento']);
        }
    }

    // Solo devuelve el evento si es del estudiante que inició sesión
    private function buscarEvento($id) {
        $evento = $this->eventoModel->getById((int) $id);
        if(!$evento || $evento['usuario_id'] != $_SESSION['user_id']){
            return null;
        }
        return $evento;
    }
}
