<?php
session_start(); // Inicia la sesión
include 'conexion.php'; // Conexión a MySQL

// Si no hay carrito, se crea vacío
if (!isset($_SESSION['carrito'])) {
  $_SESSION['carrito'] = [];
}

// Si el usuario agregó algo al carrito desde catalogo.php
if (isset($_POST['id_pelicula'])) {
  $id = $_POST['id_pelicula'];

  // Si ya está en el carrito, aumenta la cantidad
  if (isset($_SESSION['carrito'][$id])) {
    $_SESSION['carrito'][$id]++;
  } else {
    $_SESSION['carrito'][$id] = 1;
  }
}

// Si el usuario quiere eliminar un producto
if (isset($_GET['eliminar'])) {
  $idEliminar = $_GET['eliminar'];
  unset($_SESSION['carrito'][$idEliminar]);
}

// Si el usuario quiere vaciar todo el carrito
if (isset($_GET['vaciar'])) {
  $_SESSION['carrito'] = [];
}

$total = 0;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CineAnime · Carrito</title>
  <link rel="stylesheet" href="css/normalize.css"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<script src="js/main.js"></script>
<script src="js/dom.js"></script>
<body>

  <header class="header">
    <div class="contenedor header__bar">
      <a class="logo" href="index.php">
        <img src="img/logo.svg" alt="CineAnime logo" width="120" height="40">
        <span>CineAnime</span>
      </a>

      <div class="flex-center">
        <span class="pill">MXN</span>
        <input id="nav-check" type="checkbox" class="sr-only" aria-label="Abrir menú">
        <label for="nav-check" class="nav__toggle" aria-label="Alternar menú">
          <span class="bars"><span></span><span></span><span></span></span>
          <span>Menú</span>
        </label>

        <nav class="nav__menu" aria-label="principal">
          <a class="nav__link" href="index.php">Inicio</a>
          <a class="nav__link" href="catalogo.php">Catálogo</a>
          <a class="nav__link active" aria-current="page" href="carrito.php">Carrito</a>
          <a class="nav__link" href="contacto.php">Contacto</a>
        </nav>
      </div>
    </div>
  </header>

  <main class="section">
    <div class="contenedor">
      <h1>Tu carrito de compras</h1>

      <?php if(empty($_SESSION['carrito'])): ?>
        <p>No has agregado ninguna película aún.</p>
        <a href="catalogo.php" class="btn btn--primario">Ver cartelera</a>
      <?php else: ?>
        <table border="1" cellpadding="10" cellspacing="0" style="width:100%; background:#111; color:#fff;">
          <tr style="background:#222;">
            <th>Póster</th>
            <th>Pelicula</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acción</th>
          </tr>

          <?php
          foreach ($_SESSION['carrito'] as $id => $cantidad) {
            $res = $conexion->query("SELECT * FROM peliculas WHERE id=$id");
            $p = $res->fetch_assoc();
            $subtotal = $p['precio'] * $cantidad;
            $total += $subtotal;

            echo "<tr>
                    <td><img src='{$p['imagen']}' alt='{$p['titulo']}' width='80'></td>
                    <td>{$p['titulo']}</td>
                    <td>\${$p['precio']}</td>
                    <td>$cantidad</td>
                    <td>\${$subtotal}</td>
                    <td><a href='carrito.php?eliminar=$id' style='color:red;'>Eliminar</a></td>
                  </tr>";
          }
          ?>
        </table>

        <h2>Total: $<?= $total ?> MXN</h2>

        <div style="margin-top: 20px;">
          <a href="carrito.php?vaciar=true" class="btn btn--primario" style="background:#555;">Vaciar carrito</a>
          <a href="pago.php" class="btn btn--primario">Proceder al pago</a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="footer">
    <div class="contenedor" style="text-align:center; margin-top:2rem;">
      <small>&copy; 2025 CineAnime</small>
    </div>
  </footer>

</body>
</html>

