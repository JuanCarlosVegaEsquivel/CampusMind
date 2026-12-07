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

    // ==================== ESTUDIANTE ====================

    // Registro de hoy del estudiante (null si todavía no lo hace)
    public function getHoy($estudianteId) {
        $query = "SELECT fecha, animo, estres, nota FROM checkins WHERE usuario_id = ? AND fecha = CURDATE()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $estudianteId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Guarda el registro de hoy; si ya existía, lo actualiza (solo hay uno por día)
    public function guardarHoy($estudianteId, $animo, $estres, $nota) {
        $query = "INSERT INTO checkins (usuario_id, fecha, animo, estres, nota) VALUES (?, CURDATE(), ?, ?, ?)
                  ON DUPLICATE KEY UPDATE animo = VALUES(animo), estres = VALUES(estres), nota = VALUES(nota)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iiis", $estudianteId, $animo, $estres, $nota);
        return $stmt->execute();
    }

    // Últimos registros con la nota, del más reciente al más viejo
    public function getHistorial($estudianteId, $limite) {
        $query = "SELECT fecha, animo, estres, nota FROM checkins
                  WHERE usuario_id = ?
                  ORDER BY fecha DESC LIMIT ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $limite);
        $stmt->execute();
        $result = $stmt->get_result();
        $checkins = [];
        while ($row = $result->fetch_assoc()) {
            $checkins[] = $row;
        }
        return $checkins;
    }

    // Ánimo y estrés promedio del estudiante por semana del cuatrimestre
    public function getPromedioSemanalEstudiante($estudianteId, $fechaInicio) {
        $query = "SELECT FLOOR(DATEDIFF(fecha, ?) / 7) + 1 AS semana,
                         ROUND(AVG(animo), 1) AS animo, ROUND(AVG(estres), 1) AS estres, COUNT(*) AS registros
                  FROM checkins
                  WHERE usuario_id = ? AND fecha BETWEEN ? AND CURDATE()
                  GROUP BY semana
                  ORDER BY semana";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("sis", $fechaInicio, $estudianteId, $fechaInicio);
        $stmt->execute();
        $result = $stmt->get_result();
        $semanas = [];
        while ($row = $result->fetch_assoc()) {
            $semanas[] = $row;
        }
        return $semanas;
    }

    // Días seguidos con registro, contando hacia atrás desde hoy (o desde ayer si hoy no hay)
    public function getRacha($estudianteId) {
        $fechas = [];
        foreach ($this->getHistorial($estudianteId, 60) as $registro) {
            $fechas[$registro['fecha']] = true;
        }

        $query = "SELECT CURDATE() AS hoy";
        $dia = new DateTime($this->db->query($query)->fetch_assoc()['hoy']);
        if (!isset($fechas[$dia->format('Y-m-d')])) {
            $dia->modify('-1 day');
        }

        $racha = 0;
        while (isset($fechas[$dia->format('Y-m-d')])) {
            $racha++;
            $dia->modify('-1 day');
        }
        return $racha;
    }
}
