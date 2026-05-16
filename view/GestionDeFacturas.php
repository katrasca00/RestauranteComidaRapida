<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Pedidos</title>
  <link rel="stylesheet" type="text/css" href="../CSS1/GestionDeFacturas.css">
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.rtl.min.css">
</head>
<body>
  <header class="encabezado">
    <h1>Gestión de Facturas</h1>
        <img src="../IMG/35703b18-43bb-4550-a453-cf199b9bab9b.png" alt="Logo" class="logo">
  </header>

  <main class="cuerpo">
    <section class="pedido-section">
      <h2>Listado de Facturas de los clientes</h2>

      <table class="Facturas-section">
        <thead>
            <tr>
               <th>N°Factura</th>
               <th>Pedido</th>
               <th>Cliente</th>
               <th>Total</th>
               <th>impuesto</th>
               <th>descuento</th>
               <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <tr>
               <td>#001</td>
               <td>1</td>
               <td>AndresTorres</td>
               <td>$20.000</td>
               <td>$3.200</td>
               <td>$0</td>
               <td>10/1/2025</td>
            </tr>
            <tr>
               <td>#002</td>
               <td>2</td>
               <td>Paola Gomez</td>
               <td>$20.000</td>
               <td>$3.200</td>
               <td>$0</td>
               <td>10/1/2025</td>
            </tr>
            <tr>
               <td>#003</td>
               <td>3</td>
               <td>Camilo Rojas</td>
               <td>$23.000</td>
               <td>$3.680</td>
               <td>$1.00</td>
               <td>9/29/2025</td>
            </tr>
            <tr>
               <td>#004</td>
               <td>4</td>
               <td>Diana Perez</td>
               <td>$7.000</td>
               <td>$1.120</td>
               <td>$0</td>
               <td>9/28/2025</td>
            </tr>
            <tr>
               <td>#005</td>
               <td>5</td>
               <td>Mateo Salazar</td>
               <td>$0.00</td>
               <td>$0</td>
               <td>$0</td>
               <td>9/28/2025</td>
            </tr>   
        </tbody>
      </table>

      <div class="back-link">
        <a href="Administrador.php" class="boton-dec">Volver al Menú de Administrador</a>
      </div>

    </section>
  </main>

</body>
</html>
