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

    // ==================== ESTUDIANTE ====================

    // Todo el calendario del estudiante
    public function getByUsuario($estudianteId) {
        $query = "SELECT id, titulo, curso, tipo, fecha, descripcion FROM eventos
                  WHERE usuario_id = ?
                  ORDER BY fecha, id";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $estudianteId);
        $stmt->execute();
        $result = $stmt->get_result();
        $eventos = [];
        while ($row = $result->fetch_assoc()) {
            $eventos[] = $row;
        }
        return $eventos;
    }

    public function getById($id) {
        $query = "SELECT * FROM eventos WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($data) {
        $query = "INSERT INTO eventos (usuario_id, titulo, curso, tipo, fecha, descripcion) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("isssss", $data['usuario_id'], $data['titulo'], $data['curso'], $data['tipo'], $data['fecha'], $data['descripcion']);

        if($stmt->execute()) {
            return $this->db->insert_id;
        }

        return false;
    }

    public function update($id, $data) {
        $query = "UPDATE eventos SET titulo = ?, curso = ?, tipo = ?, fecha = ?, descripcion = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("sssssi", $data['titulo'], $data['curso'], $data['tipo'], $data['fecha'], $data['descripcion'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM eventos WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
