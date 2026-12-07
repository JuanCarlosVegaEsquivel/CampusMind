<?php
require_once '../app/config/Database.php';

class Checkin {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Registros de un estudiante en los últimos $dias días (incluye hoy)
    public function getUltimosDias($estudianteId, $dias) {
        $query = "SELECT fecha, animo, estres FROM checkins
                  WHERE usuario_id = ? AND fecha > CURDATE() - INTERVAL ? DAY
                  ORDER BY fecha";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $dias);
        $stmt->execute();
        $result = $stmt->get_result();
        $checkins = [];
        while ($row = $result->fetch_assoc()) {
            $checkins[] = $row;
        }
        return $checkins;
    }

    // ==================== ESTADÍSTICAS (datos anónimos) ====================

    public function contarSemanaActual() {
        $query = "SELECT COUNT(*) AS total FROM checkins WHERE YEARWEEK(fecha, 1) = YEARWEEK(CURDATE(), 1)";
        $result = $this->db->query($query);
        return (int) $result->fetch_assoc()['total'];
    }

    // Ánimo promedio por semana del cuatrimestre
    public function getPromedioPorSemana($fechaInicio) {
        $query = "SELECT FLOOR(DATEDIFF(fecha, ?) / 7) + 1 AS semana, ROUND(AVG(animo), 1) AS promedio
                  FROM checkins
                  WHERE fecha BETWEEN ? AND CURDATE()
                  GROUP BY semana
                  ORDER BY semana";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ss", $fechaInicio, $fechaInicio);
        $stmt->execute();
        $result = $stmt->get_result();
        $semanas = [];
        while ($row = $result->fetch_assoc()) {
            $semanas[(int) $row['semana']] = (float) $row['promedio'];
        }
        return $semanas;
    }
}
