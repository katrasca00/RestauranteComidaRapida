<?php

require_once "config.php";

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$id_categoria = $_POST['id_categoria'];

$disponible = isset($_POST['disponible']) ? 1 : 0;

$sql = "UPDATE productos 
SET nombre='$nombre',
precio='$precio',
id_categoria='$id_categoria',
disponible='$disponible'
WHERE id_producto=$id";

$conexion->query($sql);

header("Location: GestionDeProductos.php");

?> 