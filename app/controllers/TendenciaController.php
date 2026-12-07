<?php
require_once '../app/core/Controller.php';

// Estudiante: Mis tendencias (gráficos de su propio ánimo y estrés)
class TendenciaController extends Controller {

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'estudiante') {
            $this->redirect('/auth/index');
        }
    }

    public function index() {
        $this->view('../../Modulo Estudiante/tendencias/tendencias', ['titulo' => 'Mis tendencias', 'pagina' => 'tendencias', 'css' => 'Modulo Estudiante/tendencias/css/tendencias.css']);
    }


    public function apiDatos() {
        header('Content-Type: application/json');
        $id = $_SESSION['user_id'];
        $checkinModel = $this->model('Checkin');

        $cuatrimestre = $this->model('Cuatrimestre')->getActual();
        $semanas = [];
        $evaluaciones = [];
        if ($cuatrimestre) {
            $semanas = $checkinModel->getPromedioSemanalEstudiante($id, $cuatrimestre['fecha_inicio']);
            $evaluaciones = $this->model('Cuatrimestre')->getEvaluaciones($cuatrimestre['id']);
        }

        echo json_encode([
            'dias' => $checkinModel->getUltimosDias($id, 14),
            'examenes' => $this->model('Evento')->getExamenesRecientes($id, 14),
            'cuatrimestre' => $cuatrimestre,
            'semanas' => $semanas,
            'evaluaciones' => $evaluaciones
        ]);
    }
}
