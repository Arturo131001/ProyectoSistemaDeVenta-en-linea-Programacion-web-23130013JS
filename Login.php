<?php
session_start();
include 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  // Buscar el usuario en la base de datos
  $sql = "SELECT * FROM usuarios WHERE email='$email' LIMIT 1";
  $result = $conexion->query($sql);

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Verificar la contraseña encriptada
    if (password_verify($password, $user['password'])) {
      $_SESSION['usuario'] = $user; // Guardamos al usuario en la sesión
      header("Location: index.php");
      exit;
    } else {
      $mensaje = "❌ Contraseña incorrecta.";
    }
  } else {
    $mensaje = "⚠️ No existe una cuenta con ese correo.";
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>CineAnime · Iniciar sesión</title>
  <link rel="stylesheet" href="css/normalize.css"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>

<script src="js/validaciones.js"></script>
<script src="js/main.js"></script>
<script src="js/dom.js"></script>
<body>

  <header class="header">
    <div class="contenedor header__bar">
      <a class="logo" href="index.php">
        <img src="img/logo.svg" alt="CineAnime logo" width="120" height="40"/>
        <span>CineAnime</span>
      </a>
    </div>
  </header>

  <main class="section">
    <div class="contenedor" style="max-width:500px;">
      <h1>Iniciar sesión</h1>
      <p>Introduce tus datos para acceder a tu cuenta.</p>

      <?php if ($mensaje != ""): ?>
        <div style="background:#222; color:#fff; padding:1rem; margin:1rem 0; border-left:4px solid red;">
          <?= $mensaje ?>
        </div>
      <?php endif; ?>

      <form method="post" action="login.php" class="form">
        <div class="form__group">
          <label for="email" class="form__label">Correo electrónico</label>
          <input type="email" id="email" name="email" class="form__input" required>
        </div>
        <div class="form__group">
          <label for="password" class="form__label">Contraseña</label>
          <input type="password" id="password" name="password" class="form__input" required>
        </div>
        <div style="margin-top:1rem;">
          <button class="btn btn--primario" type="submit">Entrar</button>
        </div>
      </form>

      <p style="margin-top:1rem;">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>.</p>
    </div>
  </main>

</body>
</html>
