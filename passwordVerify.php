<?php
$mensaje = "";

try {
    //Creamos la conexión PDO
    $conexion = new PDO("mysql:host=localhost;dbname=prueba;charset=utf8mb4", "jaime", "1234");

    //Si se ha enviado el formulario, comprobamos la contraseña
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $password = $_POST["password"];

        //Buscamos el usuario por su nombre
        $stmt = $conexion->prepare("SELECT password FROM user WHERE name = :name");
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        //Comparamos la contraseña escrita con el hash guardado
        if ($usuario && password_verify($password, $usuario['password'])) {
            $mensaje = "✅ Contraseña correcta para $name";
        } else {
            $mensaje = "❌ Usuario o contraseña incorrectos";
        }
    }

    //Sacamos todos los usuarios para mostrarlos
    $usuarios = $conexion->query("SELECT id, name, email, password FROM user");

} catch (PDOException $e) {
    die("Error con la base de datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
</head>
<body>
    <h1>Usuarios registrados</h1>
    <table border="1">
        <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Contraseña (hash)</th></tr>
        <?php foreach ($usuarios as $usu) { ?>
            <tr>
                <td><?php echo $usu['id']; ?></td>
                <td><?php echo $usu['name']; ?></td>
                <td><?php echo $usu['email']; ?></td>
                <td><?php echo $usu['password']; ?></td>
            </tr>
        <?php } ?>
    </table>

    <h2>Comprobar contraseña</h2>
    <form method="post">
        <label>Nombre: <input type="text" name="name" required></label><br><br>
        <label>Contraseña: <input type="password" name="password" required></label><br><br>
        <button type="submit">Comprobar</button>
    </form>

    <p><?php echo $mensaje; ?></p>
</body>
</html>