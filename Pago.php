<?php
session_start();
include 'conexion.php';

if (empty($_SESSION['carrito'])) {
  header("Location: catalogo.php");
  exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CineAnime · Pago</title>
  <link rel="stylesheet" href="css/normalize.css"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>

<script src="js/validaciones.js"></script>
<script src="js/main.js"></script>
<script src="js/dom.js"></script>
<body>

  <main class="section">
    <div class="contenedor">
      <h1>Finalizar compra</h1>
      <p>Selecciona tu método de pago:</p>

      <form action="finalizar.php" method="post">
        <label>
          <input type="radio" name="metodo_pago" value="Tarjeta" required>
          Tarjeta de crédito / débito
        </label><br><br>

        <label>
          <input type="radio" name="metodo_pago" value="PayPal">
          PayPal (simulado)
        </label><br><br>

        <button class="btn btn--primario" type="submit">Confirmar compra</button>
      </form>
    </div>
  </main>

</body>
</html>
