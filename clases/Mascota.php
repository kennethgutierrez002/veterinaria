<?php
class Mascota {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($inicio, $limite) {
        $sql = "SELECT m.*, CONCAT(c.nombre, ' ', c.apellido) AS cliente
                FROM mascotas m
                INNER JOIN clientes c ON m.id_cliente=c.id_cliente
                ORDER BY m.id_mascota DESC LIMIT ?, ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ii", $inicio, $limite);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function contar() {
        return $this->conexion->query("SELECT COUNT(*) AS total FROM mascotas")->fetch_assoc()['total'];
    }

    public function clientes() {
        return $this->conexion->query("SELECT * FROM clientes ORDER BY nombre");
    }

    public function agregar($nombre, $especie, $raza, $edad, $sexo, $id_cliente) {
        $sql = "INSERT INTO mascotas(nombre, especie, raza, edad, sexo, id_cliente) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sssisi", $nombre, $especie, $raza, $edad, $sexo, $id_cliente);
        return $stmt->execute();
    }

    public function obtener($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM mascotas WHERE id_mascota=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function editar($id, $nombre, $especie, $raza, $edad, $sexo, $id_cliente) {
        $sql = "UPDATE mascotas SET nombre=?, especie=?, raza=?, edad=?, sexo=?, id_cliente=? WHERE id_mascota=?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sssissi", $nombre, $especie, $raza, $edad, $sexo, $id_cliente, $id);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM mascotas WHERE id_mascota=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
