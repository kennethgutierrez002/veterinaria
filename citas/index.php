<?php

require_once "../config/conexion.php";
require_once "../clases/Cita.php";

$conexion = (new Conexion())->conectar();
$obj = new Cita($conexion);

if (isset($_GET['eliminar'])) {
    $obj->eliminar((int)$_GET['eliminar']);
}

$porPagina = 5;

$pagina = max(1, (int)($_GET['pagina'] ?? 1));

$total = $obj->contar();

$totalPaginas = max(1, ceil($total / $porPagina));

$pagina = min($pagina, $totalPaginas);

$inicio = ($pagina - 1) * $porPagina;

$datos = $obj->listar($inicio, $porPagina);

include "../includes/header.php";

?>

<h2>📅 Citas veterinarias</h2>

<a href="form.php"
   class="w3-button w3-deep-purple w3-round w3-margin-bottom">
   + Agregar cita
</a>

<div class="w3-responsive tabla w3-card">

<table class="w3-table-all">

<tr class="w3-purple">

<th>ID</th>
<th>Mascota</th>
<th>Cliente</th>
<th>Veterinario</th>
<th>Fecha</th>
<th>Hora</th>
<th>Motivo</th>
<th>Estado</th>
<th>Acciones</th>

</tr>

<?php while ($fila = $datos->fetch_assoc()): ?>

<tr>

<td>
<?= $fila['id_cita'] ?>
</td>

<td>
<?= htmlspecialchars($fila['mascota']) ?>
</td>

<td>
<?= htmlspecialchars($fila['cliente']) ?>
</td>

<td>
<?= htmlspecialchars($fila['veterinario']) ?>
</td>

<td>
<?= htmlspecialchars($fila['fecha']) ?>
</td>

<td>
<?= htmlspecialchars($fila['hora']) ?>
</td>

<td>
<?= htmlspecialchars($fila['motivo']) ?>
</td>

<td>
<?= htmlspecialchars($fila['estado']) ?>
</td>

<td>

<a href="form.php?id=<?= $fila['id_cita'] ?>"
   class="w3-button w3-blue w3-small w3-round">
   Editar
</a>

<a href="?eliminar=<?= $fila['id_cita'] ?>"
   onclick="return confirm('¿Eliminar esta cita?')"
   class="w3-button w3-red w3-small w3-round">
   Eliminar
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

<div class="w3-center w3-margin-top">

<?php for ($i = 1; $i <= $totalPaginas; $i++): ?>

<a href="?pagina=<?= $i ?>"
   class="w3-button
   <?= $i == $pagina ? 'w3-deep-purple' : 'w3-light-grey' ?>">

<?= $i ?>

</a>

<?php endfor; ?>

</div>

<?php

include "../includes/footer.php";

?>