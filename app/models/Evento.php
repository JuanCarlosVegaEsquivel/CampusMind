<?php
require_once '../app/config/Database.php';

class Evento {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getProximos($estudianteId, $limite) {
        $query = "SELECT titulo, curso, tipo, fecha FROM eventos
                  WHERE usuario_id = ? AND fecha >= CURDATE()
                  ORDER BY fecha LIMIT ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $limite);
        $stmt->execute();
        $result = $stmt->get_result();
        $eventos = [];
        while ($row = $result->fetch_assoc()) {
            $eventos[] = $row;
        }
        return $eventos;
    }

    // Exámenes de los últimos $dias días (para marcarlos en el gráfico de ánimo)
    public function getExamenesRecientes($estudianteId, $dias) {
        $query = "SELECT titulo, fecha FROM eventos
                  WHERE usuario_id = ? AND tipo = 'examen' AND fecha > CURDATE() - INTERVAL ? DAY AND fecha <= CURDATE()
                  ORDER BY fecha";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $dias);
        $stmt->execute();
        $result = $stmt->get_result();
        $eventos = [];
        while ($row = $result->fetch_assoc()) {
            $eventos[] = $row;
        }
        return $eventos;
    }
}
