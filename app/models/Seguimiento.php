<?php
require_once '../app/config/Database.php';

class Seguimiento {
    private $db;

    // Nombre completo del estudiante (ej: "Edwin Miranda Arroyo")
    private $nombreEstudiante = "CONCAT(u.nombre, ' ', u.apellidos)";

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Estudiantes que atiende el profesional, con sesiones y próxima cita
    public function getByProfesional($profesionalId) {
        $query = "SELECT s.*, {$this->nombreEstudiante} AS estudiante,
                         (SELECT COUNT(*) FROM citas c
                          WHERE c.estudiante_id = s.estudiante_id AND c.profesional_id = s.profesional_id
                            AND c.estado = 'atendida') AS sesiones,
                         (SELECT c.fecha_hora FROM citas c
                          WHERE c.estudiante_id = s.estudiante_id AND c.profesional_id = s.profesional_id
                            AND c.estado IN ('pendiente', 'confirmada', 'reprogramar') AND c.fecha_hora >= NOW()
                          ORDER BY c.fecha_hora LIMIT 1) AS proxima_cita,
                         (SELECT c.estado FROM citas c
                          WHERE c.estudiante_id = s.estudiante_id AND c.profesional_id = s.profesional_id
                            AND c.estado IN ('pendiente', 'confirmada', 'reprogramar') AND c.fecha_hora >= NOW()
                          ORDER BY c.fecha_hora LIMIT 1) AS proxima_estado
                  FROM seguimientos s
                  JOIN usuarios u ON u.id = s.estudiante_id
                  WHERE s.profesional_id = ? AND s.estado <> 'cerrado'
                  ORDER BY FIELD(s.estado, 'atencion', 'nuevo', 'mejorando', 'estable'), estudiante";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $profesionalId);
        $stmt->execute();
        $result = $stmt->get_result();
        $seguimientos = [];
        while ($row = $result->fetch_assoc()) {
            $seguimientos[] = $row;
        }
        return $seguimientos;
    }

    public function getById($id) {
        $query = "SELECT s.*, {$this->nombreEstudiante} AS estudiante, u.carrera, u.pronombres
                  FROM seguimientos s
                  JOIN usuarios u ON u.id = s.estudiante_id
                  WHERE s.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getByEstudianteYProfesional($estudianteId, $profesionalId) {
        $query = "SELECT * FROM seguimientos WHERE estudiante_id = ? AND profesional_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $profesionalId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Se crea cuando el profesional acepta la primera cita de un estudiante
    public function create($estudianteId, $profesionalId) {
        $query = "INSERT INTO seguimientos (estudiante_id, profesional_id, estado) VALUES (?, ?, 'nuevo')";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $profesionalId);

        if($stmt->execute()) {
            return $this->db->insert_id;
        }

        return false;
    }

    // Estudiantes que le comparten el ánimo y registraron algo en los últimos 7 días
    public function getCompartieronAnimo($profesionalId) {
        $query = "SELECT s.id, s.estudiante_id, {$this->nombreEstudiante} AS estudiante
                  FROM seguimientos s
                  JOIN usuarios u ON u.id = s.estudiante_id
                  WHERE s.profesional_id = ? AND s.estado <> 'cerrado' AND s.comparte_animo = 1
                    AND EXISTS (SELECT 1 FROM checkins ch
                                WHERE ch.usuario_id = s.estudiante_id AND ch.fecha > CURDATE() - INTERVAL 7 DAY)
                  ORDER BY FIELD(s.estado, 'atencion', 'nuevo', 'mejorando', 'estable')";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $profesionalId);
        $stmt->execute();
        $result = $stmt->get_result();
        $seguimientos = [];
        while ($row = $result->fetch_assoc()) {
            $seguimientos[] = $row;
        }
        return $seguimientos;
    }

    // ==================== ESTUDIANTE ====================

    // Profesionales que acompañan al estudiante y lo que les comparte
    public function getByEstudiante($estudianteId) {
        $query = "SELECT s.id, s.profesional_id, s.comparte_animo, s.comparte_calendario, s.created_at,
                         CONCAT(u.nombre, ' ', u.apellidos) AS profesional, p.especialidad
                  FROM seguimientos s
                  JOIN profesionales p ON p.id = s.profesional_id
                  JOIN usuarios u ON u.id = p.usuario_id
                  WHERE s.estudiante_id = ? AND s.estado <> 'cerrado'
                  ORDER BY s.created_at";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $estudianteId);
        $stmt->execute();
        $result = $stmt->get_result();
        $seguimientos = [];
        while ($row = $result->fetch_assoc()) {
            $seguimientos[] = $row;
        }
        return $seguimientos;
    }

    // El estudiante decide si le comparte su ánimo y su calendario a ese profesional
    public function updatePermisos($id, $animo, $calendario) {
        $query = "UPDATE seguimientos SET comparte_animo = ?, comparte_calendario = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iii", $animo, $calendario, $id);
        return $stmt->execute();
    }
}
