<?php
require_once '../app/core/Controller.php';

class AgendaController extends Controller {
    private $profesional;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'profesional') {
            $this->redirect('/auth/index');
        }
        $this->profesional = $this->model('Profesional')->getByUsuarioId($_SESSION['user_id']);
    }

    public function index() {
        $this->view('../../Modulo Profesional/agenda/agenda', ['titulo' => 'Agenda de citas', 'pagina' => 'agenda', 'css' => 'Modulo Profesional/agenda/css/agenda.css']);
    }


    // $semanas: 0 = esta semana, -1 = la anterior, 1 = la siguiente
    public function apiSemana($semanas = 0) {
        header('Content-Type: application/json');
        $profesionalId = $this->profesional['id'];
        $citaModel = $this->model('Cita');

        $lunes = $citaModel->getLunes((int) $semanas);
        $dias = [];
        for ($i = 0; $i < 5; $i++) {
            $dias[] = date('Y-m-d', strtotime("$lunes +$i day"));
        }

        $cuatrimestre = $this->model('Cuatrimestre')->getActual();

        echo json_encode([
            'success' => true,
            'data' => [
                'lunes' => $lunes,
                'dias' => $dias,
                'semana' => $cuatrimestre ? (int) $cuatrimestre['semana'] : null,
                'citas' => $citaModel->getSemana($profesionalId, $lunes),
                'bloqueos' => $this->model('Bloqueo')->getSemana($profesionalId, $lunes),
                'horario' => $this->horario()
            ]
        ]);
    }

    public function apiHorario() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $horario = [
            'hora_inicio' => $data['hora_inicio'] ?? '',
            'hora_fin' => $data['hora_fin'] ?? '',
            'almuerzo_inicio' => $data['almuerzo_inicio'] ?? '',
            'almuerzo_fin' => $data['almuerzo_fin'] ?? '',
            'duracion_cita' => (int) ($data['duracion_cita'] ?? 0),
            'modalidad' => $data['modalidad'] ?? ''
        ];

        if(empty($horario['hora_inicio']) || empty($horario['hora_fin']) || empty($horario['almuerzo_inicio']) || empty($horario['almuerzo_fin'])){
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            return;
        }

        if($horario['hora_inicio'] >= $horario['hora_fin']){
            echo json_encode(['success' => false, 'message' => 'La hora de salida debe ser después de la de entrada']);
            return;
        }

        if($horario['almuerzo_inicio'] >= $horario['almuerzo_fin'] || $horario['almuerzo_inicio'] < $horario['hora_inicio'] || $horario['almuerzo_fin'] > $horario['hora_fin']){
            echo json_encode(['success' => false, 'message' => 'El almuerzo debe quedar dentro del horario']);
            return;
        }

        if($horario['duracion_cita'] < 15 || $horario['duracion_cita'] > 120){
            echo json_encode(['success' => false, 'message' => 'La duración de cada cita debe estar entre 15 y 120 minutos']);
            return;
        }

        if(!in_array($horario['modalidad'], ['presencial', 'virtual', 'ambas'])){
            echo json_encode(['success' => false, 'message' => 'Seleccione la modalidad']);
            return;
        }

        $result = $this->model('Profesional')->updateHorario($this->profesional['id'], $horario);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Horario actualizado']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el horario']);
        }
    }

    public function apiBloqueo() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $bloqueo = [
            'profesional_id' => $this->profesional['id'],
            'fecha' => $data['fecha'] ?? '',
            'hora_inicio' => $data['hora_inicio'] ?? '',
            'hora_fin' => $data['hora_fin'] ?? '',
            'motivo' => trim($data['motivo'] ?? '') ?: null
        ];

        if(empty($bloqueo['fecha']) || empty($bloqueo['hora_inicio']) || empty($bloqueo['hora_fin'])){
            echo json_encode(['success' => false, 'message' => 'La fecha y las horas son requeridas']);
            return;
        }

        if(date('N', strtotime($bloqueo['fecha'])) > 5){
            echo json_encode(['success' => false, 'message' => 'Solo se atiende de lunes a viernes']);
            return;
        }

        if($bloqueo['motivo'] && mb_strlen($bloqueo['motivo']) > 100){
            echo json_encode(['success' => false, 'message' => 'El motivo no puede tener más de 100 caracteres']);
            return;
        }

        if($bloqueo['hora_inicio'] >= $bloqueo['hora_fin']){
            echo json_encode(['success' => false, 'message' => 'La hora final debe ser después de la inicial']);
            return;
        }

        if(!$this->model('Cita')->esFutura($bloqueo['fecha'] . ' ' . $bloqueo['hora_fin'])){
            echo json_encode(['success' => false, 'message' => 'No se puede bloquear un horario que ya pasó']);
            return;
        }

        // No se bloquea encima de citas: primero hay que moverlas o cancelarlas
        $duracion = (int) $this->horario()['duracion_cita'];
        if($this->model('Cita')->hayCitasEntre($this->profesional['id'], $bloqueo['fecha'] . ' ' . $bloqueo['hora_inicio'], $bloqueo['fecha'] . ' ' . $bloqueo['hora_fin'], $duracion)){
            echo json_encode(['success' => false, 'message' => 'Ya tiene citas o solicitudes en ese horario. Muévalas o cancélelas antes de bloquearlo']);
            return;
        }

        $result = $this->model('Bloqueo')->create($bloqueo);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Horario bloqueado']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al bloquear el horario']);
        }
    }

    private function horario() {
        $profesional = $this->model('Profesional')->getById($this->profesional['id']);
        return [
            'hora_inicio' => $profesional['hora_inicio'],
            'hora_fin' => $profesional['hora_fin'],
            'almuerzo_inicio' => $profesional['almuerzo_inicio'],
            'almuerzo_fin' => $profesional['almuerzo_fin'],
            'duracion_cita' => (int) $profesional['duracion_cita'],
            'modalidad' => $profesional['modalidad']
        ];
    }
}
