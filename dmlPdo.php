<?php
// datos conexión
$cadena_conexion = 'mysql:dbname=prueba;host=127.0.0.1';
$usuario = 'root';
$clave = '';
try {
	// conectar
    $bd = new PDO($cadena_conexion, $usuario, $clave);	
	echo "Conexión realizada con éxito<br>";	
	// insertar nuevo usario
	$ins = "insert into user(name, email) values('Alberto', 'alberto@gmail.com');";
	$resul = $bd->query($ins);	
	//comprobar errores
	if($resul) {
		echo "insert correcto <br>";
		echo "Filas insertadas: " . $resul->rowCount() . "<br>";
	}else print_r( $bd -> errorinfo());	
	// para los autoincrementos
	echo "Código de la fila insertada" . $bd->lastInsertId() . "<br>"; 
	// actualizar
	$upd = "update user set email ='noe@gmail.com' where id = 6";
	$resul = $bd->query($upd);	
	//comprobar errores
	if($resul){
		echo "update correcto <br>";
		echo "Filas actualizadas: " . $resul->rowCount() . "<br>";
	}else print_r( $bd -> errorinfo());	
	// borrar
	$del = "delete from user where name = 'jaime'";
	$resul = $bd->query($del);	
	//comprobar errores
	if($resul){
		echo "delete correcto <br>";
		echo "Filas borradas: " . $resul->rowCount() . "<br>";
	}else print_r( $bd -> errorinfo());
	
} catch (PDOException $e) {
	echo 'Error con la base de datos: ' . $e->getMessage();
} 
?>