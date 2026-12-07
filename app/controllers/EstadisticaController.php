<?php
require_once '../app/core/Controller.php';

class EstadisticaController extends Controller {

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'administrador') {
            $this->redirect('/auth/index');
        }
    }

    public function index() {
        $this->view('../../Modulo Administrador/estadisticas/estadisticas', ['titulo' => 'Resumen y estadísticas', 'pagina' => 'estadisticas', 'css' => 'Modulo Administrador/estadisticas/css/estadisticas.css']);
    }


    // Todas las estadísticas son anónimas: no se envía ningún dato de un estudiante en particular
    public function apiResumen() {
        header('Content-Type: application/json');

        $cuatrimestreModel = $this->model('Cuatrimestre');
        $cuatrimestre = $cuatrimestreModel->getActual();

        if(!$cuatrimestre){
            echo json_encode(['success' => false, 'message' => 'No hay un cuatrimestre en curso']);
            return;
        }

        $checkinModel = $this->model('Checkin');
        $citaModel = $this->model('Cita');

        $animo = $checkinModel->getPromedioPorSemana($cuatrimestre['fecha_inicio']);
        $citas = $citaModel->getAtendidasPorSemana($cuatrimestre['fecha_inicio']);

        // Una posición por semana, desde la 1 hasta la actual
        $semanas = [];
        for ($semana = 1; $semana <= $cuatrimestre['semana']; $semana++) {
            $semanas[] = [
                'semana' => $semana,
                'animo' => $animo[$semana] ?? null,
                'citas' => $citas[$semana] ?? 0
            ];
        }

        $semanasEvaluacion = [];
        foreach ($cuatrimestreModel->getEvaluaciones($cuatrimestre['id']) as $evaluacion) {
            for ($semana = $evaluacion['semana_inicio']; $semana <= $evaluacion['semana_fin']; $semana++) {
                $semanasEvaluacion[] = (int) $semana;
            }
        }

        $carga = [];
        foreach ($this->model('Profesional')->getAll() as $profesional) {
            if ($profesional['activo']) {
                $carga[] = [
                    'nombre' => $profesional['nombre'] . ' ' . explode(' ', $profesional['apellidos'])[0],
                    'citas' => (int) $profesional['citas_semana'],
                    'cupo' => (int) $profesional['cupo_semanal']
                ];
            }
        }

        echo json_encode([
            'success' => true,
            'data' => [
                'semana' => (int) $cuatrimestre['semana'],
                'enEvaluacion' => $cuatrimestreModel->hayEvaluacionEstaSemana($cuatrimestre['id']),
                'registrosSemana' => $checkinModel->contarSemanaActual(),
                'citasSemana' => $citaModel->contarSemanaActual(),
                'semanas' => $semanas,
                'semanasEvaluacion' => $semanasEvaluacion,
                'recursos' => $this->model('Recurso')->getMasConsultados(5),
                'carga' => $carga
            ]
        ]);
    }
}
