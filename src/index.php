<?php
$servername = "db"; // el nombre del servicio MySQL en docker-compose
$username = "root";
$password = "123456";
$database = "practica7";

// Intentar conexión
$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("<h1>Error de conexión: " . $conn->connect_error . "</h1>");
}

echo "<h1>¡Hola Mundo desde PHP con MySQL en Docker! </h1>";

$result = $conn->query("SELECT NOW() as fecha");
$row = $result->fetch_assoc();

echo "<p>Conectado correctamente a la base de datos.</p>";
echo "<p>Fecha del servidor MySQL: " . $row['fecha'] . "</p>";

$conn->close();
?>

