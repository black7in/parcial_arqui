<?php
class Database {
    private string  $host     = 'localhost';
    private string  $user     = 'root';
    private string  $password = 'ascent';
    private string  $dbname   = 'parcialarqui';
    private ?mysqli $conexion  = null;

    public function getConexion(): mysqli {
        if ($this->conexion === null) {
            $this->conexion = new mysqli($this->host, $this->user, $this->password, $this->dbname);
            if ($this->conexion->connect_error) {
                die('Error de conexion: ' . $this->conexion->connect_error);
            }
            $this->conexion->set_charset('utf8mb4');
        }
        return $this->conexion;
    }

    public function ejecutarQuery(string $sql): mixed {
        return $this->getConexion()->query($sql);
    }

    public function cerrarConexion(): void {
        if ($this->conexion !== null) {
            $this->conexion->close();
            $this->conexion = null;
        }
    }
}
