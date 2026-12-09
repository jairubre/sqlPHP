<?php
$mensaje = "";

//Si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //Recogemos los datos del formulario
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    //Encriptamos la contraseña con hash
    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        //Creamos la conexión PDO
        $conexion = new PDO("mysql:host=localhost;dbname=prueba;charset=utf8mb4", "jaime", "1234");

        //Preparamos la consulta (el id no se pone porque es AUTO_INCREMENT)
        $sql = "INSERT INTO user (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $conexion->prepare($sql);

        //Enlazamos cada variable a su marcador
        //Ejecutamos pasando los valores; guardamos el hash, no la contraseña
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hash);
        //Ejecutamos 
        $stmt->execute();
        //Mostramos que hemos insertado el usuario y mostramos con el id que se ha insertado 
        $mensaje = "Usuario registrado con id " . $conexion->lastInsertId();

    } catch (PDOException $e) {
        $mensaje = "Error con la base de datos: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>
    <h1>Registro de usuario</h1>

    <form method="post">
        <label>Nombre: <input type="text" name="name" required></label><br><br>
        <label>Email: <input type="email" name="email" required></label><br><br>
        <label>Contraseña: <input type="password" name="password" required></label><br><br>
        <button type="submit">Registrar</button>
    </form>

    <p><?php echo $mensaje; ?></p>
</body>
</html>