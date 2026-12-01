<?php
$host = "localhost";
$usuario = "jaime";
$password = "1234";
$bd = "prueba";
//Hacemos un try catch para controlar los errores con la bdd
try {
    //Creamos la conexion con la bdd
    $conexion = new mysqli($host, $usuario, $password, $bd);
    echo $conexion->host_info;
    $resultado = $conexion->query("SHOW TABLES LIKE 'user'");
    //Comprobamos si la tabla existe
    if ($resultado->num_rows == 0) {
       /*  $conexion->query("DROP TABLE IF EXISTS user");
        echo "se ha borrado la tabla correctamente";*/
        echo "<br>";
        //Si la tabla no existe la creamos 
        $conexion->query("CREATE TABLE user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(250),
        email VARCHAR(250)
        )");
    } else {
        //Como la tabla ya existe introducimos usuarios
        $conexion->query("INSERT INTO user (name, email) VALUES ('jaime', 'jaime@correo.com')");
        echo "Usuario insertado";
    }






    //Capturamos la excepcion de la bbd
} catch (mysqli_sql_exception $e) {
    //Mostramos un mensaje de error
    die("Error de conexión: " . $e->getMessage());
}

//Llegamos aqui si la conexión es correcta, mostramos el mensaje de que todo ha salido bien 
$conexion->set_charset("utf8mb4");
echo "<br>";
echo "Conexión correcta";
