<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menú de Productos - QuickBite Express</title>
  <link rel="stylesheet" type="text/css" href="../CSS1/EstilosMenuProductos.css">
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.rtl.min.css">
</head>
<body>

  <header class="encabezado">
    <img src="../IMG/35703b18-43bb-4550-a453-cf199b9bab9b.png" alt="Logo" class="logo">
    <h1>QuickBite Express</h1>
  </header>

  <nav class="marconegro">
    <a href="index.php" class="inicio">Inicio</a>
    <a href="MiCuenta.php" class="micuenta">Mi Cuenta</a>
  </nav>

  <main>
    <section class="menu-productos">
      <h2>Menú de Productos</h2>
      <p>Explora nuestros deliciosos productos disponibles:</p>

      <table border="3" cellpadding="8" cellspacing="0">
        <thead>
          <tr>
            <th>Id. Producto</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Id. Categoría</th>
            <th>Disponible</th>
            <th>Cantidad</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Hamburguesa Clásica</td>
            <td>$15,000.00</td>
            <td>1</td>
            <td>✓</td>
            <td><input type="number" min="0" value="0" style="width:60px;"></td>
            <td><button class="btn-agregar">Agregar</button></td>
          </tr>
          <tr>
            <td>2</td>
            <td>Pizza Pepperoni Personal</td>
            <td>$20,000.00</td>
            <td>2</td>
            <td>✓</td>
            <td><input type="number" min="0" value="0" style="width:60px;"></td>
            <td><button class="btn-agregar">Agregar</button></td>
          </tr>
          <tr>
            <td>3</td>
            <td>Gaseosa 500ml</td>
            <td>$5,000.00</td>
            <td>3</td>
            <td>✓</td>
            <td><input type="number" min="0" value="0" style="width:60px;"></td>
            <td><button class="btn-agregar">Agregar</button></td>
          </tr>
          <tr>
            <td>4</td>
            <td>Perro Caliente</td>
            <td>$13,000.00</td>
            <td>4</td>
            <td>✓</td>
            <td><input type="number" min="0" value="0" style="width:60px;"></td>
            <td><button class="btn-agregar">Agregar</button></td>
          </tr>
          <tr>
            <td>5</td>
            <td>Papas a la Francesa</td>
            <td>$8,000.00</td>
            <td>5</td>
            <td>✓</td>
            <td><input type="number" min="0" value="0" style="width:60px;"></td>
            <td><button class="btn-agregar">Agregar</button></td>
          </tr>
        </tbody>
      </table>

      <br>
      <a href="MiCarrito.php" class="btn-carrito">Ir a mi carrito</a>

    </section>
  </main>

  <footer>
    <p>© 2025 QuickBite Express</p>
  </footer>

</body>
</html>
