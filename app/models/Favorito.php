<?php
require_once '../app/config/Database.php';

// Recursos de autocuidado que cada estudiante guardó como favoritos
class Favorito {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function existe($estudianteId, $recursoId) {
        $query = "SELECT COUNT(*) AS total FROM favoritos WHERE usuario_id = ? AND recurso_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $recursoId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['total'] > 0;
    }

    public function create($estudianteId, $recursoId) {
        $query = "INSERT IGNORE INTO favoritos (usuario_id, recurso_id) VALUES (?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $recursoId);
        return $stmt->execute();
    }

    public function delete($estudianteId, $recursoId) {
        $query = "DELETE FROM favoritos WHERE usuario_id = ? AND recurso_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $estudianteId, $recursoId);
        return $stmt->execute();
    }
}
