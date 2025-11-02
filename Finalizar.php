<?php
session_start();
include 'conexion.php';
require('fpdf/fpdf.php');

// Si no hay carrito, regresar al catálogo
if (empty($_SESSION['carrito'])) {
  header("Location: catalogo.php");
  exit;
}

// Recibir método de pago
$metodo = $_POST['metodo_pago'] ?? 'Desconocido';
$total = 0;

// Calcular total
foreach ($_SESSION['carrito'] as $id => $cantidad) {
  $res = $conexion->query("SELECT * FROM peliculas WHERE id=$id");
  $p = $res->fetch_assoc();
  $total += $p['precio'] * $cantidad;
}

// Guardar venta
$idUsuario = $_SESSION['usuario']['id'] ?? 'NULL';
$conexion->query("INSERT INTO ventas (id_usuario, total, metodo_pago) VALUES ($idUsuario, $total, '$metodo')");
$idVenta = $conexion->insert_id;

// Guardar detalles y restar inventario
foreach ($_SESSION['carrito'] as $id => $cantidad) {
  $res = $conexion->query("SELECT * FROM peliculas WHERE id=$id");
  $p = $res->fetch_assoc();
  $subtotal = $p['precio'] * $cantidad;

  // Insertar detalle
  $conexion->query("INSERT INTO detalle_venta (id_venta, id_pelicula, cantidad, subtotal)
                    VALUES ($idVenta, $id, $cantidad, $subtotal)");

  // Actualizar stock
  $conexion->query("UPDATE peliculas SET stock = stock - $cantidad WHERE id=$id");
}

// Generar PDF del recibo
class PDF extends FPDF {
  function Header() {
    $this->SetFont('Arial', 'B', 16);
    $this->Cell(0, 10, 'CineAnime - Recibo de compra', 0, 1, 'C');
    $this->Ln(5);
  }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Método de pago: ' . $metodo, 0, 1);
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(80, 10, 'Pelicula', 1);
$pdf->Cell(30, 10, 'Cantidad', 1);
$pdf->Cell(30, 10, 'Precio', 1);
$pdf->Cell(30, 10, 'Subtotal', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 12);
foreach ($_SESSION['carrito'] as $id => $cantidad) {
  $res = $conexion->query("SELECT * FROM peliculas WHERE id=$id");
  $p = $res->fetch_assoc();
  $subtotal = $p['precio'] * $cantidad;

  $pdf->Cell(80, 10, utf8_decode($p['titulo']), 1);
  $pdf->Cell(30, 10, $cantidad, 1);
  $pdf->Cell(30, 10, '$' . $p['precio'], 1);
  $pdf->Cell(30, 10, '$' . $subtotal, 1);
  $pdf->Ln();
}

$pdf->Cell(140, 10, 'Total', 1);
$pdf->Cell(30, 10, '$' . $total, 1);
$pdf->Ln(20);

$pdf->Cell(0, 10, '¡Gracias por tu compra en CineAnime!', 0, 1, 'C');

// Vaciar el carrito
$_SESSION['carrito'] = [];

// Descargar el PDF
$pdf->Output('D', 'Recibo_CineAnime.pdf');
exit;
?>

