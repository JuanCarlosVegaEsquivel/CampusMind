<?php
require_once '../app/core/Controller.php';

// Pantalla compartida: Mi perfil (la usan los tres roles)
class PerfilController extends Controller {
    private $usuarioModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/index');
        }
        $this->usuarioModel = $this->model('Usuario');
    }

    public function index() {
        $this->view('../../compartido/mi-perfil/mi-perfil', ['titulo' => 'Mi perfil', 'pagina' => 'perfil', 'css' => 'compartido/mi-perfil/css/mi-perfil.css']);
    }


    public function apiPerfil() {
        header('Content-Type: application/json');

        $usuario = $this->usuarioModel->getById($_SESSION['user_id']);
        $profesional = null;
        $seguimientos = [];

        if ($usuario['rol'] == 'profesional') {
            $profesional = $this->model('Profesional')->getByUsuarioId($usuario['id']);
        }
        if ($usuario['rol'] == 'estudiante') {
            $seguimientos = $this->model('Seguimiento')->getByEstudiante($usuario['id']);
        }

        echo json_encode([
            'usuario' => $usuario,
            'profesional' => $profesional,
            'seguimientos' => $seguimientos
        ]);
    }

    public function apiUpdate() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $usuario = $this->usuarioModel->getById($_SESSION['user_id']);
        $nombre = trim($data['nombre'] ?? '');
        $apellidos = trim($data['apellidos'] ?? '');
        $carrera = trim($data['carrera'] ?? '');
        $pronombres = $data['pronombres'] ?? '';

        if($nombre === '' || $apellidos === ''){
            echo json_encode(['success' => false, 'message' => 'El nombre y los apellidos son requeridos']);
            return;
        }

        if(mb_strlen($nombre) > 60 || mb_strlen($apellidos) > 80 || mb_strlen($carrera) > 80){
            echo json_encode(['success' => false, 'message' => 'Alguno de los datos es muy largo']);
            return;
        }

        // Los pronombres son opcionales
        if(!in_array($pronombres, ['', 'él', 'ella', 'elle'], true)){
            echo json_encode(['success' => false, 'message' => 'Elija sus pronombres de la lista']);
            return;
        }

        // Solo los estudiantes tienen carrera (el carné lo genera el sistema y no se cambia)
        if($usuario['rol'] != 'estudiante'){
            $carrera = '';
        }

        $result = $this->usuarioModel->updatePerfil($usuario['id'], [
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'carrera' => $carrera === '' ? null : $carrera,
            'pronombres' => $pronombres === '' ? null : $pronombres
        ]);

        if($result){
            // El nombre de la barra superior se toma de la sesión
            $_SESSION['user_name'] = $nombre . ' ' . $apellidos;
            if($usuario['rol'] == 'estudiante'){
                $_SESSION['user_cargo'] = $carrera === '' ? 'Estudiante' : $carrera;
            }
            echo json_encode(['success' => true, 'message' => 'Perfil actualizado']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el perfil']);
        }
    }

    // El estudiante decide qué le comparte a cada profesional
    public function apiPermisos($id) {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $seguimientoModel = $this->model('Seguimiento');
        $seguimiento = $seguimientoModel->getById((int) $id);
        if(!$seguimiento || $seguimiento['estudiante_id'] != $_SESSION['user_id']){
            echo json_encode(['success' => false, 'message' => 'Profesional no encontrado']);
            return;
        }

        $animo = !empty($data['comparte_animo']) ? 1 : 0;
        $calendario = !empty($data['comparte_calendario']) ? 1 : 0;

        if($seguimientoModel->updatePermisos($seguimiento['id'], $animo, $calendario)){
            echo json_encode(['success' => true, 'message' => 'Permisos actualizados']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar los permisos']);
        }
    }
}
