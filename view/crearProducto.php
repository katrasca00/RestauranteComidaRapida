<?php
require_once "config.php";

if($_POST){

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$categoria = $_POST['categoria'];
$disponible = $_POST['disponible'];

$sql = "INSERT INTO productos(nombre,precio,id_categoria,disponible)
VALUES('$nombre','$precio','$categoria','$disponible')";

$conexion->query($sql);

header("Location: GestionDeProductos.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Crear Producto</title>
<link rel="stylesheet" href="../css/bootstrap.rtl.min.css">
</head>

<body>

<div class="container mt-5">

<h2>Crear Producto</h2>

<form method="POST">

<label>Nombre</label>
<input type="text" name="nombre" class="form-control" required>

<label>Precio</label>
<input type="number" name="precio" class="form-control" required>

<label>Categoria</label>
<input type="number" name="categoria" class="form-control" required>

<label>Disponible</label>

<select name="disponible" class="form-control">
<option value="1">Si</option>
<option value="0">No</option>
</select>

<br>

<button class="btn btn-success">Guardar</button>

<a href="GestionDeProductos.php" class="btn btn-secondary">
Cancelar
</a>

</form>

</div>

</body>
</html>