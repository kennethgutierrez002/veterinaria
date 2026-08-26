<?php

require_once "../config/conexion.php";
require_once "../clases/Cita.php";

$conexion = (new Conexion())->conectar();

$obj = new Cita($conexion);

$id = (int)($_GET['id'] ?? 0);

$datos = $id ? $obj->obtener($id) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['id'] ?? 0);

    $id_mascota = (int)$_POST['id_mascota'];

    $id_veterinario = (int)$_POST['id_veterinario'];

    $fecha = $_POST['fecha'];

    $hora = $_POST['hora'];

    $motivo = trim($_POST['motivo']);

    $estado = $_POST['estado'];

    if ($id) {

        $obj->editar(
            $id,
            $id_mascota,
            $id_veterinario,
            $fecha,
            $hora,
            $motivo,
            $estado
        );

    } else {

        $obj->agregar(
            $id_mascota,
            $id_veterinario,
            $fecha,
            $hora,
            $motivo,
            $estado
        );
    }

    header("Location: index.php");

    exit;
}

$mascotas = $obj->mascotas();

$veterinarios = $obj->veterinarios();

include "../includes/header.php";

?>

<div class="w3-card w3-white w3-padding-24 formulario">

<h2>
<?= $id ? "Editar cita" : "Nueva cita" ?>
</h2>

<form method="POST">

<input type="hidden"
       name="id"
       value="<?= $id ?>">

<label>Mascota</label>

<select name="id_mascota"
        class="w3-select w3-border w3-margin-bottom"
        required>

<?php while ($m = $mascotas->fetch_assoc()): ?>

<option value="<?= $m['id_mascota'] ?>"
<?= (($datos['id_mascota'] ?? 0) == $m['id_mascota'])
    ? 'selected'
    : '' ?>>

<?= htmlspecialchars(
    $m['nombre'] . " - " . $m['cliente']
) ?>

</option>

<?php endwhile; ?>

</select>


<label>Veterinario</label>

<select name="id_veterinario"
        class="w3-select w3-border w3-margin-bottom"
        required>

<?php while ($v = $veterinarios->fetch_assoc()): ?>

<option value="<?= $v['id_veterinario'] ?>"
<?= (($datos['id_veterinario'] ?? 0)
    == $v['id_veterinario'])
    ? 'selected'
    : '' ?>>

<?= htmlspecialchars(
    $v['nombre'] . " " . $v['apellido']
) ?>

</option>

<?php endwhile; ?>

</select>


<label>Fecha</label>

<input type="date"
       name="fecha"
       class="w3-input w3-border w3-margin-bottom"
       value="<?= htmlspecialchars($datos['fecha'] ?? '') ?>"
       required>


<label>Hora</label>

<input type="time"
       name="hora"
       class="w3-input w3-border w3-margin-bottom"
       value="<?= htmlspecialchars($datos['hora'] ?? '') ?>"
       required>


<label>Motivo</label>

<input type="text"
       name="motivo"
       class="w3-input w3-border w3-margin-bottom"
       value="<?= htmlspecialchars($datos['motivo'] ?? '') ?>"
       required>


<label>Estado</label>

<select name="estado"
        class="w3-select w3-border w3-margin-bottom">

<option value="Pendiente">Pendiente</option>

<option value="Confirmada">Confirmada</option>

<option value="Atendida">Atendida</option>

<option value="Cancelada">Cancelada</option>

</select>


<button type="submit"
        class="w3-button w3-deep-purple w3-round">

Guardar

</button>

<a href="index.php"
   class="w3-button w3-light-grey w3-round">

Cancelar

</a>

</form>

</div>

<?php

include "../includes/footer.php";

?>