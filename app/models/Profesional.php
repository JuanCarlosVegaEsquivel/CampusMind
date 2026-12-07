<?php
require_once '../app/config/Database.php';

class Profesional {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Incluye cuántos estudiantes atiende y cuántas citas tiene esta semana
    public function getAll() {
        $query = "SELECT p.*, u.nombre, u.apellidos, u.correo, u.activo,
                         (SELECT COUNT(*) FROM seguimientos s
                          WHERE s.profesional_id = p.id AND s.estado <> 'cerrado') AS estudiantes,
                         (SELECT COUNT(*) FROM citas c
                          WHERE c.profesional_id = p.id
                            AND c.estado IN ('pendiente', 'confirmada', 'reprogramar', 'atendida')
                            AND YEARWEEK(c.fecha_hora, 1) = YEARWEEK(CURDATE(), 1)) AS citas_semana
                  FROM profesionales p
                  JOIN usuarios u ON u.id = p.usuario_id
                  ORDER BY u.nombre";
        $result = $this->db->query($query);
        $profesionales = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $profesionales[] = $row;
            }
        }
        return $profesionales;
    }

    public function getById($id) {
        $query = "SELECT p.*, u.nombre, u.apellidos, u.correo, u.activo
                  FROM profesionales p
                  JOIN usuarios u ON u.id = p.usuario_id
                  WHERE p.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getByUsuarioId($usuarioId) {
        $query = "SELECT p.*, u.nombre, u.apellidos, u.correo, u.activo
                  FROM profesionales p
                  JOIN usuarios u ON u.id = p.usuario_id
                  WHERE p.usuario_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $usuarioId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getByColegiado($colegiado) {
        $query = "SELECT * FROM profesionales WHERE colegiado = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $colegiado);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Crea el usuario (rol profesional) y sus datos de profesional en una sola transacción
    public function create($data) {
        $this->db->begin_transaction();

        try {
            require_once '../app/models/Usuario.php';
            $carne = (new Usuario())->siguienteCarne('profesional');

            $query = "INSERT INTO usuarios (nombre, apellidos, correo, password, rol, carne) VALUES (?, ?, ?, ?, 'profesional', ?)";
            $stmt = $this->db->prepare($query);
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt->bind_param("sssss", $data['nombre'], $data['apellidos'], $data['correo'], $hashedPassword, $carne);
            $stmt->execute();
            $usuarioId = $this->db->insert_id;

            $query = "INSERT INTO profesionales (usuario_id, area, especialidad, colegiado, modalidad, cupo_semanal) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("issssi", $usuarioId, $data['area'], $data['especialidad'], $data['colegiado'], $data['modalidad'], $data['cupo_semanal']);
            $stmt->execute();
            // Se guarda antes del commit: después de él, insert_id ya no tiene el id
            $profesionalId = $this->db->insert_id;

            $this->db->commit();
            return $profesionalId;
        } catch (mysqli_sql_exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    public function update($id, $data) {
        $profesional = $this->getById($id);
        if (!$profesional) {
            return false;
        }

        $this->db->begin_transaction();

        try {
            if (!empty($data['password'])) {
                $query = "UPDATE usuarios SET nombre = ?, apellidos = ?, correo = ?, password = ? WHERE id = ?";
                $stmt = $this->db->prepare($query);
                $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
                $stmt->bind_param("ssssi", $data['nombre'], $data['apellidos'], $data['correo'], $hashedPassword, $profesional['usuario_id']);
            } else {
                $query = "UPDATE usuarios SET nombre = ?, apellidos = ?, correo = ? WHERE id = ?";
                $stmt = $this->db->prepare($query);
                $stmt->bind_param("sssi", $data['nombre'], $data['apellidos'], $data['correo'], $profesional['usuario_id']);
            }
            $stmt->execute();

            $query = "UPDATE profesionales SET area = ?, especialidad = ?, colegiado = ?, modalidad = ?, cupo_semanal = ? WHERE id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("ssssii", $data['area'], $data['especialidad'], $data['colegiado'], $data['modalidad'], $data['cupo_semanal'], $id);
            $stmt->execute();

            $this->db->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    public function updateHorario($id, $data) {
        $query = "UPDATE profesionales SET hora_inicio = ?, hora_fin = ?, almuerzo_inicio = ?, almuerzo_fin = ?, duracion_cita = ?, modalidad = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ssssisi", $data['hora_inicio'], $data['hora_fin'], $data['almuerzo_inicio'], $data['almuerzo_fin'], $data['duracion_cita'], $data['modalidad'], $id);
        return $stmt->execute();
    }

    // Profesionales con cuenta activa, para que el estudiante elija con quién pedir cita
    public function getDisponibles() {
        $query = "SELECT p.id, p.area, p.especialidad, p.modalidad, p.duracion_cita,
                         p.hora_inicio, p.hora_fin, u.nombre, u.apellidos
                  FROM profesionales p
                  JOIN usuarios u ON u.id = p.usuario_id
                  WHERE u.activo = 1
                  ORDER BY u.nombre";
        $result = $this->db->query($query);
        $profesionales = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $profesionales[] = $row;
            }
        }
        return $profesionales;
    }
}
