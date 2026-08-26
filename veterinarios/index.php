<?php
require_once "../config/conexion.php";
require_once "../clases/Veterinario.php";
$conexion=(new Conexion())->conectar(); $obj=new Veterinario($conexion);
if(isset($_GET['eliminar'])) $obj->eliminar((int)$_GET['eliminar']);
$porPagina=5; $pagina=max(1,(int)($_GET['pagina']??1)); $total=$obj->contar();
$totalPaginas=max(1,ceil($total/$porPagina)); $pagina=min($pagina,$totalPaginas);
$datos=$obj->listar(($pagina-1)*$porPagina,$porPagina);
include "../includes/header.php";
?>
<h2>🩺 Veterinarios</h2>
<a href="form.php" class="w3-button w3-deep-purple w3-round w3-margin-bottom">+ Agregar veterinario</a>
<div class="w3-responsive tabla w3-card">
<table class="w3-table-all">
<tr class="w3-purple"><th>ID</th><th>Nombre</th><th>Especialidad</th><th>Teléfono</th><th>Correo</th><th>Acciones</th></tr>
<?php while($fila=$datos->fetch_assoc()): ?>
<tr><td><?= $fila['id_veterinario'] ?></td>
<td><?= htmlspecialchars($fila['nombre'].' '.$fila['apellido']) ?></td>
<td><?= htmlspecialchars($fila['especialidad']) ?></td>
<td><?= htmlspecialchars($fila['telefono']) ?></td>
<td><?= htmlspecialchars($fila['correo']) ?></td>
<td><a class="w3-button w3-small w3-blue w3-round" href="form.php?id=<?= $fila['id_veterinario'] ?>">Editar</a>
<a class="w3-button w3-small w3-red w3-round" onclick="return confirm('¿Eliminar este veterinario?')" href="?eliminar=<?= $fila['id_veterinario'] ?>">Eliminar</a></td></tr>
<?php endwhile; ?>
</table></div>
<div class="w3-center w3-margin-top paginacion">
<?php for($i=1;$i<=$totalPaginas;$i++): ?><a class="w3-button <?= $i==$pagina?'w3-deep-purple':'w3-light-grey' ?>" href="?pagina=<?= $i ?>"><?= $i ?></a><?php endfor; ?>
</div>
<?php include "../includes/footer.php"; ?>
