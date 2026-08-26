<?php
class Conexion {
    private $servidor = "localhost";
    private $usuario = "root";
    private $password = "";
    private $bd = "veterinaria2";

    public function conectar() {
        $conexion = new mysqli($this->servidor, $this->usuario, $this->password, $this->bd);
        if ($conexion->connect_error) {
            die("Error de conexión: " . $conexion->connect_error);
        }
        $conexion->set_charset("utf8");
        return $conexion;
    }
}
?>
