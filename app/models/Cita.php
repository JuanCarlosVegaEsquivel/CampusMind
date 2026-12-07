<?php
require_once '../app/config/Database.php';

class Cita {
    private $db;

    // Nombre completo del estudiante (ej: "Edwin Miranda Arroyo")
    private $nombreEstudiante = "CONCAT(u.nombre, ' ', u.apellidos)";

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getById($id) {
        $query = "SELECT * FROM citas WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Citas de hoy, con datos para saber si falta la nota o si es la primera vez
    public function getDeHoy($profesionalId) {
        $query = "SELECT c.*, {$this->nombreEstudiante} AS estudiante,
                         s.id AS seguimiento_id,
                         EXISTS (SELECT 1 FROM notas n WHERE n.cita_id = c.id) AS tiene_nota,
                         NOT EXISTS (SELECT 1 FROM citas c2
                                     WHERE c2.estudiante_id = c.estudiante_id AND c2.profesional_id = c.profesional_id
                                       AND c2.estado = 'atendida' AND c2.fecha_hora < c.fecha_hora) AS primera_vez
                  FROM citas c
                  JOIN usuarios u ON u.id = c.estudiante_id
                  LEFT JOIN seguimientos s ON s.estudiante_id = c.estudiante_id AND s.profesional_id = c.profesional_id
                  WHERE c.profesional_id = ? AND DATE(c.fecha_hora) = CURDATE()
                    AND c.estado IN ('confirmada', 'atendida', 'reprogramar')
                  ORDER BY c.fecha_hora";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $profesionalId);
        $stmt->execute();
        $result = $stmt->get_result();
        $citas = [];
        while ($row = $result->fetch_assoc()) {
            $citas[] = $row;
        }
        return $citas;
    }

    // Lunes de la semana actual movido $semanas semanas (-1 = semana anterior)
    public function getLunes($semanas) {
        $query = "SELECT CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY + INTERVAL ? WEEK AS lunes";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $semanas);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['lunes'];
    }

