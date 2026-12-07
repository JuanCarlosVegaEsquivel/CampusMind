<?php
require_once '../app/core/Controller.php';

// Estudiante: Mis citas y Solicitar o reprogramar cita
class MiscitasController extends Controller {
    private $citaModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'estudiante') {
            $this->redirect('/auth/index');
        }
        $this->citaModel = $this->model('Cita');
    }

    public function index() {
        $this->view('../../Modulo Estudiante/mis-citas/mis-citas', ['titulo' => 'Mis citas', 'pagina' => 'citas', 'css' => 'Modulo Estudiante/mis-citas/css/mis-citas.css']);
    }

    // Misma pantalla para pedir una cita nueva o para pedir otra hora de una que ya tiene
    public function solicitar() {
        $this->view('../../Modulo Estudiante/solicitar-cita/solicitar-cita', ['titulo' => 'Solicitar cita', 'pagina' => 'citas', 'css' => 'Modulo Estudiante/solicitar-cita/css/solicitar-cita.css', 'cita' => null, 'volver' => ['texto' => 'Mis citas', 'url' => '/miscitas/index']]);
    }

    public function reprogramar($id = null) {
        $cita = $this->buscarCita($id);
        if (!$cita || !in_array($cita['estado'], ['pendiente', 'confirmada']) || !$this->citaModel->esFutura($cita['fecha_hora'])) {
            $this->redirect('/miscitas/index');
        }
        $this->view('../../Modulo Estudiante/solicitar-cita/solicitar-cita', ['titulo' => 'Reprogramar cita', 'pagina' => 'citas', 'css' => 'Modulo Estudiante/solicitar-cita/css/solicitar-cita.css', 'cita' => $cita, 'volver' => ['texto' => 'Mis citas', 'url' => '/miscitas/index']]);
    }


    public function apiList() {
        header('Content-Type: application/json');
        echo json_encode($this->citaModel->getByEstudiante($_SESSION['user_id']));
    }

    public function apiProfesionales() {
        header('Content-Type: application/json');
        echo json_encode($this->model('Profesional')->getDisponibles());
    }

    // Horas libres de un profesional en una fecha: /miscitas/apiHorarios/1/2026-12-09
    public function apiHorarios($profesionalId = null, $fecha = '') {
        header('Content-Type: application/json');

        $profesional = $this->buscarProfesional($profesionalId);
        if(!$profesional){
            echo json_encode(['success' => false, 'message' => 'Profesional no encontrado']);
            return;
        }

        $error = $this->validarFecha($fecha);
        if($error){
            echo json_encode(['success' => false, 'message' => $error, 'horas' => []]);
            return;
        }

        echo json_encode(['success' => true, 'horas' => $this->horasLibres($profesional, $fecha)]);
    }

    public function apiStore() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $profesional = $this->buscarProfesional($data['profesional_id'] ?? null);
        if(!$profesional){
            echo json_encode(['success' => false, 'message' => 'Elija un profesional']);
            return;
        }

        $fecha = $data['fecha'] ?? '';
        $hora = $data['hora'] ?? '';
        $modalidad = $data['modalidad'] ?? '';
        $motivo = trim($data['motivo'] ?? '');

        $error = $this->validarHora($profesional, $fecha, $hora);
        if($error){
            echo json_encode(['success' => false, 'message' => $error]);
            return;
        }

        if(!in_array($modalidad, ['presencial', 'virtual']) || ($profesional['modalidad'] != 'ambas' && $profesional['modalidad'] != $modalidad)){
            echo json_encode(['success' => false, 'message' => 'Elija una modalidad que ofrezca el profesional']);
            return;
        }

        if(mb_strlen($motivo) < 5){
            echo json_encode(['success' => false, 'message' => 'Cuéntele brevemente al profesional el motivo de la cita']);
            return;
        }

        if(mb_strlen($motivo) > 300){
            echo json_encode(['success' => false, 'message' => 'El motivo puede tener hasta 300 caracteres']);
            return;
        }

        $result = $this->citaModel->createSolicitud([
            'estudiante_id' => $_SESSION['user_id'],
            'profesional_id' => $profesional['id'],
            'fecha_hora' => $fecha . ' ' . $hora . ':00',
            'modalidad' => $modalidad,
            'motivo' => $motivo
        ]);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Solicitud enviada. El profesional le confirmará la cita']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al enviar la solicitud']);
        }
    }

    public function apiReprogramar($id) {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $cita = $this->buscarCita($id);
        if(!$cita || !in_array($cita['estado'], ['pendiente', 'confirmada']) || !$this->citaModel->esFutura($cita['fecha_hora'])){
            echo json_encode(['success' => false, 'message' => 'Esta cita ya no se puede reprogramar']);
            return;
        }

        $profesional = $this->buscarProfesional($cita['profesional_id']);
        $fecha = $data['fecha'] ?? '';
        $hora = $data['hora'] ?? '';

        $error = $this->validarHora($profesional, $fecha, $hora);
        if($error){
            echo json_encode(['success' => false, 'message' => $error]);
            return;
        }

        $result = $this->citaModel->proponerCambio($cita['id'], $fecha . ' ' . $hora . ':00');

        if($result){
            $mensaje = $cita['estado'] == 'pendiente'
                ? 'Se cambió la hora de su solicitud'
                : 'Se envió la nueva hora. El profesional debe aceptarla';
            echo json_encode(['success' => true, 'message' => $mensaje]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al reprogramar la cita']);
        }
    }

    public function apiCancelar($id) {
        header('Content-Type: application/json');

        $cita = $this->buscarCita($id);
        if(!$cita || !in_array($cita['estado'], ['pendiente', 'confirmada', 'reprogramar']) || !$this->citaModel->esFutura($cita['fecha_hora'])){
            echo json_encode(['success' => false, 'message' => 'Esta cita ya no se puede cancelar']);
            return;
        }

        if($this->citaModel->cancelar($cita['id'])){
            echo json_encode(['success' => true, 'message' => 'Cita cancelada']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al cancelar la cita']);
        }
    }

    // Solo devuelve la cita si es del estudiante que inició sesión
    private function buscarCita($id) {
        $cita = $this->citaModel->getById((int) $id);
        if(!$cita || $cita['estudiante_id'] != $_SESSION['user_id']){
            return null;
        }
        return $cita;
    }

    private function buscarProfesional($id) {
        $profesional = $this->model('Profesional')->getById((int) $id);
        if(!$profesional || !$profesional['activo']){
            return null;
        }
        return $profesional;
    }

    private function validarFecha($fecha) {
        $fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);
        if(!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha){
            return 'Elija una fecha';
        }
        if($fechaValida->format('N') > 5){
            return 'Las citas son de lunes a viernes';
        }
        return null;
    }

    // La hora tiene que ser una de las que el profesional tiene libres ese día
    private function validarHora($profesional, $fecha, $hora) {
        $error = $this->validarFecha($fecha);
        if($error){
            return $error;
        }
        if(!in_array($hora, $this->horasLibres($profesional, $fecha))){
            return 'Esa hora ya no está disponible. Elija otra';
        }
        return null;
    }

    // Horas cada media hora dentro del horario del profesional, sin el almuerzo,
    // los bloqueos ni las citas que ya tiene, y solo las que todavía no han pasado
    private function horasLibres($profesional, $fecha) {
        $duracion = (int) $profesional['duracion_cita'];
        $inicio = $this->aMinutos($profesional['hora_inicio']);
        $fin = $this->aMinutos($profesional['hora_fin']);
        $almuerzoInicio = $this->aMinutos($profesional['almuerzo_inicio']);
        $almuerzoFin = $this->aMinutos($profesional['almuerzo_fin']);

        $bloqueos = $this->model('Bloqueo')->getByFecha($profesional['id'], $fecha);
        $ocupadas = array_map([$this, 'aMinutos'], $this->citaModel->getHorasOcupadas($profesional['id'], $fecha));

        $horas = [];
        for ($minuto = $inicio; $minuto + $duracion <= $fin; $minuto += 30) {
            $terminaA = $minuto + $duracion;

            if ($minuto < $almuerzoFin && $terminaA > $almuerzoInicio) {
                continue;
            }

            foreach ($bloqueos as $bloqueo) {
                if ($minuto < $this->aMinutos($bloqueo['hora_fin']) && $terminaA > $this->aMinutos($bloqueo['hora_inicio'])) {
                    continue 2;
                }
            }

            foreach ($ocupadas as $ocupada) {
                if (abs($minuto - $ocupada) < $duracion) {
                    continue 2;
                }
            }

            $hora = sprintf('%02d:%02d', intdiv($minuto, 60), $minuto % 60);
            if ($this->citaModel->esFutura($fecha . ' ' . $hora . ':00')) {
                $horas[] = $hora;
            }
        }
        return $horas;
    }

    // "08:30:00" -> 510
    private function aMinutos($hora) {
        $partes = explode(':', $hora);
        return (int) $partes[0] * 60 + (int) $partes[1];
    }
}
