<?php
require_once "../config/conexion.php";
require_once "../clases/Cliente.php";
$conexion = (new Conexion())->conectar();
$obj = new Cliente($conexion);
$id = (int)($_GET['id'] ?? 0);
$datos = $id ? $obj->obtener($id) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);
    $direccion = trim($_POST['direccion']);
    if ($id) $obj->editar($id,$nombre,$apellido,$telefono,$correo,$direccion);
    else $obj->agregar($nombre,$apellido,$telefono,$correo,$direccion);
    header("Location: index.php");
    exit;
}
include "../includes/header.php";
?>
<div class="w3-card w3-white w3-padding-24 formulario">
<h2><?= $id ? 'Editar cliente' : 'Nuevo cliente' ?></h2>
<form method="post">
<input type="hidden" name="id" value="<?= $id ?>">
<label>Nombre</label><input class="w3-input w3-border w3-margin-bottom" name="nombre" required value="<?= htmlspecialchars($datos['nombre'] ?? '') ?>">
<label>Apellido</label><input class="w3-input w3-border w3-margin-bottom" name="apellido" required value="<?= htmlspecialchars($datos['apellido'] ?? '') ?>">
<label>Teléfono</label><input class="w3-input w3-border w3-margin-bottom" name="telefono" value="<?= htmlspecialchars($datos['telefono'] ?? '') ?>">
<label>Correo</label><input class="w3-input w3-border w3-margin-bottom" type="email" name="correo" value="<?= htmlspecialchars($datos['correo'] ?? '') ?>">
<label>Dirección</label><input class="w3-input w3-border w3-margin-bottom" name="direccion" value="<?= htmlspecialchars($datos['direccion'] ?? '') ?>">
<button class="w3-button w3-deep-purple w3-round">Guardar</button>
<a href="index.php" class="w3-button w3-light-grey w3-round">Cancelar</a>
</form></div>
<?php include "../includes/footer.php"; ?>
