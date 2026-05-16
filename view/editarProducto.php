<?php
require_once "config.php";

$id = $_GET['id'];

$sql = "SELECT * FROM productos WHERE id_producto=$id";
$resultado = $conexion->query($sql);
$producto = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>Editar Producto</title>

<link rel="stylesheet" href="../CSS1/editarProductos.css">

</head>

<body>

<h2>Actualizar Producto</h2>

<form action="actualizarProducto.php" method="POST">

<input type="hidden" name="id" value="<?php echo $producto['id_producto']; ?>">

<label>Nombre</label>
<input type="text" name="nombre" value="<?php echo $producto['nombre']; ?>">

<label>Precio</label>
<input type="number" name="precio" value="<?php echo $producto['precio']; ?>">

<label>Categoría</label>
<input type="number" name="id_categoria" value="<?php echo $producto['id_categoria']; ?>">

<label>Disponible</label>
<input type="checkbox" name="disponible"
<?php if($producto['disponible']==1) echo "checked"; ?>>

<button type="submit">Actualizar</button>

</form>

</body>
</html>