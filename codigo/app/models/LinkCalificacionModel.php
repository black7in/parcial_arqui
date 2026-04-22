<?php
class LinkCalificacionModel {
    private int      $id;
    private int      $usuarioId;
    private string   $token;
    private string   $fechaExpira;
    private bool     $usado;
    private Database $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function generarLink(int $usuarioId): string {
        $token      = bin2hex(random_bytes(32));
        $fechaExpira = date('Y-m-d H:i:s', strtotime('+7 days'));
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'INSERT INTO link_calificacion (usuario_id, token, fechaExpira) VALUES (?, ?, ?)'
        );
        $stmt->bind_param('iss', $usuarioId, $token, $fechaExpira);
        $stmt->execute();
        return $token;
    }

    public function buscarPorToken(string $token): array|false {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('SELECT * FROM link_calificacion WHERE token = ?');
        $stmt->bind_param('s', $token);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: false;
    }

    public function marcarComoUsado(int $id): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('UPDATE link_calificacion SET usado = 1 WHERE id = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function estaVigente(int $id): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'SELECT id FROM link_calificacion WHERE id = ? AND usado = 0 AND fechaExpira > NOW()'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function validarToken(string $token): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'SELECT id FROM link_calificacion WHERE token = ? AND usado = 0 AND fechaExpira > NOW()'
        );
        $stmt->bind_param('s', $token);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
