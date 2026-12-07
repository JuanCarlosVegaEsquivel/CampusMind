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

    // ¿La hora cae dentro de un horario bloqueado?
    public function estaBloqueado($profesionalId, $fecha, $hora) {
        $query = "SELECT COUNT(*) AS total FROM bloqueos
                  WHERE profesional_id = ? AND fecha = ? AND ? >= hora_inicio AND ? < hora_fin";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("isss", $profesionalId, $fecha, $hora, $hora);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['total'] > 0;
    }
}
