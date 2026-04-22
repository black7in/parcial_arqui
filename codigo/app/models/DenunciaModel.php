<?php
class DenunciaModel {
    private int      $id;
    private int      $denuncianteId;
    private int      $denunciadoId;
    private string   $motivo;
    private string   $descripcion;
    private string   $estado;
    private string   $fecha;
    private Database $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function registrar(array $datos): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'INSERT INTO denuncia (denunciante_id, denunciado_id, motivo, descripcion)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('iiss',
            $datos['denunciante_id'], $datos['denunciado_id'],
            $datos['motivo'], $datos['descripcion']
        );
        return $stmt->execute();
    }

    public function validarDatos(array $datos): bool {
        if (empty($datos['denunciado_id'])) return false;
        if (empty(trim($datos['motivo'] ?? ''))) return false;
        if (empty(trim($datos['descripcion'] ?? ''))) return false;
        if ($datos['denunciante_id'] == $datos['denunciado_id']) return false;
        return true;
    }

    public function obtenerPendientes(): array {
        $result = $this->db->ejecutarQuery(
            'SELECT d.*,
                    u1.nombre AS denunciante_nombre,
                    u2.nombre AS denunciado_nombre
             FROM denuncia d
             JOIN usuario u1 ON d.denunciante_id = u1.id
             JOIN usuario u2 ON d.denunciado_id  = u2.id
             ORDER BY d.fecha DESC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId(int $id): array|false {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'SELECT d.*,
                    u1.nombre AS denunciante_nombre,
                    u2.nombre AS denunciado_nombre,
                    u2.id     AS denunciado_id_ref
             FROM denuncia d
             JOIN usuario u1 ON d.denunciante_id = u1.id
             JOIN usuario u2 ON d.denunciado_id  = u2.id
             WHERE d.id = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: false;
    }

    public function cambiarEstado(int $id, string $estado): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('UPDATE denuncia SET estado = ? WHERE id = ?');
        $stmt->bind_param('si', $estado, $id);
        return $stmt->execute();
    }
}
