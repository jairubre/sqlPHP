<?php
$host = "localhost";
$usuario = "jaime";
$password = "1234";
$bd = "prueba";

try {
    //Creamos la conexión PDO
    $conexion = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $usuario, $password);
    echo "Conexión correcta" ;
    echo "<br>";
    $sth=$conexion->query("select * from user");
    foreach ($sth as $fila) {
    echo $fila['id'] . " - " . $fila['name'] . " - " . $fila['email'] . "<br>";
}

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>