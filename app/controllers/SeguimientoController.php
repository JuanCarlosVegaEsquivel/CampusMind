<?php
require_once '../app/core/Controller.php';

class SeguimientoController extends Controller {
    private $profesional;
    private $seguimientoModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'profesional') {
            $this->redirect('/auth/index');
        }
        $this->profesional = $this->model('Profesional')->getByUsuarioId($_SESSION['user_id']);
        $this->seguimientoModel = $this->model('Seguimiento');
    }

    public function index() {
        $this->view('../../Modulo Profesional/seguimiento/seguimiento', ['titulo' => 'Estudiantes en seguimiento', 'pagina' => 'seguimiento', 'css' => 'Modulo Profesional/seguimiento/css/seguimiento.css']);
    }

    public function detalle($id = null) {
        if (!$this->buscarSeguimiento($id)) {
            $this->redirect('/seguimiento/index');
        }
        $this->view('../../Modulo Profesional/detalle-estudiante/detalle-estudiante', ['titulo' => 'Detalle del estudiante', 'pagina' => 'seguimiento', 'css' => 'Modulo Profesional/detalle-estudiante/css/detalle-estudiante.css', 'id' => (int) $id, 'volver' => ['texto' => 'Estudiantes en seguimiento', 'url' => '/seguimiento/index']]);
    }


    public function apiList() {
        header('Content-Type: application/json');
        $checkinModel = $this->model('Checkin');

        $seguimientos = [];
        foreach ($this->seguimientoModel->getByProfesional($this->profesional['id']) as $seguimiento) {
            // Solo se envía el ánimo si el estudiante decidió compartirlo
            $seguimiento['animo'] = $seguimiento['comparte_animo']
                ? $checkinModel->getUltimosDias($seguimiento['estudiante_id'], 7)
                : [];
            unset($seguimiento['estudiante_id']);
            $seguimientos[] = $seguimiento;
        }

        echo json_encode($seguimientos);
    }

    public function apiDetalle($id) {
        header('Content-Type: application/json');

        $seguimiento = $this->buscarSeguimiento($id);
        if(!$seguimiento){
            echo json_encode(['success' => false, 'message' => 'Estudiante no encontrado']);
            return;
        }

        $estudianteId = $seguimiento['estudiante_id'];
        $resumen = $this->model('Cita')->getResumenEstudiante($estudianteId, $this->profesional['id']);

        // Solo se envía lo que el estudiante decidió compartir
        $animo = [];
        $examenes = [];
        $eventos = [];
        if($seguimiento['comparte_animo']){
            $animo = $this->model('Checkin')->getUltimosDias($estudianteId, 14);
        }
        if($seguimiento['comparte_calendario']){
            $eventoModel = $this->model('Evento');
            $examenes = $eventoModel->getExamenesRecientes($estudianteId, 14);
            $eventos = $eventoModel->getProximos($estudianteId, 5);
        }

        unset($seguimiento['estudiante_id']);

        echo json_encode([
            'success' => true,
            'data' => [
                'seguimiento' => $seguimiento,
                'resumen' => $resumen,
                'animo' => $animo,
                'examenes' => $examenes,
                'eventos' => $eventos,
                'notas' => $this->model('Nota')->getBySeguimiento($id)
            ]
        ]);
    }

    public function apiNota($id) {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $texto = trim($data['texto'] ?? '');

        $seguimiento = $this->buscarSeguimiento($id);
        if(!$seguimiento){
            echo json_encode(['success' => false, 'message' => 'Estudiante no encontrado']);
            return;
        }

        if(mb_strlen($texto) < 10){
            echo json_encode(['success' => false, 'message' => 'Escriba al menos una oración para guardar la nota']);
            return;
        }

        // Si hoy tuvo cita con el estudiante, la nota queda ligada a esa sesión
        $cita = $this->model('Cita')->getDeHoyConEstudiante($seguimiento['estudiante_id'], $this->profesional['id']);
        $citaId = $cita ? $cita['id'] : null;

        $result = $this->model('Nota')->create($id, $citaId, $texto);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Nota guardada']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar la nota']);
        }
    }

    // Solo devuelve el seguimiento si es de este profesional
    private function buscarSeguimiento($id) {
        $seguimiento = $this->seguimientoModel->getById((int) $id);
        if(!$seguimiento || $seguimiento['profesional_id'] != $this->profesional['id']){
            return null;
        }
        return $seguimiento;
    }
}
