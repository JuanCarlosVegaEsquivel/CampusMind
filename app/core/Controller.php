<?php
class Controller {
    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    public function view($view, $data = []) {
        if (file_exists('../app/views/' . $view . '.php')) {
            require_once '../app/views/' . $view . '.php';
        } else {
            die("La vista $view no existe.");
        }
    }

    // Reglas de contraseña de todo el sistema: al menos 8 caracteres, una mayúscula y un número
    protected function claveValida($clave) {
        return strlen($clave) >= 8 && preg_match('/[A-ZÁÉÍÓÚÑ]/u', $clave) && preg_match('/\d/', $clave);
    }

    public function redirect($url) {
        header('Location: ' . BASE_URL . $url);
        exit;
    }
}
