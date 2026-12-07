<?php
require_once '../app/core/Controller.php';

// Pantalla compartida: Cambiar contraseña (la usan el profesional y el administrador)
class CuentaController extends Controller {
    private $usuarioModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/index');
        }
        $this->usuarioModel = $this->model('Usuario');
    }

    public function index() {
        $this->view('../../compartido/cambiar-contrasena/cambiar-contrasena', ['titulo' => 'Cambiar contraseña', 'pagina' => 'cuenta', 'css' => 'compartido/cambiar-contrasena/css/cambiar-contrasena.css']);
    }


    public function apiPassword() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $actual = $data['actual'] ?? '';
        $nueva = $data['nueva'] ?? '';
        $confirmar = $data['confirmar'] ?? '';

        if(empty($actual) || empty($nueva) || empty($confirmar)){
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            return;
        }

        if(!password_verify($actual, $this->usuarioModel->getPassword($_SESSION['user_id']))){
            echo json_encode(['success' => false, 'message' => 'La contraseña actual no es correcta']);
            return;
        }

        if(strlen($nueva) < 8 || !preg_match('/[A-ZÁÉÍÓÚÑ]/u', $nueva) || !preg_match('/\d/', $nueva)){
            echo json_encode(['success' => false, 'message' => 'La contraseña nueva no cumple todos los requisitos']);
            return;
        }

        if($nueva === $actual){
            echo json_encode(['success' => false, 'message' => 'Debe ser distinta de la actual']);
            return;
        }

        if($nueva !== $confirmar){
            echo json_encode(['success' => false, 'message' => 'Las contraseñas no coinciden']);
            return;
        }

        $result = $this->usuarioModel->updatePassword($_SESSION['user_id'], $nueva);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Contraseña actualizada']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar la contraseña']);
        }
    }
}
