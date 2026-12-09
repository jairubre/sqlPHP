<?php
$cadena_conexion = 'mysql:dbname=prueba;host=127.0.0.1';
$usuario = 'root';
$clave = '';
try {
    $bd = new PDO($cadena_conexion, $usuario, $clave);
    echo "Conexión realizada con éxito<br>";
    $sql = 'SELECT name, email FROM user';
    $usuarios = $bd->query($sql);
    echo "Número de usuarios: " . $usuarios->rowCount() . "<br>";
    foreach ($usuarios as $usu) {
        print "Nombre : " . $usu['name'];
        print " Email : " . $usu['email'] . "<br>";
    }
    /* consulta preparada, parametros por orden */
    $preparada = $bd->prepare("select name from user where id = ?");
    $preparada->execute(array(14));
    echo "Usuarios con id 14: " .  $preparada->rowCount() . "<br>";
    foreach ($preparada as $usu) {
        print "Nombre : " . $usu['name'] . "<br>";
    }
    /* consulta preparada, parametros por nombre */
    $preparada_nombre = $bd->prepare("select name from user where id = :id");
    $preparada_nombre->execute(array(':id' => 6));
    echo "Usuarios con id 6: " .  $preparada->rowCount() . "<br>";
    foreach ($preparada_nombre  as $usu) {
        print "Nombre : " . $usu['name'] . "<br>";
    }
} catch (PDOException $e) {
    echo 'Error con la base de datos: ' . $e->getMessage();
}
?>