<?php
$host = "localhost";
$usuario = "jaime";
$password = "1234";
$bd = "prueba";

$nuevoEmail = "ros@gmail.com";
$id = 1;


//Hacemos un try catch para controlar los errores con la bdd
try {
    //Creamos la conexion con la bdd
    $conexion = new mysqli($host, $usuario, $password, $bd);
    //creamos la sentencia de bbd para actualizar
    $sql="update user set email=? where id =?";
    //Preparamos la consulta: MySQL la recibe con los ? vacíos, sin los datos
    $stmt = $conexion->prepare($sql);
    //Asignamos los valores a los ?: "s" = texto (email), "i" = entero (id)
    $stmt->bind_param("si",$nuevoEmail,$id);
    //Ejecutamos la consulta con los valores ya asignados
    $stmt->execute();

    echo "Filas actuaizadas ".$stmt->affected_rows;

    //Capturamos la excepcion de la bbd
} catch (mysqli_sql_exception $e) {
    //Mostramos un mensaje de error
    die("Error de conexión: " . $e->getMessage());
}

//Llegamos aqui si la conexión es correcta, mostramos el mensaje de que todo ha salido bien 
$conexion->set_charset("utf8mb4");
echo "<br>";
echo "Conexión correcta";
