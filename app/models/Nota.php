<?php
require_once '../app/config/Database.php';

class Nota {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getBySeguimiento($seguimientoId) {
        $query = "SELECT n.id, n.texto, n.created_at, c.modalidad, CONCAT(u.nombre, ' ', u.apellidos) AS autor
                  FROM notas n
                  JOIN seguimientos s ON s.id = n.seguimiento_id
                  JOIN profesionales p ON p.id = s.profesional_id
                  JOIN usuarios u ON u.id = p.usuario_id
                  LEFT JOIN citas c ON c.id = n.cita_id
                  WHERE n.seguimiento_id = ?
                  ORDER BY n.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $seguimientoId);
        $stmt->execute();
        $result = $stmt->get_result();
        $notas = [];
        while ($row = $result->fetch_assoc()) {
            $notas[] = $row;
        }
        return $notas;
    }

    public function create($seguimientoId, $citaId, $texto) {
        $query = "INSERT INTO notas (seguimiento_id, cita_id, texto) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iis", $seguimientoId, $citaId, $texto);

        if($stmt->execute()) {
            return $this->db->insert_id;
        }

        return false;
    }
}
