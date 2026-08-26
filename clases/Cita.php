<?php
class Cita {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($inicio, $limite) {
        $sql = "SELECT c.*,
                m.nombre AS mascota,
                CONCAT(cl.nombre, ' ', cl.apellido) AS cliente,
                CONCAT(v.nombre, ' ', v.apellido) AS veterinario
                FROM citas c
                INNER JOIN mascotas m ON c.id_mascota = m.id_mascota
                INNER JOIN clientes cl ON m.id_cliente = cl.id_cliente
                INNER JOIN veterinarios v ON c.id_veterinario = v.id_veterinario
                ORDER BY c.fecha DESC, c.hora DESC
                LIMIT ?, ?";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ii", $inicio, $limite);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function contar() {
        $resultado = $this->conexion->query(
            "SELECT COUNT(*) AS total FROM citas"
        );

        return $resultado->fetch_assoc()['total'];
    }

    public function mascotas() {
        return $this->conexion->query(
            "SELECT m.id_mascota, m.nombre,
                    CONCAT(c.nombre, ' ', c.apellido) AS cliente
             FROM mascotas m
             INNER JOIN clientes c ON m.id_cliente = c.id_cliente
             ORDER BY m.nombre"
        );
    }

    public function veterinarios() {
        return $this->conexion->query(
            "SELECT * FROM veterinarios
             ORDER BY nombre, apellido"
        );
    }

    public function agregar($id_mascota, $id_veterinario, $fecha, $hora, $motivo, $estado) {

        $sql = "INSERT INTO citas
                (id_mascota, id_veterinario, fecha, hora, motivo, estado)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "iissss",
            $id_mascota,
            $id_veterinario,
            $fecha,
            $hora,
            $motivo,
            $estado
        );

        return $stmt->execute();
    }

    public function obtener($id) {

        $stmt = $this->conexion->prepare(
            "SELECT * FROM citas WHERE id_cita = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function editar(
        $id,
        $id_mascota,
        $id_veterinario,
        $fecha,
        $hora,
        $motivo,
        $estado
    ) {

        $sql = "UPDATE citas SET
                id_mascota = ?,
                id_veterinario = ?,
                fecha = ?,
                hora = ?,
                motivo = ?,
                estado = ?
                WHERE id_cita = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "iissssi",
            $id_mascota,
            $id_veterinario,
            $fecha,
            $hora,
            $motivo,
            $estado,
            $id
        );

        return $stmt->execute();
    }

    public function eliminar($id) {

        $stmt = $this->conexion->prepare(
            "DELETE FROM citas WHERE id_cita = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
?>