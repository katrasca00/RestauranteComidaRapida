<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Entregas</title>
  <link rel="stylesheet" type="text/css" href="../CSS1/GestionDeEntregas.css">
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.rtl.min.css">
</head>
<body>
  <header class="encabezado">
    <h1>Gestión de Entregas</h1>
        <img src="../IMG/35703b18-43bb-4550-a453-cf199b9bab9b.png" alt="Logo" class="logo">
  </header>

  <main class="cuerpo">
    <section class="Entregas-section">
      <h2>Listado de Entregas para los clientes</h2>
      <table class="Entregas">
        <thead>
            <tr>
               <th>Pedido</th>
               <th>ID.Entregas</th>
               <th>Cliente</th>
               <th>Repartidor</th>
               <th>Fecha</th>
               <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <tr>
               <td>#001</td>
               <td>1</td>
               <td>AndresTorres</td>
               <td>Sofia Ramirez</td>
               <td>10/1/2025</td>
               <td>En Camino</td>
            </tr>
            <tr>
               <td>#002</td>
               <td>2</td>
               <td>Paola Gomez</td>
               <td>Sofia Ramirez</td>
               <td>10/1/2025</td>
               <td>Entregado</td>
            </tr>
            <tr>
               <td>#003</td>
               <td>3</td>
               <td>Camilo Rojas</td>
               <td>Julian Castro</td>
               <td>9/29/2025</td>
               <td>En Camino</td>
            </tr>
            <tr>
               <td>#004</td>
               <td>4</td>
               <td>Diana Perez</td>
               <td>Sofia Ramirez</td>
               <td>9/28/2025</td>
               <td>Entregado</td>
            </tr>
            <tr>
               <td>#005</td>
               <td>5</td>
               <td>Mateo Salazar</td>
               <td>Julian Castro</td>
               <td>9/28/2025</td>
               <td>Devuelto</td>
            </tr>   
        </tbody>
      </table>

    <footer class="back-link">
        <a href="Administrador.php" class="boton-dec">Volver al Menú de Administrador</a>
    </footer>

    </section>
</main>

</body>
</html>
