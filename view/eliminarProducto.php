<?php

require_once "config.php";

$id = $_GET['id'];

$sql = "DELETE FROM productos WHERE id_producto=$id";

$conexion->query($sql);

header("Location: GestionDeProductos.php");

?>