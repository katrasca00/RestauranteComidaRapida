//http://localhost/PaginaWeb/view/
<?php
    $conexion = new mysqli("localhost","root","","restaurant");
    if($conexion->connect_error){
        die("error conexion");
    }
    //die("conexion realizada");
?>