<?php
class UsuarioModel {
    private int      $id;
    private string   $nombre;
    private string   $email;
    private string   $password;
    private string   $rol;
    private string   $estado;
    private string   $fechaRegistro;
    private Database $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function buscarPorId(int $id): array|false {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('SELECT * FROM usuario WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: false;
    }

    public function buscarPorEmail(string $email): array|false {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('SELECT * FROM usuario WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: false;
    }

    public function actualizar(array $datos): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('UPDATE usuario SET nombre = ?, email = ?, contacto = ? WHERE id = ?');
        $stmt->bind_param('sssi', $datos['nombre'], $datos['email'], $datos['contacto'], $datos['id']);
        return $stmt->execute();
    }

    public function crear(array $datos): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('INSERT INTO usuario (nombre, email, password) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $datos['nombre'], $datos['email'], $datos['password']);
        return $stmt->execute();
    }

    public function actualizarPassword(int $id, string $hash): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('UPDATE usuario SET password = ? WHERE id = ?');
        $stmt->bind_param('si', $hash, $id);
        return $stmt->execute();
    }

    public function validarDatos(array $datos): bool {
        if (empty(trim($datos['nombre'] ?? ''))) return false;
        if (empty(trim($datos['email'] ?? ''))) return false;
        if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) return false;
        return true;
    }

    public function obtenerTodos(): array {
        $result = $this->db->ejecutarQuery(
            'SELECT * FROM usuario ORDER BY fechaRegistro DESC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function cambiarEstado(int $id, string $estado): bool {
        $conn = $this->db->getConexion();
        $stmt = $conn->prepare('UPDATE usuario SET estado = ? WHERE id = ?');
        $stmt->bind_param('si', $estado, $id);
        return $stmt->execute();
    }
}
