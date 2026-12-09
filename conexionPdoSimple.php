<?php
$host = "localhost";
$usuario = "jaime";
$password = "1234";
$bd = "prueba";

try {
    $dsn = "mysql:host=localhost;dbname=$bd";
    /*$options = array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    );*/
    //Creamos la conexión PDO
    $conexion = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $usuario, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexión correcta";
    echo "<br>";
    print_r(PDO::getAvailableDrivers());
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
