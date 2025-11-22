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
  <title>CineAnime · Inicio</title>
  <link rel="stylesheet" href="css/normalize.css"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>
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
          <a class="nav__link active" aria-current="page" href="index.php">Inicio</a>
          <a class="nav__link" href="quienes.php">Quiénes somos</a>
          <a class="nav__link" href="catalogo.php">Catálogo</a>
          <a class="nav__link" href="registro.php">Registro</a>
          <a class="nav__link" href="contacto.php">Contacto</a>
        </nav>
      </div>
    </div>
  </header>

  <!-- Contenido principal -->
  <main>
    <!-- Hero -->
    <section class="hero">
      <div class="contenedor hero__inner">
        <div>
           <div class="carousel">
        <div class="carousel-track">
            <img src="img/posters/your-name.jpg">
            <img src="img/posters/pancreas.jpg">
            <img src="img/posters/blue-lock-nagi.jpg">
        </div>
    </div>
          <h1>Compra tus boletos de cine online</h1>
          <p>Descubre estrenos, horarios y asientos disponibles. Paga de forma segura y recibe tu código QR directo al correo.</p>
          <div class="cta">
            <a class="btn btn--primario" href="catalogo.php">Ver cartelera</a>
            <a class="btn btn--primario" href="registro.php">Crear cuenta</a>
          </div>
        </div>

        <!-- Películas destacadas -->
        <div class="grid grid--2">
          <div class="card">
            <div class="card__img">
              <img src="img/posters/your-name.jpg" alt="Your Name"/>
            </div>
            <div class="card__body">
              <div class="card__title">Your Name</div>
              <div class="card__meta"><span class="badge">2D</span> · B</div>
              <div class="card__price">$85 MXN</div>
            </div>
          </div>
          <div class="card">
            <div class="card__img">
              <img src="img/posters/blue-lock-nagi.jpg" alt="Blue Lock: Episodio de Nagi"/>
            </div>
            <div class="card__body">
              <div class="card__title">Blue Lock: Episodio de Nagi</div>
              <div class="card__meta"><span class="badge">2D</span> · A</div>
              <div class="card__price">$90 MXN</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Beneficios -->
    <section class="section">
      <div class="contenedor">
        <div class="section__header">
          <h2 class="section__title">¿Por qué comprar en CineAnime?</h2>
          <p class="section__subtitle">Diseño con Grid, Flexbox y completamente responsivo.</p>
        </div>
        <div class="catalogo-grid">
          <article class="card">
            <div class="card__body">
              <h3 class="card__title">Pago seguro</h3>
              <p class="card__meta">Tus datos viajan cifrados y listos para integrar pasarelas en PHP/JS.</p>
            </div>
          </article>
          <article class="card">
            <div class="card__body">
              <h3 class="card__title">Asientos en tiempo real</h3>
              <p class="card__meta">Interfaz lista para conectar con backend y sockets.</p>
            </div>
          </article>
          <article class="card">
            <div class="card__body">
              <h3 class="card__title">QR inmediato</h3>
              <p class="card__meta">Genera tu QR al finalizar la compra y recibe confirmación por correo.</p>
            </div>
          </article>
        </div>
      </div>
    </section>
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
    <script src="js/slider.js"></script>
  </footer>

</body>
</html>
