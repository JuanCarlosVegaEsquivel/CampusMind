<?php
require_once '../app/core/Controller.php';

// Estudiante: panel principal (la pantalla a la que entra después de iniciar sesión)
class EstudianteController extends Controller {

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'estudiante') {
            $this->redirect('/auth/index');
        }
    }

    public function index() {
        $this->view('../../Modulo Estudiante/panel/panel', ['titulo' => 'Inicio', 'pagina' => 'panel', 'css' => 'Modulo Estudiante/panel/css/panel.css']);
    }


    public function apiPanel() {
        header('Content-Type: application/json');
        $id = $_SESSION['user_id'];

        $checkinModel = $this->model('Checkin');
        $cuatrimestreModel = $this->model('Cuatrimestre');

        $cuatrimestre = $cuatrimestreModel->getActual();
        $parciales = $cuatrimestre ? $cuatrimestreModel->hayEvaluacionEstaSemana($cuatrimestre['id']) : false;

        // Recursos sugeridos: primero los favoritos y luego los más consultados
        $recursos = $this->model('Recurso')->getPublicados($id);
        usort($recursos, function ($a, $b) {
            return $b['favorito'] - $a['favorito'];
        });

        echo json_encode([
            'hoy' => $checkinModel->getHoy($id),
            'animo' => $checkinModel->getUltimosDias($id, 7),
            'racha' => $checkinModel->getRacha($id),
            'cita' => $this->model('Cita')->getProximaEstudiante($id),
            'eventos' => $this->model('Evento')->getProximos($id, 4),
            'cuatrimestre' => $cuatrimestre,
            'parciales' => $parciales,
            'recursos' => array_slice($recursos, 0, 3)
        ]);
    }
}
