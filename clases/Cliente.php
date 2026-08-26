<?php
class Cliente {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($inicio, $limite) {
        $sql = "SELECT * FROM clientes ORDER BY id_cliente DESC LIMIT ?, ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ii", $inicio, $limite);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function contar() {
        return $this->conexion->query("SELECT COUNT(*) AS total FROM clientes")->fetch_assoc()['total'];
    }

    public function agregar($nombre, $apellido, $telefono, $correo, $direccion) {
        $sql = "INSERT INTO clientes(nombre, apellido, telefono, correo, direccion) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sssss", $nombre, $apellido, $telefono, $correo, $direccion);
        return $stmt->execute();
    }

    public function obtener($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM clientes WHERE id_cliente=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function editar($id, $nombre, $apellido, $telefono, $correo, $direccion) {
        $sql = "UPDATE clientes SET nombre=?, apellido=?, telefono=?, correo=?, direccion=? WHERE id_cliente=?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sssssi", $nombre, $apellido, $telefono, $correo, $direccion, $id);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM clientes WHERE id_cliente=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
