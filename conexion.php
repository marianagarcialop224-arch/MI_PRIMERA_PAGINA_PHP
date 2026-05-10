<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "bd_registro";

$conexion = mysqli_connect($servidor, $usuario, $contrasena, $basedatos);

if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}
?>