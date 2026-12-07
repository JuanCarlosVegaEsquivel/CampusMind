<?php
require_once '../app/config/Database.php';

// Códigos temporales para recuperar la contraseña (tabla recuperaciones)
class Recuperacion {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Crea un código nuevo que vence en 30 minutos y devuelve el código sin cifrar
    public function create($usuarioId) {
        // Si la persona ya había pedido otro código, ese deja de servir
        $query = "UPDATE recuperaciones SET usado = 1 WHERE usuario_id = ? AND usado = 0";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $usuarioId);
        $stmt->execute();

        $token = bin2hex(random_bytes(32));
        $tokenCifrado = hash('sha256', $token);

        $query = "INSERT INTO recuperaciones (usuario_id, token, expira) VALUES (?, ?, NOW() + INTERVAL 30 MINUTE)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("is", $usuarioId, $tokenCifrado);

        if ($stmt->execute()) {
            return $token;
        }
        return false;
    }

    // Busca un código que no se haya usado y que no esté vencido
    public function getValido($token) {
        $tokenCifrado = hash('sha256', $token);
        $query = "SELECT r.id, r.usuario_id, u.nombre
                  FROM recuperaciones r
                  JOIN usuarios u ON u.id = r.usuario_id
                  WHERE r.token = ? AND r.usado = 0 AND r.expira > NOW() AND u.activo = 1";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $tokenCifrado);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function marcarUsado($id) {
        $query = "UPDATE recuperaciones SET usado = 1 WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
