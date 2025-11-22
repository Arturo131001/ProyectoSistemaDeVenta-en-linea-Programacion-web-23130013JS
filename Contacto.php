<?php
include 'conexion.php'; // conecta con MySQL

// Verifica si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre = $_POST['nombre'];
  $correo = $_POST['correo'];
  $mensaje = $_POST['mensaje'];

  // Inserta el mensaje en la base de datos
  $sql = "INSERT INTO mensajes (nombre, correo, mensaje) VALUES ('$nombre', '$correo', '$mensaje')";

  if ($conexion->query($sql) === TRUE) {
    $alerta = "✅ Tu mensaje se ha enviado correctamente. Gracias por contactarnos.";
  } else {
    $alerta = "❌ Error al enviar el mensaje: " . $conexion->error;
  }
}
?>
<!doctype html>
<html lang="es">
  <?php session_start(); ?>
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
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>CineAnime · Contacto</title>
  <link rel="stylesheet" href="css/normalize.css"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<script src="js/validaciones.js"></script>
<script src="js/main.js"></script>
<script src="js/dom.js"></script>
<body>


  <!-- Encabezado con menú -->
  <header class="header">
    <div class="contenedor header__bar">
      <a class="logo" href="index.php">
        <img src="img/logo.svg" alt="CineAnime logo" width="120" height="40"/>
        <span>CineAnime</span>
      </a>

      <div class="flex-center">
        <span class="pill">MXN</span>
        <span class="cart-badge" title="Carrito">0</span>

        <input id="nav-check" type="checkbox" class="sr-only" aria-label="Abrir menú"/>
        <label for="nav-check" class="nav__toggle" aria-label="Alternar menú">
          <span class="bars"><span></span><span></span><span></span></span>
          <span>Menú</span>
        </label>

        <nav class="nav__menu" aria-label="principal">
          <a class="nav__link" href="index.php">Inicio</a>
          <a class="nav__link" href="quienes.php">Quiénes somos</a>
          <a class="nav__link" href="catalogo.php">Catálogo</a>
          <a class="nav__link" href="registro.php">Registro</a>
          <a class="nav__link active" aria-current="page" href="contacto.php">Contacto</a>
        </nav>
      </div>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="section">
    <div class="contenedor grid">
      <header class="section__header">
        <h1 class="section__title">Contacto</h1>
        <p class="section__subtitle">¿Dudas con tus boletos? Escríbenos.</p>
      </header>

      <?php if(isset($alerta)): ?>
        <div style="background:#222; color:#fff; padding:1rem; margin-bottom:1rem; border-left:4px solid #28a745;">
          <?= $alerta ?>
        </div>
      <?php endif; ?>

      <!-- Tarjeta con datos de soporte -->
      <div class="card">
        <div class="card__body">
          <h3 class="card__title">Soporte</h3>
          <p class="card__meta">Horario: 10:00 a 20:00 (Lunes a Domingo)</p>
          <p class="card__meta">Correo: contacto@cineanime.com</p>
          <p class="card__meta">Teléfono: (55) 1234 5678</p>
        </div>
      </div>

      <!-- Formulario de contacto -->
      <form class="card form" action="contacto.php" method="post">
        <div class="card__body">
          <div class="form__group">
            <label class="form__label" for="nombre">Nombre</label>
            <input class="form__input" id="nombre" name="nombre" required placeholder="Tu nombre completo"/>
          </div>
          <div class="form__group">
            <label class="form__label" for="correo">Correo</label>
            <input class="form__input" id="correo" type="email" name="correo" required placeholder="tucorreo@ejemplo.com"/>
          </div>
          <div class="form__group">
            <label class="form__label" for="mensaje">Mensaje</label>
            <textarea class="form__textarea" id="mensaje" name="mensaje" rows="5" placeholder="Escribe tu mensaje..."></textarea>
          </div>
          <button class="btn btn--primario" type="submit">Enviar</button>
        </div>
      </form>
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
