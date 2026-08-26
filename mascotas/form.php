<?php
require_once "../config/conexion.php";
require_once "../clases/Mascota.php";
$conexion=(new Conexion())->conectar(); $obj=new Mascota($conexion);
$id=(int)($_GET['id']??0); $datos=$id?$obj->obtener($id):null;
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0); $nombre=trim($_POST['nombre']); $especie=trim($_POST['especie']);
    $raza=trim($_POST['raza']); $edad=(int)$_POST['edad']; $sexo=trim($_POST['sexo']); $cliente=(int)$_POST['id_cliente'];
    if($id) $obj->editar($id,$nombre,$especie,$raza,$edad,$sexo,$cliente);
    else $obj->agregar($nombre,$especie,$raza,$edad,$sexo,$cliente);
    header("Location: index.php"); exit;
}
$clientes=$obj->clientes();
include "../includes/header.php";
?>
<div class="w3-card w3-white w3-padding-24 formulario">
<h2><?= $id?'Editar mascota':'Nueva mascota' ?></h2>
<form method="post">
<input type="hidden" name="id" value="<?= $id ?>">
<label>Nombre</label><input class="w3-input w3-border w3-margin-bottom" name="nombre" required value="<?= htmlspecialchars($datos['nombre']??'') ?>">
<label>Especie</label><select class="w3-select w3-border w3-margin-bottom" name="especie"><option>Perro</option><option>Gato</option><option>Ave</option><option>Otro</option></select>
<label>Raza</label><input class="w3-input w3-border w3-margin-bottom" name="raza" value="<?= htmlspecialchars($datos['raza']??'') ?>">
<label>Edad</label><input class="w3-input w3-border w3-margin-bottom" type="number" min="0" name="edad" value="<?= $datos['edad']??0 ?>">
<label>Sexo</label><select class="w3-select w3-border w3-margin-bottom" name="sexo"><option>Macho</option><option>Hembra</option></select>
<label>Cliente</label><select class="w3-select w3-border w3-margin-bottom" name="id_cliente" required>
<?php while($c=$clientes->fetch_assoc()): ?><option value="<?= $c['id_cliente'] ?>" <?= (($datos['id_cliente']??0)==$c['id_cliente'])?'selected':'' ?>><?= htmlspecialchars($c['nombre'].' '.$c['apellido']) ?></option><?php endwhile; ?>
</select>
<button class="w3-button w3-deep-purple w3-round">Guardar</button>
<a href="index.php" class="w3-button w3-light-grey w3-round">Cancelar</a>
</form></div>
<?php include "../includes/footer.php"; ?>
