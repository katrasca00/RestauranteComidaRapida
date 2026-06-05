//http://localhost/PaginaWeb/view/
<?php
    $conexion = new mysqli("sqlXXX.infinityfree.com", "if0_41960209", "ProyectoSena26", "if0_41960209_comidarapida");
    if($conexion->connect_error){
        die("error conexion");
    }
?>