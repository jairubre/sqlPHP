<?php
$host = "localhost";
$usuario = "jaime";
$password = "1234";
$bd = "prueba";

try {
    //Creamos la conexión PDO
    $conexion = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $usuario, $password);
    echo "Conexión correcta";

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>