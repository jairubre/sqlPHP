<?php
$host = "localhost";
$usuario = "jaime";
$password = "1234";
$bd = "prueba";

$name="Noelia";
$email="Noe@gmail.com";

try{
  $conexion = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $usuario, $password);
  $sql = "INSERT INTO user (name, email) VALUES (?, ?)";
  $stmt = $conexion->prepare($sql);
  //Asignamos cada valor a su ?: posición 1 = nombre, posición 2 = email
  $stmt->bindParam(1, $name);
  $stmt->bindParam(2, $email);

//Ejecutamos la consulta
$stmt->execute();
echo "Usuario insertado";

}catch(PDOException $e){
    die("Error de conexión: " . $e->getMessage());
}






?>