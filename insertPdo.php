<?php
$host = "localhost";
$usuario = "jaime";
$password = "1234";
$bd = "prueba";

/*$name = "Alex";
$email = "Alex@gmail.com";*/

try {
  $conexion = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $usuario, $password);
 /* $sql = "INSERT INTO user (name, email) VALUES (?, ?)";
  //Preparamos la consulta
  $stmt = $conexion->prepare($sql);
  //Ejecutamos la consulta pasando los valores en el mismo orden que los ?
  $stmt->execute([$name, $email])

  echo "Usuario insertado con id:  " . $conexion->lastInsertId();

  echo "Usuario insertado";*/
  $name2="morgan";
  $email2="morgan@gmail.com";

  $sql = "INSERT INTO user (name, email) VALUES (:name, :email)";
  $stmt=$conexion->prepare($sql);
  
  $stmt->bindParam(':name',$name2);
  $stmt->bindParam(':email',$email2);

  $name2="John";
  $stmt->execute();
  echo" Usario intreoducido correctamente";

} catch (PDOException $e) {
  die("Error de conexión: " . $e->getMessage());
}
