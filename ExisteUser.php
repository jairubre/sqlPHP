<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    try {
        $conexion = new PDO("mysql:host=localhost;dbname=prueba;charset=utf8mb4", "jaime", "1234");

        //Buscamos el usuario por su email
        $stmt = $conexion->prepare("SELECT name, password FROM user WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        //Sacamos la fila del resultado despues de realizar el excute y lo guardamos en usuario
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        //Si existe, comparamos la contraseña escrita con el hash guardado
        if ($usuario && password_verify($password, $usuario['password'])) {
            $mensaje = "Login correcto. Bienvenido, " . $usuario['name'];
        } else {
            $mensaje = "Email o contraseña incorrectos";
        }

    } catch (PDOException $e) {
        $mensaje = "Error con la base de datos: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>
    <h1>Iniciar sesión</h1>
    <form method="post">
        <label>Email: <input type="email" name="email" required></label><br><br>
        <label>Contraseña: <input type="password" name="password" required></label><br><br>
        <button type="submit">Entrar</button>
    </form>
    <p><?php echo $mensaje; ?></p>
</body>
</html>