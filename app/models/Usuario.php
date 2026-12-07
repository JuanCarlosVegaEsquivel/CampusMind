<?php
require_once '../app/config/Database.php';

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $query = "SELECT u.id, u.nombre, u.apellidos, u.correo, u.rol, u.carne, u.carrera, u.activo,
                         u.ultimo_ingreso, u.created_at, p.colegiado
                  FROM usuarios u
                  LEFT JOIN profesionales p ON p.usuario_id = u.id
                  ORDER BY u.id DESC";
        $result = $this->db->query($query);
        $usuarios = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $usuarios[] = $row;
            }
        }
        return $usuarios;
    }

    public function getById($id) {
        $query = "SELECT id, nombre, apellidos, correo, rol, carne, carrera, activo, ultimo_ingreso, created_at
                  FROM usuarios WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getByEmail($correo) {
        $query = "SELECT * FROM usuarios WHERE correo = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Solo se usa para validar la contraseña actual
    public function getPassword($id) {
        $query = "SELECT password FROM usuarios WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row ? $row['password'] : null;
    }

    public function create($data) {
        $query = "INSERT INTO usuarios (nombre, apellidos, correo, password, rol, carne, carrera) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->bind_param("sssssss", $data['nombre'], $data['apellidos'], $data['correo'], $hashedPassword, $data['rol'], $data['carne'], $data['carrera']);

        if($stmt->execute()) {
            return $this->db->insert_id;
        }

        return false;
    }

    public function update($id, $data) {
        if (!empty($data['password'])) {
            $query = "UPDATE usuarios SET nombre = ?, apellidos = ?, correo = ?, carne = ?, carrera = ?, password = ? WHERE id = ?";
            $stmt = $this->db->prepare($query);
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt->bind_param("ssssssi", $data['nombre'], $data['apellidos'], $data['correo'], $data['carne'], $data['carrera'], $hashedPassword, $id);
        } else {
            $query = "UPDATE usuarios SET nombre = ?, apellidos = ?, correo = ?, carne = ?, carrera = ? WHERE id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("sssssi", $data['nombre'], $data['apellidos'], $data['correo'], $data['carne'], $data['carrera'], $id);
        }
        return $stmt->execute();
    }

    // Activa o desactiva la cuenta y guarda cuándo se desactivó
    public function updateEstado($id, $activo) {
        $query = "UPDATE usuarios SET activo = ?, fecha_desactivacion = IF(? = 1, NULL, NOW()) WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iii", $activo, $activo, $id);
        return $stmt->execute();
    }

    public function updatePassword($id, $password) {
        $query = "UPDATE usuarios SET password = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bind_param("si", $hashedPassword, $id);
        return $stmt->execute();
    }

    public function updateUltimoIngreso($id) {
        $query = "UPDATE usuarios SET ultimo_ingreso = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Estudiantes que se registraron desde el lunes de esta semana
    public function getNuevosSemana() {
        $query = "SELECT COUNT(*) AS total
                  FROM usuarios
                  WHERE rol = 'estudiante' AND created_at >= CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY";
        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }

    // Cuentas que se desactivaron desde el lunes de esta semana
    public function getDesactivadosSemana() {
        $query = "SELECT nombre, apellidos, fecha_desactivacion
                  FROM usuarios
                  WHERE activo = 0 AND fecha_desactivacion >= CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY
                  ORDER BY fecha_desactivacion DESC";
        $result = $this->db->query($query);
        $usuarios = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $usuarios[] = $row;
            }
        }
        return $usuarios;
    }
}
