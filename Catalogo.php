<?php
session_start();
include 'conexion.php';
?>
<!doctype html>
<html lang="es">
<div class="flex-center">
  <span class="pill">MXN</span>
  <?php if(isset($_SESSION['usuario'])): ?>
      <span style="margin-right:10px;">👋 <?= $_SESSION['usuario']['nombres'] ?></span>
      <a href="logout.php" class="btn btn--primario" style="background:#444;">Salir</a>
  <?php else: ?>
      <a href="login.php" class="btn btn--primario">Iniciar sesión</a>
  <?php endif; ?>
</div>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cartelera · CineAnime</title>
  <link rel="stylesheet" href="css/normalize.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<script src="js/main.js"></script>
<script src="js/dom.js"></script>
<body>

  <!-- Encabezado con menú -->
  <header class="header">
    <div class="contenedor header__bar">
      <a class="logo" href="index.php">
        <img src="img/logo.svg" alt="CineAnime logo" width="120" height="40">
        <span>CineAnime</span>
      </a>

      <div class="flex-center">
        <span class="pill">MXN</span>
        <span class="cart-badge" title="Carrito">
          <?= isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0 ?>
        </span>

        <input id="nav-check" type="checkbox" class="sr-only" aria-label="Abrir menú">
        <label for="nav-check" class="nav__toggle" aria-label="Alternar menú">
          <span class="bars"><span></span><span></span><span></span></span>
          <span>Menú</span>
        </label>

        <nav class="nav__menu" aria-label="principal">
          <a class="nav__link" href="index.php">Inicio</a>
          <a class="nav__link" href="quienes.php">Quiénes somos</a>
          <a class="nav__link active" aria-current="page" href="catalogo.php">Catálogo</a>
          <a class="nav__link" href="registro.php">Registro</a>
          <a class="nav__link" href="contacto.php">Contacto</a>
        </nav>
      </div>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="section" style="background:#111; color:#fff;">
    <div class="contenedor">
      <h1 class="section__title">Cartelera de CineAnime</h1>
      <div class="catalogo-grid">

        <?php
        $consulta = $conexion->query("SELECT * FROM peliculas");

        if ($consulta->num_rows > 0) {
          while ($pelicula = $consulta->fetch_assoc()) {
            echo "
            <article class='card card--pelicula'>
              <div class='card__img'>
                <img src='{$pelicula['imagen']}' alt='{$pelicula['titulo']}' style='width:200px; height:300px;'/>
              </div>
              <div class='card__body'>
                <h3 class='card__title'>{$pelicula['titulo']}</h3>
                <div class='card__meta'><span class='badge'>{$pelicula['clasificacion']}</span></div>
                <div class='card__price'>\$" . number_format($pelicula['precio'], 2) . " MXN</div>
                <form action='carrito.php' method='POST'>
                  <input type='hidden' name='id_pelicula' value='{$pelicula['id']}'>
                  <button class='btn btn--primario' type='submit'>Agregar al carrito</button>
                </form>
              </div>
            </article>";
          }
        } else {
          echo "<p>No hay películas disponibles en este momento.</p>";
        }
        ?>

      </div>
    </div>
  </main>

  <!-- Pie de página -->
  <footer class="footer">
    <div class="contenedor footer__grid">
      <div>
        <div class="footer__brand">
          <img src="img/logo.svg" alt="CineAnime"/>
          <strong>CineAnime</strong>
        </div>
        <p>Compra tus boletos de cine en línea. Rápido, fácil y seguro.</p>
      </div>
      <div>
        <h4>Enlaces</h4>
        <ul class="grid">
          <li><a href="catalogo.php">Cartelera</a></li>
          <li><a href="registro.php">Crear cuenta</a></li>
          <li><a href="contacto.php">Soporte</a></li>
        </ul>
      </div>
      <div>
        <h4>Legal</h4>
        <ul class="grid">
          <li><a href="#">Términos</a></li>
          <li><a href="#">Privacidad</a></li>
        </ul>
      </div>
    </div>
    <div class="contenedor" style="margin-top:1rem; border-top:1px solid #1f2937; padding-top:1rem; display:flex; justify-content:space-between; flex-wrap:wrap; gap:.75rem;">
      <small>&copy; 2025 CineAnime</small>
      <small>Hecho para práctica académica</small>
    </div>
  </footer>

</body>
</html>
