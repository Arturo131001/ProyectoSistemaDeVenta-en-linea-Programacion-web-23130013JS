<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDatos = "cinetickets";

$conexion = new mysqli($servidor, $usuario, $clave, $baseDatos);

if ($conexion->connect_error) {
  die("Error al conectar con la base de datos: " . $conexion->connect_error);
} else {
  // echo "Conexión exitosa"; // Puedes descomentar para probar
}
?>