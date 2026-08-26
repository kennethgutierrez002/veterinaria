<?php
class Veterinario {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($inicio, $limite) {
        $sql = "SELECT * FROM veterinarios ORDER BY id_veterinario DESC LIMIT ?, ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ii", $inicio, $limite);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function contar() {
        return $this->conexion->query("SELECT COUNT(*) AS total FROM veterinarios")->fetch_assoc()['total'];
    }

    public function agregar($nombre, $apellido, $especialidad, $telefono, $correo) {
        $sql = "INSERT INTO veterinarios(nombre, apellido, especialidad, telefono, correo) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sssss", $nombre, $apellido, $especialidad, $telefono, $correo);
        return $stmt->execute();
    }

    public function obtener($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM veterinarios WHERE id_veterinario=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function editar($id, $nombre, $apellido, $especialidad, $telefono, $correo) {
        $sql = "UPDATE veterinarios SET nombre=?, apellido=?, especialidad=?, telefono=?, correo=? WHERE id_veterinario=?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sssssi", $nombre, $apellido, $especialidad, $telefono, $correo, $id);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM veterinarios WHERE id_veterinario=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
