<?php
require_once "config.php";
require_once "../modell/productos.php";

$productos = obtenerProductos();
?>

<?php
// NUEVO: conexión a la base de datos
$conexion = new mysqli("localhost","root","","restaurant");

if($conexion->connect_error){
  die("Error de conexión");
}

// NUEVO: consulta a la tabla producto
$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Productos</title>

  <!-- ESTO NO CAMBIA -->
  <link rel="stylesheet" type="text/css" href="../CSS1/GestionProductos.css">
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.rtl.min.css">
</head>

<body>

<header class="encabezado">
  <h1>Gestión de Productos</h1>
  <img src="../IMG/35703b18-43bb-4550-a453-cf199b9bab9b.png" alt="Logo" class="logo">
</header>

<main class="cuerpo">
<section class="product-section">

<h2>Lista de Productos</h2>
<p>Administra los productos disponibles en QuickBite Express:</p>

<table class="product-table">

<thead>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Precio</th>
<th>Categoría</th>
<th>Disponible</th>
<th>Acciones</th>
</tr>
</thead>

<tbody>

<?php
// NUEVO: llenar la tabla con datos de MySQL
while($fila = $resultado->fetch_assoc()){
?>

<tr>

<td><?php echo $fila['id_producto']; ?></td>

<td><?php echo $fila['nombre']; ?></td>

<td>$<?php echo $fila['precio']; ?></td>

<td><?php echo $fila['id_categoria']; ?></td>

<td>
<input type="checkbox"
<?php if($fila['disponible']==1) echo "checked"; ?>>
</td>

<td>

<a href="editarProducto.php?id=<?php echo $fila['id_producto']; ?>"
class="btn btn-warning btn-sm">Editar</a>

<a href="eliminarProducto.php?id=<?php echo $fila['id_producto']; ?>"
class="btn btn-danger btn-sm">Eliminar</a>

</td>

</tr>

<?php } ?>

</tbody>
</table>

<div class="Crear">

<!-- ESTO SOLO CAMBIA EL LINK -->
<a href="crearProducto.php" class="boton-dec">Crear nuevo producto</a>

<a href="Administrador.php" class="boton-dec">Volver al Menú de Administrador</a>

</div>

</section>
</main>

</body>
</html>