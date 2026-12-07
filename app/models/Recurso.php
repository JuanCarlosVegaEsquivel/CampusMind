<?php
require_once '../app/config/Database.php';

class Recurso {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $query = "SELECT r.*, c.nombre AS categoria
                  FROM recursos r
                  JOIN categorias c ON c.id = r.categoria_id
                  ORDER BY r.created_at DESC, r.id DESC";
        $result = $this->db->query($query);
        $recursos = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $recursos[] = $row;
            }
        }
        return $recursos;
    }

    public function getById($id) {
        $query = "SELECT r.*, c.nombre AS categoria
                  FROM recursos r
                  JOIN categorias c ON c.id = r.categoria_id
                  WHERE r.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($data) {
        $query = "INSERT INTO recursos (categoria_id, usuario_id, titulo, descripcion, contenido, url, formato, duracion, publicado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iisssssii", $data['categoria_id'], $data['usuario_id'], $data['titulo'], $data['descripcion'], $data['contenido'], $data['url'], $data['formato'], $data['duracion'], $data['publicado']);

        if($stmt->execute()) {
            return $this->db->insert_id;
        }

        return false;
    }

    public function update($id, $data) {
        $query = "UPDATE recursos SET categoria_id = ?, titulo = ?, descripcion = ?, contenido = ?, url = ?, formato = ?, duracion = ?, publicado = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("isssssiii", $data['categoria_id'], $data['titulo'], $data['descripcion'], $data['contenido'], $data['url'], $data['formato'], $data['duracion'], $data['publicado'], $id);
        return $stmt->execute();
    }

    public function getMasConsultados($limite) {
        $query = "SELECT titulo, consultas FROM recursos WHERE publicado = 1 AND consultas > 0 ORDER BY consultas DESC LIMIT ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $limite);
        $stmt->execute();
        $result = $stmt->get_result();
        $recursos = [];
        while ($row = $result->fetch_assoc()) {
            $recursos[] = $row;
        }
        return $recursos;
    }

    // Recursos agregados desde el lunes de esta semana y quién los agregó
    public function getNuevosSemana() {
        $query = "SELECT COUNT(*) AS total,
                         GROUP_CONCAT(DISTINCT CONCAT(u.nombre, ' ', u.apellidos) SEPARATOR ', ') AS autores
                  FROM recursos r
                  LEFT JOIN usuarios u ON u.id = r.usuario_id
                  WHERE r.created_at >= CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY";
        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }
}
