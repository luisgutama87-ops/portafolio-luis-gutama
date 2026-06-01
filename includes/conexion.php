<?php
$host = "sql302.infinityfree.com";
$usuario = "if0_42053114";
$contrasena = "Luis27Alfredo87"; 
$base_datos = "if0_42053114_portafolio";

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>