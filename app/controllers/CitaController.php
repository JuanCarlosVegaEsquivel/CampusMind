<?php
require_once '../app/core/Controller.php';

// Acciones del profesional sobre sus citas (se usan desde Mi jornada, Agenda y Detalle del estudiante)
class CitaController extends Controller {
    private $profesional;
    private $citaModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'profesional') {
            $this->redirect('/auth/index');
        }
        $this->profesional = $this->model('Profesional')->getByUsuarioId($_SESSION['user_id']);
        $this->citaModel = $this->model('Cita');
    }

    public function index() {
        $this->redirect('/jornada/index');
    }

    public function apiPendientes() {
        header('Content-Type: application/json');
        echo json_encode(['total' => $this->citaModel->contarPendientes($this->profesional['id'])]);
    }

    public function apiSolicitudes() {
        header('Content-Type: application/json');
        $solicitudes = $this->citaModel->getSolicitudes($this->profesional['id']);
        echo json_encode($solicitudes);
    }

    public function apiAceptar($id) {
        header('Content-Type: application/json');

        $cita = $this->buscarCita($id);
        if(!$cita || !in_array($cita['estado'], ['pendiente', 'reprogramar'])){
            echo json_encode(['success' => false, 'message' => 'La solicitud ya no está disponible']);
            return;
        }

        $result = $this->citaModel->aceptar($id);

        // Si es la primera cita con este estudiante, empieza su seguimiento
        $seguimientoModel = $this->model('Seguimiento');
        if($result && !$seguimientoModel->getByEstudianteYProfesional($cita['estudiante_id'], $this->profesional['id'])){
            $seguimientoModel->create($cita['estudiante_id'], $this->profesional['id']);
        }

        if($result){
            echo json_encode(['success' => true, 'message' => 'Cita confirmada']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al confirmar la cita']);
        }
    }

    public function apiRechazar($id) {
        header('Content-Type: application/json');

        $cita = $this->buscarCita($id);
        if(!$cita || !in_array($cita['estado'], ['pendiente', 'reprogramar'])){
            echo json_encode(['success' => false, 'message' => 'La solicitud ya no está disponible']);
            return;
        }

        $result = $this->citaModel->rechazar($id);

        if($result){
            $mensaje = $cita['estado'] == 'reprogramar' ? 'Se mantiene la hora original' : 'Solicitud rechazada';
            echo json_encode(['success' => true, 'message' => $mensaje]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al rechazar la solicitud']);
        }
    }

    public function apiAtendida($id) {
        header('Content-Type: application/json');

        $cita = $this->buscarCita($id);
        if(!$cita || $cita['estado'] != 'confirmada'){
            echo json_encode(['success' => false, 'message' => 'La cita no se puede marcar como atendida']);
            return;
        }

        if($this->citaModel->esFutura($cita['fecha_hora'])){
            echo json_encode(['success' => false, 'message' => 'La cita todavía no ha empezado']);
            return;
        }

        $result = $this->citaModel->marcarAtendida($id);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Cita marcada como atendida']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar la cita']);
        }
    }

    // El profesional agenda una cita con un estudiante que ya está en seguimiento
    public function apiStore() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        if(empty($data['seguimiento_id']) || empty($data['fecha']) || empty($data['hora']) || empty($data['modalidad'])){
            echo json_encode(['success' => false, 'message' => 'Estudiante, fecha, hora y modalidad son requeridos']);
            return;
        }

        $seguimiento = $this->model('Seguimiento')->getById($data['seguimiento_id']);
        if(!$seguimiento || $seguimiento['profesional_id'] != $this->profesional['id']){
            echo json_encode(['success' => false, 'message' => 'Estudiante no encontrado']);
            return;
        }

        if(!in_array($data['modalidad'], ['presencial', 'virtual'])){
            echo json_encode(['success' => false, 'message' => 'Seleccione la modalidad']);
            return;
        }

        $hora = substr($data['hora'], 0, 5) . ':00';
        $fechaHora = $data['fecha'] . ' ' . $hora;

        $error = $this->validarHorario($data['fecha'], $hora, $fechaHora);
        if($error){
            echo json_encode(['success' => false, 'message' => $error]);
            return;
        }

        $result = $this->citaModel->create([
            'estudiante_id' => $seguimiento['estudiante_id'],
            'profesional_id' => $this->profesional['id'],
            'fecha_hora' => $fechaHora,
            'modalidad' => $data['modalidad'],
            'lugar' => trim($data['lugar'] ?? '') ?: null,
            'motivo' => trim($data['motivo'] ?? '') ?: null
        ]);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Cita agendada']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al agendar la cita']);
        }
    }

    // Solo devuelve la cita si es de este profesional
    private function buscarCita($id) {
        $cita = $this->citaModel->getById($id);
        if(!$cita || $cita['profesional_id'] != $this->profesional['id']){
            return null;
        }
        return $cita;
    }

    private function validarHorario($fecha, $hora, $fechaHora) {
        $diaSemana = date('N', strtotime($fecha));
        if($diaSemana > 5){
            return 'Las citas son de lunes a viernes';
        }

        if(!$this->citaModel->esFutura($fechaHora)){
            return 'La fecha y la hora deben ser en el futuro';
        }

        $profesional = $this->model('Profesional')->getById($this->profesional['id']);
        if($hora < $profesional['hora_inicio'] || $hora >= $profesional['hora_fin']){
            return 'La hora está fuera de su horario de atención';
        }

        if($hora >= $profesional['almuerzo_inicio'] && $hora < $profesional['almuerzo_fin']){
            return 'La hora cae en su almuerzo';
        }

        if($this->model('Bloqueo')->estaBloqueado($this->profesional['id'], $fecha, $hora)){
            return 'Ese horario está bloqueado';
        }

        if($this->citaModel->existeEnHorario($this->profesional['id'], $fechaHora)){
            return 'Ya tiene una cita a esa hora';
        }

        return null;
    }
}
