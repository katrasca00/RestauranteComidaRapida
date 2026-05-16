
<?php

function obtenerProductos(){

global $conexion;

$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);

return $resultado;

}

?>