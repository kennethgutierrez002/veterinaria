<?php
require_once "../config/conexion.php";
require_once "../clases/Veterinario.php";
$conexion=(new Conexion())->conectar(); $obj=new Veterinario($conexion);
$id=(int)($_GET['id']??0); $datos=$id?$obj->obtener($id):null;
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0); $nombre=trim($_POST['nombre']); $apellido=trim($_POST['apellido']);
    $especialidad=trim($_POST['especialidad']); $telefono=trim($_POST['telefono']); $correo=trim($_POST['correo']);
    if($id) $obj->editar($id,$nombre,$apellido,$especialidad,$telefono,$correo);
    else $obj->agregar($nombre,$apellido,$especialidad,$telefono,$correo);
    header("Location: index.php"); exit;
}
include "../includes/header.php";
?>
<div class="w3-card w3-white w3-padding-24 formulario">
<h2><?= $id?'Editar veterinario':'Nuevo veterinario' ?></h2>
<form method="post">
<input type="hidden" name="id" value="<?= $id ?>">
<label>Nombre</label><input class="w3-input w3-border w3-margin-bottom" name="nombre" required value="<?= htmlspecialchars($datos['nombre']??'') ?>">
<label>Apellido</label><input class="w3-input w3-border w3-margin-bottom" name="apellido" required value="<?= htmlspecialchars($datos['apellido']??'') ?>">
<label>Especialidad</label><input class="w3-input w3-border w3-margin-bottom" name="especialidad" value="<?= htmlspecialchars($datos['especialidad']??'') ?>">
<label>Teléfono</label><input class="w3-input w3-border w3-margin-bottom" name="telefono" value="<?= htmlspecialchars($datos['telefono']??'') ?>">
<label>Correo</label><input class="w3-input w3-border w3-margin-bottom" type="email" name="correo" value="<?= htmlspecialchars($datos['correo']??'') ?>">
<button class="w3-button w3-deep-purple w3-round">Guardar</button>
<a href="index.php" class="w3-button w3-light-grey w3-round">Cancelar</a>
</form></div>
<?php include "../includes/footer.php"; ?>
