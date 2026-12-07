<?php
require_once '../app/core/Controller.php';

class UsuarioController extends Controller {
    private $usuarioModel;

    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'administrador') {
            $this->redirect('/auth/index');
        }
        $this->usuarioModel = $this->model('Usuario');
    }

    public function index() {
        $this->view('../../Modulo Administrador/usuarios/usuarios', ['titulo' => 'Usuarios', 'pagina' => 'usuarios', 'css' => 'Modulo Administrador/usuarios/css/usuarios.css']);
    }


    public function apiList() {
        header('Content-Type: application/json');
        $usuarios = $this->usuarioModel->getAll();
        echo json_encode($usuarios);
    }

    // Lo que pasó esta semana: estudiantes nuevos, cuentas desactivadas y recursos agregados
    public function apiActividad() {
        header('Content-Type: application/json');
        $recursoModel = $this->model('Recurso');

        echo json_encode([
            'nuevos' => $this->usuarioModel->getNuevosSemana(),
            'desactivados' => $this->usuarioModel->getDesactivadosSemana(),
            'recursos' => $recursoModel->getNuevosSemana()
        ]);
    }

    public function apiStore() {
        header('Content-Type: application/json');
        $data = $this->limpiarDatos(json_decode(file_get_contents('php://input'), true));

        if(empty($data['nombre']) || empty($data['apellidos']) || empty($data['correo']) || empty($data['password']) || empty($data['rol'])){
            echo json_encode(["success" => false, "message" => 'Todos los campos son requeridos']);
            return;
        }

        if(!in_array($data['rol'], ['estudiante', 'administrador'])){
            echo json_encode(["success" => false, "message" => 'Los profesionales se agregan desde la pantalla Profesionales']);
            return;
        }

        $error = $this->validar($data, null);
        if($error){
            echo json_encode(["success" => false, "message" => $error]);
            return;
        }

        $result = $this->usuarioModel->create($data);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Usuario creado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al crear el usuario']);
        }

    }

    public function apiShow($id) {
        header('Content-Type: application/json');
        $user = $this->usuarioModel->getById($id);
        if($user) {
            echo json_encode(['success' => true, 'data' => $user]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
        }
    }

    public function apiUpdate($id) {
        header('Content-Type: application/json');
        $data = $this->limpiarDatos(json_decode(file_get_contents('php://input'), true));

        if(empty($data['nombre']) || empty($data['apellidos']) || empty($data['correo'])){
            echo json_encode(['success' => false, 'message' => 'Nombre, apellidos y correo son requeridos']);
            return;
        }

        $user = $this->usuarioModel->getById($id);
        if(!$user){
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
            return;
        }

        $error = $this->validar($data, $id);
        if($error){
            echo json_encode(["success" => false, "message" => $error]);
            return;
        }

        // La carrera solo aplica a estudiantes (el carné lo genera el sistema y no se cambia)
        if($user['rol'] != 'estudiante'){
            $data['carrera'] = null;
        }

        $result = $this->usuarioModel->update($id, $data);

        if($result){
            echo json_encode(['success' => true, 'message' => 'Usuario actualizado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el usuario']);
        }

    }

    // Activa o desactiva la cuenta (no se borran usuarios para no perder su historial)
    public function apiEstado($id) {
        header('Content-Type: application/json');

        $user = $this->usuarioModel->getById($id);
        if(!$user){
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
            return;
        }

        if($user['rol'] == 'administrador' || $id == $_SESSION['user_id']){
            echo json_encode(['success' => false, 'message' => 'No se puede desactivar a un administrador']);
            return;
        }

        $activo = $user['activo'] ? 0 : 1;
        $result = $this->usuarioModel->updateEstado($id, $activo);

        if($result){
            echo json_encode(['success' => true, 'message' => $activo ? 'Cuenta activada' : 'Cuenta desactivada']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al cambiar el estado']);
        }
    }

    private function limpiarDatos($data) {
        $campos = ['nombre', 'apellidos', 'correo', 'password', 'rol', 'carrera'];
        $limpio = [];
        foreach ($campos as $campo) {
            $valor = trim($data[$campo] ?? '');
            $limpio[$campo] = $valor === '' ? null : $valor;
        }
        return $limpio;
    }

    private function validar($data, $id) {
        if(!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)){
            return 'El correo no es válido';
        }

        // Al editar se puede dejar en blanco; si se escribe, cumple las mismas reglas que en el registro
        if(!empty($data['password']) && !$this->claveValida($data['password'])){
            return 'La contraseña debe tener al menos 8 caracteres, una mayúscula y un número';
        }

        // Verificamos que el correo no lo tenga otro usuario
        $existingUser = $this->usuarioModel->getByEmail($data['correo']);
        if($existingUser && $existingUser['id'] != $id){
            return 'El correo ya está registrado';
        }

        return null;
    }
}
