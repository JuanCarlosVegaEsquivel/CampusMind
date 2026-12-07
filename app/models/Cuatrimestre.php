<?php
require_once '../app/config/Database.php';

class Cuatrimestre {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // El cuatrimestre en curso y en qué semana va (la semana 1 es la de fecha_inicio)
    public function getActual() {
        $query = "SELECT *, FLOOR(DATEDIFF(CURDATE(), fecha_inicio) / 7) + 1 AS semana
                  FROM cuatrimestres
                  WHERE CURDATE() BETWEEN fecha_inicio AND fecha_fin
                  ORDER BY fecha_inicio DESC
                  LIMIT 1";
        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }

    // Semanas de parciales, con el número de semana del cuatrimestre en que caen
    public function getEvaluaciones($cuatrimestreId) {
        $query = "SELECT e.*,
                         FLOOR(DATEDIFF(e.fecha_inicio, c.fecha_inicio) / 7) + 1 AS semana_inicio,
                         FLOOR(DATEDIFF(e.fecha_fin, c.fecha_inicio) / 7) + 1 AS semana_fin,
                         CURDATE() BETWEEN e.fecha_inicio AND e.fecha_fin AS en_curso
                  FROM evaluaciones e
                  JOIN cuatrimestres c ON c.id = e.cuatrimestre_id
                  WHERE e.cuatrimestre_id = ?
                  ORDER BY e.fecha_inicio";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $cuatrimestreId);
        $stmt->execute();
        $result = $stmt->get_result();
        $evaluaciones = [];
        while ($row = $result->fetch_assoc()) {
            $evaluaciones[] = $row;
        }
        return $evaluaciones;
    }

    // ¿La semana actual tiene parciales?
    public function hayEvaluacionEstaSemana($cuatrimestreId) {
        $query = "SELECT COUNT(*) AS total
                  FROM evaluaciones
                  WHERE cuatrimestre_id = ?
                    AND fecha_inicio <= CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY + INTERVAL 6 DAY
                    AND fecha_fin >= CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $cuatrimestreId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['total'] > 0;
    }
}
