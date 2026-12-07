<?php
require_once '../app/core/Controller.php';

// Pantallas públicas de la cuenta: iniciar sesión, registro, recuperar contraseña y cerrar sesión
class AuthController extends Controller {
    private $usuarioModel;

    // Pantalla a la que entra cada rol después de iniciar sesión
    private $destinos = [
        'administrador' => '/estadistica/index',
        'profesional' => '/jornada/index',
        'estudiante' => '/estudiante/index',
    ];

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->usuarioModel = $this->model('Usuario');
    }

    // ==================== INICIAR SESIÓN ====================

    public function index() {
        $this->irAlEspacioSiHaySesion();
        $this->view('../../Pantallas publicas y generales/iniciar-sesion/iniciar-sesion', [
            'titulo' => 'Iniciar sesión',
            'pagina' => 'login',
            'css' => 'Pantallas publicas y generales/iniciar-sesion/css/iniciar-sesion.css',
            'js' => 'Pantallas publicas y generales/iniciar-sesion/js/iniciar-sesion.js'
        ]);
    }

    public function apiLogin() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $correo = trim($data['correo'] ?? '');
        $clave = $data['clave'] ?? '';

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $clave === '') {
            echo json_encode(['success' => false, 'message' => 'Escriba su correo y su contraseña']);
            return;
        }

        $usuario = $this->usuarioModel->getByEmail($correo);

        // El mismo mensaje si no existe el correo o si la contraseña está mal
        if (!$usuario || !password_verify($clave, $usuario['password'])) {
            echo json_encode(['success' => false, 'message' => 'El correo o la contraseña no son correctos']);
            return;
        }

        if (!$usuario['activo']) {
            echo json_encode(['success' => false, 'message' => 'Su cuenta está desactivada. Comuníquese con la administración']);
            return;
        }

        // Se cambia el id de la sesión al entrar para evitar que alguien use uno viejo
        session_regenerate_id(true);
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_rol'] = $usuario['rol'];
        $_SESSION['user_name'] = $usuario['nombre'] . ' ' . $usuario['apellidos'];
        $_SESSION['user_cargo'] = $this->getCargo($usuario);

        $this->usuarioModel->updateUltimoIngreso($usuario['id']);

        echo json_encode([
            'success' => true,
            'message' => $this->saludo($usuario),
            'url' => BASE_URL . $this->destinos[$usuario['rol']]
        ]);
    }

    // Saludo según los pronombres de Mi perfil; si no los indicó (o usa elle), un saludo neutro
    private function saludo($usuario) {
        $saludos = ['él' => 'Bienvenido, ', 'ella' => 'Bienvenida, '];
        return ($saludos[$usuario['pronombres'] ?? ''] ?? 'Le damos la bienvenida, ') . $usuario['nombre'];
    }

    // Lleva a la persona a la pantalla principal de su rol
    public function espacio() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/index');
        }
        $this->redirect($this->destinos[$_SESSION['user_rol']]);
    }

    // Si ya inició sesión no tiene sentido mostrarle el login o el registro
    private function irAlEspacioSiHaySesion() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect($this->destinos[$_SESSION['user_rol']]);
        }
    }

    // Texto que se muestra debajo del nombre en la barra superior
    private function getCargo($usuario) {
        if ($usuario['rol'] == 'profesional') {
            $profesional = $this->model('Profesional')->getByUsuarioId($usuario['id']);
            return $profesional ? $profesional['especialidad'] : 'Profesional';
        }
        if ($usuario['rol'] == 'administrador') {
            return 'Administrador';
        }
        return $usuario['carrera'] ?? 'Estudiante';
    }

    // ==================== REGISTRO ====================

    public function registro() {
        $this->irAlEspacioSiHaySesion();
        $this->view('../../Pantallas publicas y generales/registro/registro', [
            'titulo' => 'Crear mi cuenta',
            'pagina' => 'registro',
            'css' => 'Pantallas publicas y generales/registro/css/registro.css',
            'js' => 'Pantallas publicas y generales/registro/js/registro.js'
        ]);
    }

    public function apiRegistro() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $nombre = trim($data['nombre'] ?? '');
        $apellidos = trim($data['apellidos'] ?? '');
        $correo = trim($data['correo'] ?? '');
        $clave = $data['clave'] ?? '';
        $confirmar = $data['confirmar'] ?? '';
        $acepto = $data['acepto'] ?? false;

        if ($nombre === '' || $apellidos === '' || $correo === '' || $clave === '') {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            return;
        }

        if (mb_strlen($nombre) > 60 || mb_strlen($apellidos) > 80) {
            echo json_encode(['success' => false, 'message' => 'El nombre o los apellidos son muy largos']);
            return;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 100) {
            echo json_encode(['success' => false, 'message' => 'Escriba un correo válido']);
            return;
        }

        if (!$this->claveValida($clave)) {
            echo json_encode(['success' => false, 'message' => 'La contraseña no cumple todos los requisitos']);
            return;
        }

        if ($clave !== $confirmar) {
            echo json_encode(['success' => false, 'message' => 'Las contraseñas no coinciden']);
            return;
        }

        if (!$acepto) {
            echo json_encode(['success' => false, 'message' => 'Debe aceptar la política de privacidad y los términos']);
            return;
        }

        if ($this->usuarioModel->getByEmail($correo)) {
            echo json_encode(['success' => false, 'message' => 'Ya existe una cuenta con ese correo']);
            return;
        }

        // Desde el registro solo se crean cuentas de estudiante
        $id = $this->usuarioModel->create([
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'correo' => $correo,
            'password' => $clave,
            'rol' => 'estudiante',
            'carrera' => null
        ]);

        if ($id) {
            echo json_encode(['success' => true, 'message' => 'Cuenta creada. Ya puede iniciar sesión']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se logró crear la cuenta']);
        }
    }


    // ==================== RECUPERAR CONTRASEÑA ====================

    public function recuperar() {
        $this->irAlEspacioSiHaySesion();
        $this->view('../../Pantallas publicas y generales/recuperar-contrasena/recuperar-contrasena', [
            'titulo' => 'Recuperar contraseña',
            'pagina' => 'login',
            'css' => 'Pantallas publicas y generales/recuperar-contrasena/css/recuperar-contrasena.css',
            'js' => 'Pantallas publicas y generales/recuperar-contrasena/js/recuperar-contrasena.js'
        ]);
    }

    public function apiRecuperar() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $correo = trim($data['correo'] ?? '');

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Escriba un correo válido']);
            return;
        }

        // El mensaje es el mismo exista o no la cuenta, para no revelar quién está registrado
        $respuesta = ['success' => true, 'message' => 'Si el correo está registrado, recibirá un enlace en unos minutos.'];

        $usuario = $this->usuarioModel->getByEmail($correo);
        if ($usuario && $usuario['activo']) {
            $token = $this->model('Recuperacion')->create($usuario['id']);

            // El proyecto no tiene servidor de correo, así que para la demostración
            // el enlace que iría en el correo se devuelve y se muestra en pantalla
            if ($token) {
                $respuesta['enlace'] = BASE_URL . '/auth/restablecer/' . $token;
            }
        }

        echo json_encode($respuesta);
    }

    // Pantalla a la que lleva el enlace del correo
    public function restablecer($token = '') {
        $recuperacion = $token !== '' ? $this->model('Recuperacion')->getValido($token) : null;

        $this->view('../../Pantallas publicas y generales/recuperar-contrasena/restablecer', [
            'titulo' => 'Elegir contraseña nueva',
            'pagina' => 'login',
            'css' => 'Pantallas publicas y generales/recuperar-contrasena/css/recuperar-contrasena.css',
            'js' => 'Pantallas publicas y generales/recuperar-contrasena/js/restablecer.js',
            'token' => $token,
            'valido' => (bool) $recuperacion,
            'nombre' => $recuperacion['nombre'] ?? ''
        ]);
    }

    public function apiRestablecer() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $token = $data['token'] ?? '';
        $nueva = $data['nueva'] ?? '';
        $confirmar = $data['confirmar'] ?? '';

        $recuperacionModel = $this->model('Recuperacion');
        $recuperacion = $recuperacionModel->getValido($token);

        if (!$recuperacion) {
            echo json_encode(['success' => false, 'message' => 'El enlace venció o ya se usó. Pida uno nuevo']);
            return;
        }

        if (!$this->claveValida($nueva)) {
            echo json_encode(['success' => false, 'message' => 'La contraseña no cumple todos los requisitos']);
            return;
        }

        if ($nueva !== $confirmar) {
            echo json_encode(['success' => false, 'message' => 'Las contraseñas no coinciden']);
            return;
        }

        if ($this->usuarioModel->updatePassword($recuperacion['usuario_id'], $nueva)) {
            $recuperacionModel->marcarUsado($recuperacion['id']);
            echo json_encode(['success' => true, 'message' => 'Contraseña actualizada. Ya puede iniciar sesión']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se logró actualizar la contraseña']);
        }
    }

    // ==================== CERRAR SESIÓN ====================

    public function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();

        $this->view('../../Pantallas publicas y generales/cerrar-sesion/cerrar-sesion', [
            'titulo' => 'Sesión cerrada',
            'pagina' => '',
            'css' => 'Pantallas publicas y generales/cerrar-sesion/css/cerrar-sesion.css',
            'js' => 'Pantallas publicas y generales/cerrar-sesion/js/cerrar-sesion.js'
        ]);
    }
}
