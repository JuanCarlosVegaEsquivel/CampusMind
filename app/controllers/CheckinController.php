<?php
require_once '../app/core/Controller.php';

// Estudiante: check-in diario de ánimo y estrés
class CheckinController extends Controller {
    private $checkinModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'estudiante') {
            $this->redirect('/auth/index');
        }
        $this->checkinModel = $this->model('Checkin');
    }

    public function index() {
        $this->view('../../Modulo Estudiante/checkin/checkin', ['titulo' => 'Check-in diario', 'pagina' => 'checkin', 'css' => 'Modulo Estudiante/checkin/css/checkin.css']);
    }


    public function apiHoy() {
        header('Content-Type: application/json');
        echo json_encode([
            'hoy' => $this->checkinModel->getHoy($_SESSION['user_id']),
            'historial' => $this->checkinModel->getHistorial($_SESSION['user_id'], 10),
            'racha' => $this->checkinModel->getRacha($_SESSION['user_id'])
        ]);
    }

    public function apiStore() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $animo = (int) ($data['animo'] ?? 0);
        $estres = (int) ($data['estres'] ?? 0);
        $nota = trim($data['nota'] ?? '');

        if($animo < 1 || $animo > 5){
            echo json_encode(['success' => false, 'message' => 'Elija cómo se siente hoy']);
            return;
        }

        if($estres < 1 || $estres > 5){
            echo json_encode(['success' => false, 'message' => 'Elija su nivel de estrés']);
            return;
        }

        if(mb_strlen($nota) > 500){
            echo json_encode(['success' => false, 'message' => 'La nota puede tener hasta 500 caracteres']);
            return;
        }

        $yaExistia = $this->checkinModel->getHoy($_SESSION['user_id']);
        $result = $this->checkinModel->guardarHoy($_SESSION['user_id'], $animo, $estres, $nota === '' ? null : $nota);

        if($result){
            echo json_encode(['success' => true, 'message' => $yaExistia ? 'Registro de hoy actualizado' : 'Registro de hoy guardado']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar el registro']);
        }
    }
}
