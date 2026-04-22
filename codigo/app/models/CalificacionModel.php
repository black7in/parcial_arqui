<?php
class CalificacionModel {
    private int      $id;
    private int      $linkId;
    private int      $puntaje;
    private string   $comentario;
    private string   $fecha;
    private Database $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function obtenerPromedio(int $usuarioId): float {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'SELECT AVG(c.puntaje) AS promedio
             FROM calificacion c
             JOIN link_calificacion lc ON c.link_id = lc.id
             WHERE lc.usuario_id = ?'
        );
        $stmt->bind_param('i', $usuarioId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return round((float)($row['promedio'] ?? 0), 1);
    }

    public function registrar(int $linkId, int $puntaje, string $comentario): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'INSERT INTO calificacion (link_id, puntaje, comentario) VALUES (?, ?, ?)'
        );
        $stmt->bind_param('iis', $linkId, $puntaje, $comentario);
        return $stmt->execute();
    }

    public function validarPuntaje(int $puntaje): bool {
        return $puntaje >= 1 && $puntaje <= 5;
    }
}
