<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio de Sesión</title>
  <link rel="stylesheet" type="text/css" href="../CSS1/EstilosIniciarSesion.css">
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.rtl.min.css">
</head>
<body>

  <div class="login-container">

    <h2 class="login-title">Iniciar Sesión</h2>

    <form action="#" method="POST"><!--aun no se puede enviar a ningun lado-->
      <input type="text" class="form-input" name="username" placeholder="Nombre de Usuario" required>
      <input type="password" class="form-input" name="password" placeholder="Contraseña" required>
      <a href="MenuClientes.php" class="boton-dec">Cliente</a>
      <a href="Administrador.php" class="boton-dec">Administrador</a>
    </form>

    <div class="links">
      <a href="OlvideMiContraseña.php">¿Olvidaste tu contraseña?</a><br>
      <a href="Registrar.php">Crear una cuenta nueva</a>
    </div>

  </div>

</body>
</html>
