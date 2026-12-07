<?php
require_once '../app/core/Controller.php';

class JornadaController extends Controller {
    private $profesional;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'profesional') {
            $this->redirect('/auth/index');
        }
        $this->profesional = $this->model('Profesional')->getByUsuarioId($_SESSION['user_id']);
    }

    public function index() {
        $this->view('../../Modulo Profesional/jornada/jornada', ['titulo' => 'Mi jornada', 'pagina' => 'jornada', 'css' => 'Modulo Profesional/jornada/css/jornada.css']);
    }


    public function apiResumen() {
        header('Content-Type: application/json');
        $profesionalId = $this->profesional['id'];

        $citaModel = $this->model('Cita');
        $checkinModel = $this->model('Checkin');
        $cuatrimestreModel = $this->model('Cuatrimestre');

        // Días hábiles de esta semana con cuántas citas tiene cada uno
        $lunes = $citaModel->getLunes(0);
        $citasPorDia = $citaModel->contarPorDia($profesionalId, $lunes);
        $dias = [];
        for ($i = 0; $i < 5; $i++) {
            $fecha = date('Y-m-d', strtotime("$lunes +$i day"));
            $dias[] = ['fecha' => $fecha, 'citas' => $citasPorDia[$fecha] ?? 0];
        }

        $cuatrimestre = $cuatrimestreModel->getActual();
        $evaluaciones = $cuatrimestre ? $cuatrimestreModel->getEvaluaciones($cuatrimestre['id']) : [];

        // Últimos 7 días de ánimo de quienes se lo comparten
        $compartieron = [];
        foreach ($this->model('Seguimiento')->getCompartieronAnimo($profesionalId) as $seguimiento) {
            $compartieron[] = [
                'seguimiento_id' => $seguimiento['id'],
                'estudiante' => $seguimiento['estudiante'],
                'animo' => $checkinModel->getUltimosDias($seguimiento['estudiante_id'], 7)
            ];
        }

        $bloqueos = $this->model('Bloqueo')->getSemana($profesionalId, $lunes);

        echo json_encode([
            'success' => true,
            'data' => [
                'nombre' => $this->profesional['nombre'],
                'semana' => $cuatrimestre ? (int) $cuatrimestre['semana'] : null,
                'enEvaluacion' => $cuatrimestre ? $cuatrimestreModel->hayEvaluacionEstaSemana($cuatrimestre['id']) : false,
                'evaluaciones' => $evaluaciones,
                'dias' => $dias,
                'citasHoy' => $citaModel->getDeHoy($profesionalId),
                'bloqueos' => $bloqueos,
                'horario' => [
                    'hora_inicio' => $this->profesional['hora_inicio'],
                    'hora_fin' => $this->profesional['hora_fin'],
                    'almuerzo_inicio' => $this->profesional['almuerzo_inicio'],
                    'almuerzo_fin' => $this->profesional['almuerzo_fin'],
                    'duracion_cita' => (int) $this->profesional['duracion_cita']
                ],
                'compartieron' => $compartieron
            ]
        ]);
    }
}
