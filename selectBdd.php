<?php
$host = "localhost";
$usuario = "jaime";
$password = "1234";
$bd = "prueba";

$nombre="jaime";


//Hacemos un try catch para controlar los errores con la bdd
try {
    //Creamos la conexion con la bdd
    $conexion = new mysqli($host, $usuario, $password, $bd);
    $sql="SELECT id, name, email FROM user where name=?";
    //Consulta para obtener todos los usuarios
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s",$nombre);
    $stmt->execute();
    $resultado=$stmt->get_result();

    //Recorremos el resultado fila a fila
    foreach ($resultado as $fila) {
        echo $fila['id'] . " - " . $fila['name'] . " - " . $fila['email'] . "<br>";
    }

    //Capturamos la excepcion de la bbd
} catch (mysqli_sql_exception $e) {
    //Mostramos un mensaje de error
    die("Error de conexión: " . $e->getMessage());
}

//Llegamos aqui si la conexión es correcta, mostramos el mensaje de que todo ha salido bien 
$conexion->set_charset("utf8mb4");

?>