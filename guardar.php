<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$juego = $_POST['juego'];
$consola = $_POST['consola'];
$mensaje = $_POST['mensaje'];

$sql = "INSERT INTO sugerencias (nombre, juego, consola, mensaje)
VALUES ('$nombre', '$juego', '$consola', '$mensaje')";

if($conexion->query($sql) === TRUE){
    echo "Sugerencia enviada correctamente.";
}else{
    echo "Error: " . $conexion->error;
}

$conexion->close();

?>