    // Citas de lunes a viernes de la semana que empieza en $lunes
    public function getSemana($profesionalId, $lunes) {
        $query = "SELECT c.*, {$this->nombreEstudiante} AS estudiante, s.id AS seguimiento_id
                  FROM citas c
                  JOIN usuarios u ON u.id = c.estudiante_id
                  LEFT JOIN seguimientos s ON s.estudiante_id = c.estudiante_id AND s.profesional_id = c.profesional_id
                  WHERE c.profesional_id = ?
                    AND DATE(c.fecha_hora) BETWEEN ? AND ? + INTERVAL 4 DAY
                    AND c.estado IN ('pendiente', 'confirmada', 'reprogramar', 'atendida')
                  ORDER BY c.fecha_hora";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iss", $profesionalId, $lunes, $lunes);
        $stmt->execute();
        $result = $stmt->get_result();
        $citas = [];
        while ($row = $result->fetch_assoc()) {
            $citas[] = $row;
        }
        return $citas;
    }

    // Solicitudes nuevas y pedidos de cambio de hora que esperan respuesta
    public function getSolicitudes($profesionalId) {
        $query = "SELECT c.*, {$this->nombreEstudiante} AS estudiante,
                         NOT EXISTS (SELECT 1 FROM citas c2
                                     WHERE c2.estudiante_id = c.estudiante_id AND c2.profesional_id = c.profesional_id
                                       AND c2.estado = 'atendida') AS primera_vez
                  FROM citas c
                  JOIN usuarios u ON u.id = c.estudiante_id
                  WHERE c.profesional_id = ? AND c.estado IN ('pendiente', 'reprogramar')
                    AND COALESCE(c.fecha_propuesta, c.fecha_hora) >= CURDATE()
                  ORDER BY COALESCE(c.fecha_propuesta, c.fecha_hora)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $profesionalId);
        $stmt->execute();
        $result = $stmt->get_result();
        $citas = [];
        while ($row = $result->fetch_assoc()) {
            $citas[] = $row;
        }
        return $citas;
    }

    public function contarPendientes($profesionalId) {
        $query = "SELECT COUNT(*) AS total FROM citas
                  WHERE profesional_id = ? AND estado IN ('pendiente', 'reprogramar')
                    AND COALESCE(fecha_propuesta, fecha_hora) >= CURDATE()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $profesionalId);
        $stmt->execute();
        $result = $stmt->get_result();
        return (int) $result->fetch_assoc()['total'];
    }

    // Sesiones (citas confirmadas o atendidas) de cada día hábil de esta semana, igual que "Hoy tiene N sesiones"
    public function contarPorDia($profesionalId, $lunes) {
        $query = "SELECT DATE(fecha_hora) AS fecha, COUNT(*) AS total
                  FROM citas
                  WHERE profesional_id = ?
                    AND DATE(fecha_hora) BETWEEN ? AND ? + INTERVAL 4 DAY
                    AND estado IN ('confirmada', 'atendida')
                  GROUP BY DATE(fecha_hora)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iss", $profesionalId, $lunes, $lunes);
        $stmt->execute();
        $result = $stmt->get_result();
        $dias = [];
        while ($row = $result->fetch_assoc()) {
            $dias[$row['fecha']] = (int) $row['total'];
        }
        return $dias;
    }

    // Si el estudiante pidió otra hora, la cita pasa a esa hora
    public function aceptar($id) {
        $query = "UPDATE citas SET fecha_hora = COALESCE(fecha_propuesta, fecha_hora), fecha_propuesta = NULL, estado = 'confirmada' WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Rechazar una solicitud nueva la cancela; rechazar un cambio de hora mantiene la hora original
    public function rechazar($id) {
        $query = "UPDATE citas SET estado = IF(estado = 'reprogramar', 'confirmada', 'rechazada'), fecha_propuesta = NULL WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function marcarAtendida($id) {
        $query = "UPDATE citas SET estado = 'atendida' WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // El profesional agenda la cita directamente, por eso queda confirmada
    public function create($data) {
        $query = "INSERT INTO citas (estudiante_id, profesional_id, fecha_hora, modalidad, lugar, motivo, estado) VALUES (?, ?, ?, ?, ?, ?, 'confirmada')";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iissss", $data['estudiante_id'], $data['profesional_id'], $data['fecha_hora'], $data['modalidad'], $data['lugar'], $data['motivo']);

        if($stmt->execute()) {
            return $this->db->insert_id;
        }

        return false;
    }

    // Se compara con la hora de MySQL para no depender de la zona horaria de PHP
    public function esFutura($fechaHora) {
        $query = "SELECT ? > NOW() AS futura";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $fechaHora);
        $stmt->execute();
        $result = $stmt->get_result();
        return (bool) $result->fetch_assoc()['futura'];
    }

    // ¿Choca con otra cita? Dos citas chocan si empiezan a menos de $duracion minutos una de otra.
    // También cuenta la hora que pidió un estudiante al reprogramar. $excluirId deja fuera la cita que se mueve.
    public function chocaConOtra($profesionalId, $fechaHora, $duracion, $excluirId = 0) {
        $query = "SELECT COUNT(*) AS total FROM citas
                  WHERE profesional_id = ? AND id <> ?
                    AND ((estado IN ('pendiente', 'confirmada', 'reprogramar', 'atendida')
                          AND ABS(TIMESTAMPDIFF(MINUTE, fecha_hora, ?)) < ?)
                      OR (estado = 'reprogramar' AND ABS(TIMESTAMPDIFF(MINUTE, fecha_propuesta, ?)) < ?))";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iisisi", $profesionalId, $excluirId, $fechaHora, $duracion, $fechaHora, $duracion);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['total'] > 0;
    }

    // ¿Hay citas activas que se crucen con un horario de $inicio a $fin? (para no bloquear encima de una cita)
    public function hayCitasEntre($profesionalId, $inicio, $fin, $duracion) {
        $query = "SELECT COUNT(*) AS total FROM citas
                  WHERE profesional_id = ?
                    AND ((estado IN ('pendiente', 'confirmada', 'reprogramar')
                          AND fecha_hora < ? AND fecha_hora + INTERVAL ? MINUTE > ?)
                      OR (estado = 'reprogramar'
                          AND fecha_propuesta < ? AND fecha_propuesta + INTERVAL ? MINUTE > ?))";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("isissis", $profesionalId, $fin, $duracion, $inicio, $fin, $duracion, $inicio);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['total'] > 0;
    }

    // El profesional cambia la hora de una cita; queda confirmada a la nueva hora
    public function mover($id, $fechaHora) {
        $query = "UPDATE citas SET fecha_hora = ?, fecha_propuesta = NULL, estado = 'confirmada' WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("si", $fechaHora, $id);
        return $stmt->execute();
    }

    // Sesiones atendidas, la última y la próxima de un estudiante con un profesional
    public function getResumenEstudiante($estudianteId, $profesionalId) {
        $query = "SELECT
                    (SELECT COUNT(*) FROM citas WHERE estudiante_id = ? AND profesional_id = ? AND estado = 'atendida') AS sesiones,
                    (SELECT MAX(fecha_hora) FROM citas WHERE estudiante_id = ? AND profesional_id = ? AND estado = 'atendida') AS ultima,
                    (SELECT MIN(fecha_hora) FROM citas WHERE estudiante_id = ? AND profesional_id = ?
                       AND estado IN ('pendiente', 'confirmada', 'reprogramar') AND fecha_hora >= NOW()) AS proxima";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iiiiii", $estudianteId, $profesionalId, $estudianteId, $profesionalId, $estudianteId, $profesionalId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Cita de hoy con ese estudiante, para ligarle la nota de la sesión
    public function getDeHoyConEstudiante($estudianteId, $profesionalId) {
        $query = "SELECT * FROM citas
                  WHERE estudiante_id = ? AND profesional_id = ? AND DATE(fecha_hora) = CURDATE()
                    AND estado IN ('confirmada', 'atendida')
                  ORDER BY fecha_hora LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $profesionalId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // ==================== ESTADÍSTICAS (datos anónimos) ====================

    public function contarSemanaActual() {
        $query = "SELECT COUNT(*) AS total FROM citas
                  WHERE estado IN ('pendiente', 'confirmada', 'reprogramar', 'atendida')
                    AND YEARWEEK(fecha_hora, 1) = YEARWEEK(CURDATE(), 1)";
        $result = $this->db->query($query);
        return (int) $result->fetch_assoc()['total'];
    }

    // Citas atendidas por semana del cuatrimestre
    public function getAtendidasPorSemana($fechaInicio) {
        $query = "SELECT FLOOR(DATEDIFF(DATE(fecha_hora), ?) / 7) + 1 AS semana, COUNT(*) AS total
                  FROM citas
                  WHERE estado = 'atendida' AND DATE(fecha_hora) BETWEEN ? AND CURDATE()
                  GROUP BY semana
                  ORDER BY semana";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ss", $fechaInicio, $fechaInicio);
        $stmt->execute();
        $result = $stmt->get_result();
        $semanas = [];
        while ($row = $result->fetch_assoc()) {
            $semanas[(int) $row['semana']] = (int) $row['total'];
        }
        return $semanas;
    }

    // ==================== ESTUDIANTE ====================

    // Todas las citas del estudiante con el nombre y la especialidad del profesional
    public function getByEstudiante($estudianteId) {
        $query = "SELECT c.*, CONCAT(u.nombre, ' ', u.apellidos) AS profesional, p.especialidad,
                         c.fecha_hora >= NOW() AS futura
                  FROM citas c
                  JOIN profesionales p ON p.id = c.profesional_id
                  JOIN usuarios u ON u.id = p.usuario_id
                  WHERE c.estudiante_id = ?
                  ORDER BY c.fecha_hora DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $estudianteId);
        $stmt->execute();
        $result = $stmt->get_result();
        $citas = [];
        while ($row = $result->fetch_assoc()) {
            $citas[] = $row;
        }
        return $citas;
    }

    // Próxima cita del estudiante que no esté cancelada ni rechazada
    public function getProximaEstudiante($estudianteId) {
        $query = "SELECT c.*, CONCAT(u.nombre, ' ', u.apellidos) AS profesional, p.especialidad
                  FROM citas c
                  JOIN profesionales p ON p.id = c.profesional_id
                  JOIN usuarios u ON u.id = p.usuario_id
                  WHERE c.estudiante_id = ? AND c.estado IN ('pendiente', 'confirmada', 'reprogramar')
                    AND c.fecha_hora >= NOW()
                  ORDER BY c.fecha_hora LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $estudianteId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // El estudiante pide la cita: queda pendiente hasta que el profesional la acepte
    public function createSolicitud($data) {
        $query = "INSERT INTO citas (estudiante_id, profesional_id, fecha_hora, modalidad, motivo, estado) VALUES (?, ?, ?, ?, ?, 'pendiente')";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iisss", $data['estudiante_id'], $data['profesional_id'], $data['fecha_hora'], $data['modalidad'], $data['motivo']);

        if($stmt->execute()) {
            return $this->db->insert_id;
        }

        return false;
    }

    // Si la cita está confirmada, el estudiante propone otra hora y el profesional decide.
    // Si todavía está pendiente, la solicitud simplemente cambia de hora.
    public function proponerCambio($id, $fechaHora) {
        $query = "UPDATE citas
                  SET fecha_propuesta = IF(estado = 'pendiente', NULL, ?),
                      fecha_hora = IF(estado = 'pendiente', ?, fecha_hora),
                      estado = IF(estado = 'pendiente', 'pendiente', 'reprogramar')
                  WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ssi", $fechaHora, $fechaHora, $id);
        return $stmt->execute();
    }

    public function cancelar($id) {
        $query = "UPDATE citas SET estado = 'cancelada', fecha_propuesta = NULL WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Horas de inicio que ya están ocupadas ese día (también cuenta la hora que pidió alguien al reprogramar)
    public function getHorasOcupadas($profesionalId, $fecha) {
        $query = "SELECT TIME(fecha_hora) AS hora FROM citas
                  WHERE profesional_id = ? AND DATE(fecha_hora) = ?
                    AND estado IN ('pendiente', 'confirmada', 'reprogramar', 'atendida')
                  UNION
                  SELECT TIME(fecha_propuesta) AS hora FROM citas
                  WHERE profesional_id = ? AND DATE(fecha_propuesta) = ? AND estado = 'reprogramar'";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("isis", $profesionalId, $fecha, $profesionalId, $fecha);
        $stmt->execute();
        $result = $stmt->get_result();
        $horas = [];
        while ($row = $result->fetch_assoc()) {
            $horas[] = $row['hora'];
        }
        return $horas;
    }
}
