<?php
class OfertaModel {
    private int      $id;
    private int      $usuarioId;
    private int      $materiaId;
    private string   $descripcion;
    private float    $precioPersonal;
    private float    $precioGrupal;
    private int      $maxPersonas;
    private string   $estado;
    private Database $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function crear(array $datos): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'INSERT INTO oferta (usuario_id, materia_id, descripcion, precioPersonal, precioGrupal, maxPersonas)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $pp = $datos['precioPersonal'] ?: null;
        $pg = $datos['precioGrupal']   ?: null;
        $mp = $datos['maxPersonas']    ?: null;
        $stmt->bind_param('iisddi', $datos['usuario_id'], $datos['materia_id'], $datos['descripcion'], $pp, $pg, $mp);
        return $stmt->execute();
    }

    public function actualizar(array $datos): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'UPDATE oferta SET materia_id = ?, descripcion = ?, precioPersonal = ?, precioGrupal = ?, maxPersonas = ?
             WHERE id = ? AND usuario_id = ?'
        );
        $pp = $datos['precioPersonal'] ?: null;
        $pg = $datos['precioGrupal']   ?: null;
        $mp = $datos['maxPersonas']    ?: null;
        $stmt->bind_param('isddiii', $datos['materia_id'], $datos['descripcion'], $pp, $pg, $mp, $datos['id'], $datos['usuario_id']);
        return $stmt->execute();
    }

    public function eliminar(int $id): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('DELETE FROM oferta WHERE id = ? AND usuario_id = ?');
        $stmt->bind_param('ii', $id, $_SESSION['usuario_id']);
        return $stmt->execute();
    }

    public function buscarPorUsuario(int $usuarioId): array {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'SELECT o.*, m.nombre AS materia_nombre, m.sigla
             FROM oferta o JOIN materia m ON o.materia_id = m.id
             WHERE o.usuario_id = ? ORDER BY o.id DESC'
        );
        $stmt->bind_param('i', $usuarioId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId(int $id): array|false {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare(
            'SELECT o.*, m.nombre AS materia_nombre, m.sigla, u.nombre AS aux_nombre, u.email AS aux_email
             FROM oferta o
             JOIN materia m ON o.materia_id = m.id
             JOIN usuario u ON o.usuario_id = u.id
             WHERE o.id = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: false;
    }

    public function validarDatos(array $datos): bool {
        if (empty($datos['materia_id'])) return false;
        if (empty(trim($datos['descripcion'] ?? ''))) return false;
        if (empty($datos['precioPersonal']) && empty($datos['precioGrupal'])) return false;
        return true;
    }

    public function buscarPorFiltros(?int $materiaId = null): array {
        $conn = $this->db->getConexion();
        $sql = 'SELECT o.*, m.nombre AS materia_nombre, m.sigla, u.nombre AS aux_nombre
                FROM oferta o
                JOIN materia m ON o.materia_id = m.id
                JOIN usuario u ON o.usuario_id = u.id
                WHERE o.estado = "activo" AND u.estado = "activo"';
        if ($materiaId) {
            $stmt = $conn->prepare($sql . ' AND o.materia_id = ? ORDER BY o.id DESC');
            $stmt->bind_param('i', $materiaId);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        $result = $conn->query($sql . ' ORDER BY o.id DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
