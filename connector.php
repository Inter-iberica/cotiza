<?php
$servername = "localhost";  // El servidor de MySQL (en este caso, localhost para WAMP)
$username = "root";         // El usuario por defecto de MySQL en WAMP
$password = "";             // La contraseña por defecto en WAMP es vacía
$dbname = "cotizador"; // Cambia esto al nombre de tu base de datos

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("La conexión ha fallado: " . $conn->connect_error);
}
?>
