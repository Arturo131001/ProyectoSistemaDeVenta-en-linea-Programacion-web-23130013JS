<?php
include 'conexion.php'; // conexión a MySQL

// Variable para mostrar mensajes al usuario
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombres = $_POST['nombres'];
  $apellidos = $_POST['apellidos'];
  $email = $_POST['email'];
  $telefono = $_POST['telefono'];
  $password = $_POST['password'];
  $confirmar = $_POST['confirmar'];
  $nacimiento = $_POST['nacimiento'];
  $ciudad = $_POST['ciudad'];

  // Validar contraseñas
  if ($password !== $confirmar) {
    $mensaje = "❌ Las contraseñas no coinciden.";
  } else {
    // Encriptar contraseña
    $hash = password_hash($password, PASSWORD_BCRYPT);

    // Insertar en la base de datos
    $sql = "INSERT INTO usuarios (nombres, apellidos, email, telefono, password, nacimiento, ciudad)
            VALUES ('$nombres', '$apellidos', '$email', '$telefono', '$hash', '$nacimiento', '$ciudad')";

    if ($conexion->query($sql) === TRUE) {
      $mensaje = "✅ Registro exitoso. ¡Bienvenido a CineAnime!";
    } else {
      if (str_contains($conexion->error, "Duplicate entry")) {
        $mensaje = "⚠️ Este correo ya está registrado.";
      } else {
        $mensaje = "❌ Error: " . $conexion->error;
      }
    }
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
  <title>CineAnime · Registro</title>
  <link rel="stylesheet" href="css/normalize.css"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>

<script src="js/validaciones.js"></script>
<script src="js/main.js"></script>
<script src="js/dom.js"></script>
<body>

  <!-- Encabezado -->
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
          <a class="nav__link active" aria-current="page" href="registro.php">Registro</a>
          <a class="nav__link" href="contacto.php">Contacto</a>
        </nav>
      </div>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="section">
    <div class="contenedor">
      <header class="section__header">
        <h1 class="section__title">Crear cuenta</h1>
        <p class="section__subtitle">Completa los datos para registrarte y comprar boletos más rápido.</p>
      </header>

      <?php if($mensaje != ""): ?>
        <div style="background:#222; color:#fff; padding:1rem; margin-bottom:1rem; border-left:4px solid #28a745;">
          <?= $mensaje ?>
        </div>
      <?php endif; ?>

      <form class="form form--grid-2" action="registro.php" method="post" autocomplete="on">
        <!-- Nombre y Apellidos -->
        <div class="form__group">
          <label class="form__label" for="nombres">Nombres</label>
          <input class="form__input" type="text" id="nombres" name="nombres" required placeholder="Ej. Ana Sofía">
        </div>
        <div class="form__group">
          <label class="form__label" for="apellidos">Apellidos</label>
          <input class="form__input" type="text" id="apellidos" name="apellidos" required placeholder="Ej. Pérez López">
        </div>

        <!-- Email y Teléfono -->
        <div class="form__group">
          <label class="form__label" for="email">Correo electrónico</label>
          <input class="form__input" type="email" id="email" name="email" required placeholder="tucorreo@ejemplo.com">
        </div>
        <div class="form__group">
          <label class="form__label" for="telefono">Teléfono</label>
          <input class="form__input" type="tel" id="telefono" name="telefono" placeholder="10 dígitos" pattern="\d{10}">
        </div>

        <!-- Contraseña -->
        <div class="form__group">
          <label class="form__label" for="password">Contraseña</label>
          <input class="form__input" type="password" id="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres">
        </div>
        <div class="form__group">
          <label class="form__label" for="confirmar">Confirmar contraseña</label>
          <input class="form__input" type="password" id="confirmar" name="confirmar" required minlength="6" placeholder="Repite la contraseña">
        </div>

        <!-- Fecha de nacimiento y Ciudad -->
        <div class="form__group">
          <label class="form__label" for="nacimiento">Fecha de nacimiento</label>
          <input class="form__input" type="date" id="nacimiento" name="nacimiento">
        </div>
        <div class="form__group">
          <label class="form__label" for="ciudad">Ciudad</label>
          <select class="form__select" id="ciudad" name="ciudad">
            <option>CDMX</option>
            <option>Guadalajara</option>
            <option>Monterrey</option>
            <option>Puebla</option>
            <option>Querétaro</option>
            <option>Torreón</option>
          </select>
        </div>

        <!-- Aceptar términos -->
        <div class="form__group form__row" style="grid-column: 1 / -1;">
          <label class="form__terms">
            <input type="checkbox" required>
            <span>Acepto términos y condiciones.</span>
          </label>
        </div>

        <!-- Botón -->
        <div style="grid-column:1/-1;">
          <button class="btn btn--primario" type="submit">Crear cuenta</button>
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
