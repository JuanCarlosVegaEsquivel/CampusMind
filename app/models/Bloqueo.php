<?php
require_once '../app/config/Database.php';

class Bloqueo {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getSemana($profesionalId, $lunes) {
        $query = "SELECT * FROM bloqueos
                  WHERE profesional_id = ? AND fecha BETWEEN ? AND ? + INTERVAL 4 DAY
                  ORDER BY fecha, hora_inicio";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iss", $profesionalId, $lunes, $lunes);
        $stmt->execute();
        $result = $stmt->get_result();
        $bloqueos = [];
        while ($row = $result->fetch_assoc()) {
            $bloqueos[] = $row;
        }
        return $bloqueos;
    }

    public function create($data) {
        $query = "INSERT INTO bloqueos (profesional_id, fecha, hora_inicio, hora_fin, motivo) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("issss", $data['profesional_id'], $data['fecha'], $data['hora_inicio'], $data['hora_fin'], $data['motivo']);

        if($stmt->execute()) {
            return $this->db->insert_id;
        }

        return false;
    }

    // ¿Una cita de $hora a $horaFin se cruza con un horario bloqueado?
    public function estaBloqueado($profesionalId, $fecha, $hora, $horaFin) {
        $query = "SELECT COUNT(*) AS total FROM bloqueos
                  WHERE profesional_id = ? AND fecha = ? AND hora_inicio < ? AND hora_fin > ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("isss", $profesionalId, $fecha, $horaFin, $hora);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['total'] > 0;
    }

    // Horarios bloqueados de un día
    public function getByFecha($profesionalId, $fecha) {
        $query = "SELECT hora_inicio, hora_fin FROM bloqueos WHERE profesional_id = ? AND fecha = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("is", $profesionalId, $fecha);
        $stmt->execute();
        $result = $stmt->get_result();
        $bloqueos = [];
        while ($row = $result->fetch_assoc()) {
            $bloqueos[] = $row;
        }
        return $bloqueos;
    }
}
