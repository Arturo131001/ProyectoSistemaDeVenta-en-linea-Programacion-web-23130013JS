<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>CineAnime · Quiénes somos</title>
  <link rel="stylesheet" href="css/normalize.css"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>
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
          <a class="nav__link active" aria-current="page" href="quienes.php">Quiénes somos</a>
          <a class="nav__link" href="catalogo.php">Catálogo</a>
          <a class="nav__link" href="registro.php">Registro</a>
          <a class="nav__link" href="contacto.php">Contacto</a>
        </nav>
      </div>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="section">
    <div class="contenedor grid">
      <header>
        <h1>Quiénes somos</h1>
        <p class="section__subtitle">
          Somos una plataforma académica creada como práctica de programación web.
          Nuestro proyecto es una tienda en línea de boletos de cine dedicada al anime.
        </p>
      </header>

      <!-- Misión, Visión, Valores -->
      <section class="grid grid--3">
        <article class="card">
          <div class="card__body">
            <h3 class="card__title">Misión</h3>
            <p class="card__meta">
              Ofrecer a los fanáticos del anime una forma sencilla y rápida de comprar boletos para sus películas favoritas.
            </p>
          </div>
        </article>
        <article class="card">
          <div class="card__body">
            <h3 class="card__title">Visión</h3>
            <p class="card__meta">
              Ser la plataforma líder en venta de boletos de cine anime en línea, con tecnología moderna y una excelente experiencia de usuario.
            </p>
          </div>
        </article>
        <article class="card">
          <div class="card__body">
            <h3 class="card__title">Valores</h3>
            <p class="card__meta">
              Responsabilidad, innovación, compromiso y pasión por el anime.
            </p>
          </div>
        </article>
      </section>

      <!-- Nuestro equipo -->
      <section class="section">
        <div class="section__header">
          <h2 class="section__title">Nuestro equipo</h2>
        </div>

        <div class="catalogo-grid">
          <div class="card">
            <div class="card__img">
              <img src="img/avatar.svg" alt="Avatar Front-End" style="width:80px; height:80px;"/>
            </div>
            <div class="card__body">
              <div class="card__title">Front-End</div>
              <p class="card__meta">HTML · CSS Grid · Flexbox</p>
            </div>
          </div>

          <div class="card">
            <div class="card__img">
              <img src="img/avatar.svg" alt="Avatar Back-End" style="width:80px; height:80px;"/>
            </div>
            <div class="card__body">
              <div class="card__title">Back-End</div>
              <p class="card__meta">PHP · Sesiones · MySQL</p>
            </div>
          </div>

          <div class="card">
            <div class="card__img">
              <img src="img/avatar.svg" alt="Avatar Integración" style="width:80px; height:80px;"/>
            </div>
            <div class="card__body">
              <div class="card__title">Integración</div>
              <p class="card__meta">JavaScript · Fetch · DOM</p>
            </div>
          </div>
        </div>
      </section>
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
        <p>Compra tus boletos de cine anime en línea. Rápido, fácil y seguro.</p>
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
