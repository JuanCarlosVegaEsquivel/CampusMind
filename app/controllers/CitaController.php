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

    // El profesional cambia la hora de una cita confirmada (queda confirmada a la nueva hora)
    public function apiMover($id) {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $cita = $this->buscarCita($id);
        if(!$cita || !in_array($cita['estado'], ['confirmada', 'reprogramar']) || !$this->citaModel->esFutura($cita['fecha_hora'])){
            echo json_encode(['success' => false, 'message' => 'Esta cita ya no se puede mover']);
            return;
        }

        $fecha = $data['fecha'] ?? '';
        $hora = substr($data['hora'] ?? '', 0, 5) . ':00';
        $fechaHora = $fecha . ' ' . $hora;

        if($fechaHora == $cita['fecha_hora']){
            echo json_encode(['success' => false, 'message' => 'Elija una fecha u hora distinta a la actual']);
            return;
        }

        $error = $this->validarHorario($fecha, $hora, $fechaHora, $cita['id']);
        if($error){
            echo json_encode(['success' => false, 'message' => $error]);
            return;
        }

        if($this->citaModel->mover($cita['id'], $fechaHora)){
            echo json_encode(['success' => true, 'message' => 'Se cambió la hora de la cita']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al mover la cita']);
        }
    }

    public function apiCancelar($id) {
        header('Content-Type: application/json');

        $cita = $this->buscarCita($id);
        if(!$cita || !in_array($cita['estado'], ['confirmada', 'reprogramar']) || !$this->citaModel->esFutura($cita['fecha_hora'])){
            echo json_encode(['success' => false, 'message' => 'Esta cita ya no se puede cancelar']);
            return;
        }

        if($this->citaModel->cancelar($cita['id'])){
            echo json_encode(['success' => true, 'message' => 'Cita cancelada']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al cancelar la cita']);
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

    // Revisa que la cita completa (de $hora hasta que termina) quepa en el horario.
    // $excluirId es la cita que se está moviendo, para que no choque consigo misma.
    private function validarHorario($fecha, $hora, $fechaHora, $excluirId = 0) {
        $fechaValida = DateTime::createFromFormat('Y-m-d H:i:s', $fechaHora);
        if(!$fechaValida || $fechaValida->format('Y-m-d H:i:s') !== $fechaHora){
            return 'Elija una fecha y una hora';
        }

        if($fechaValida->format('N') > 5){
            return 'Las citas son de lunes a viernes';
        }

        if(!$this->citaModel->esFutura($fechaHora)){
            return 'La fecha y la hora deben ser en el futuro';
        }

        $profesional = $this->model('Profesional')->getById($this->profesional['id']);
        $duracion = (int) $profesional['duracion_cita'];
        $termina = (clone $fechaValida)->modify('+' . $duracion . ' minutes');

        if($termina->format('Y-m-d') != $fecha){
            return 'La cita termina fuera de su horario de atención';
        }
        $termina = $termina->format('H:i:s');

        if($hora < $profesional['hora_inicio'] || $termina > $profesional['hora_fin']){
            return 'La cita (de ' . $duracion . ' minutos) queda fuera de su horario de atención';
        }

        if($hora < $profesional['almuerzo_fin'] && $termina > $profesional['almuerzo_inicio']){
            return 'La cita se cruza con su almuerzo';
        }

        if($this->model('Bloqueo')->estaBloqueado($this->profesional['id'], $fecha, $hora, $termina)){
            return 'La cita se cruza con un horario bloqueado';
        }

        if($this->citaModel->chocaConOtra($this->profesional['id'], $fechaHora, $duracion, $excluirId)){
            return 'La cita se cruza con otra que ya tiene (cada cita dura ' . $duracion . ' minutos)';
        }

        return null;
    }
}
