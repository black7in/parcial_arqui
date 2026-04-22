<?php
class MateriaModel {
    private int      $id;
    private string   $sigla;
    private string   $nombre;
    private Database $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function obtenerActivas(): array {
        $result = $this->db->ejecutarQuery(
            'SELECT * FROM materia ORDER BY nombre ASC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerTodas(): array {
        $result = $this->db->ejecutarQuery(
            'SELECT * FROM materia ORDER BY sigla ASC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId(int $id): array|false {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('SELECT * FROM materia WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: false;
    }

    public function crear(array $datos): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('INSERT INTO materia (sigla, nombre) VALUES (?, ?)');
        $stmt->bind_param('ss', $datos['sigla'], $datos['nombre']);
        return $stmt->execute();
    }

    public function actualizar(array $datos): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('UPDATE materia SET sigla = ?, nombre = ? WHERE id = ?');
        $stmt->bind_param('ssi', $datos['sigla'], $datos['nombre'], $datos['id']);
        return $stmt->execute();
    }

    public function validarDatos(array $datos): bool {
        if (empty(trim($datos['sigla'] ?? ''))) return false;
        if (empty(trim($datos['nombre'] ?? ''))) return false;
        return true;
    }

    public function existeSigla(string $sigla, int $excludeId = 0): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('SELECT id FROM materia WHERE sigla = ? AND id != ?');
        $stmt->bind_param('si', $sigla, $excludeId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
