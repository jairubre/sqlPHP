<?php
$host = "localhost";
$usuario = "jaime";
$password = "1234";
$bd = "prueba";




//Hacemos un try catch para controlar los errores con la bdd
try {
    //Creamos la conexion con la bdd
    $conexion = new mysqli($host, $usuario, $password, $bd);
    //Consulta para obtener todos los usuarios
    $resultado = $conexion->query("SELECT id, name, email FROM user");
    //Recorremos el resultado fila a fila
    while ($fila = $resultado->fetch_assoc()) {
        echo $fila['id'] . " - " . $fila['name'] . " - " . $fila['email'] . "<br>";
    }

    //Capturamos la excepcion de la bbd
} catch (mysqli_sql_exception $e) {
    //Mostramos un mensaje de error
    die("Error de conexión: " . $e->getMessage());
}

//Llegamos aqui si la conexión es correcta, mostramos el mensaje de que todo ha salido bien 
$conexion->set_charset("utf8mb4");

