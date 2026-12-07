<?php
require_once '../app/core/Controller.php';

// Gestión de profesionales desde el módulo Administrador
class ProfesionalController extends Controller {
    private $profesionalModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'administrador') {
            $this->redirect('/auth/index');
        }
        $this->profesionalModel = $this->model('Profesional');
    }

    public function index() {
        $this->view('../../Modulo Administrador/profesionales/profesionales', ['titulo' => 'Profesionales', 'pagina' => 'profesionales', 'css' => 'Modulo Administrador/profesionales/css/profesionales.css']);
    }


    public function apiList() {
        header('Content-Type: application/json');
        $profesionales = $this->profesionalModel->getAll();
        echo json_encode($profesionales);
    }

    public function apiStore() {
        header('Content-Type: application/json');
        $data = $this->limpiarDatos(json_decode(file_get_contents('php://input'), true));

        if(empty($data['nombre']) || empty($data['apellidos']) || empty($data['correo']) || empty($data['password']) || empty($data['especialidad']) || empty($data['colegiado'])){
            echo json_encode(["success" => false, "message" => 'Todos los campos son requeridos']);
            return;
        }

        $error = $this->validar($data, null);
        if($error){
            echo json_encode(["success" => false, "message" => $error]);
            return;
        }

        $result = $this->profesionalModel->create($data);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Profesional agregado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al agregar el profesional']);
        }

    }

    public function apiShow($id) {
        header('Content-Type: application/json');
        $profesional = $this->profesionalModel->getById($id);
        if($profesional) {
            echo json_encode(['success' => true, 'data' => $profesional]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Profesional no encontrado']);
        }
    }

    public function apiUpdate($id) {
        header('Content-Type: application/json');
        $data = $this->limpiarDatos(json_decode(file_get_contents('php://input'), true));

        if(empty($data['nombre']) || empty($data['apellidos']) || empty($data['correo']) || empty($data['especialidad']) || empty($data['colegiado'])){
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos, menos la contraseña']);
            return;
        }

        $profesional = $this->profesionalModel->getById($id);
        if(!$profesional){
            echo json_encode(['success' => false, 'message' => 'Profesional no encontrado']);
            return;
        }

        $error = $this->validar($data, $profesional);
        if($error){
            echo json_encode(["success" => false, "message" => $error]);
            return;
        }

        $result = $this->profesionalModel->update($id, $data);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Profesional actualizado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el profesional']);
        }

    }

    public function apiEstado($id) {
        header('Content-Type: application/json');

        $profesional = $this->profesionalModel->getById($id);
        if(!$profesional){
            echo json_encode(['success' => false, 'message' => 'Profesional no encontrado']);
            return;
        }

        $activo = $profesional['activo'] ? 0 : 1;
        $result = $this->model('Usuario')->updateEstado($profesional['usuario_id'], $activo);

        if($result){
            echo json_encode(['success' => true, 'message' => $activo ? 'Cuenta activada' : 'Cuenta desactivada']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al cambiar el estado']);
        }
    }

    private function limpiarDatos($data) {
        $campos = ['nombre', 'apellidos', 'correo', 'password', 'area', 'especialidad', 'colegiado', 'modalidad'];
        $limpio = [];
        foreach ($campos as $campo) {
            $limpio[$campo] = trim($data[$campo] ?? '');
        }
        $limpio['cupo_semanal'] = (int) ($data['cupo_semanal'] ?? 0);
        return $limpio;
    }

    // $profesional es null cuando se está creando
    private function validar($data, $profesional) {
        if(!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)){
            return 'El correo no es válido';
        }

        // Al editar se puede dejar en blanco; si se escribe, cumple las mismas reglas que en el registro
        if(!empty($data['password']) && !$this->claveValida($data['password'])){
            return 'La contraseña debe tener al menos 8 caracteres, una mayúscula y un número';
        }

        if(!in_array($data['area'], ['psicologia', 'orientacion'])){
            return 'Seleccione el área';
        }

        if(!in_array($data['modalidad'], ['presencial', 'virtual', 'ambas'])){
            return 'Seleccione la modalidad';
        }

        if($data['cupo_semanal'] < 1 || $data['cupo_semanal'] > 60){
            return 'El cupo semanal debe estar entre 1 y 60 citas';
        }

        $existingUser = $this->model('Usuario')->getByEmail($data['correo']);
        if($existingUser && (!$profesional || $existingUser['id'] != $profesional['usuario_id'])){
            return 'El correo ya está registrado';
        }

        $existingColegiado = $this->profesionalModel->getByColegiado($data['colegiado']);
        if($existingColegiado && (!$profesional || $existingColegiado['id'] != $profesional['id'])){
            return 'Ese número de colegiado ya está registrado';
        }

        return null;
    }
}
