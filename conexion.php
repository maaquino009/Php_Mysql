<?php
//Crear un nuevo objeto Mysqli para abrir la base de datos
$conexion = new mysqli("127.0.0.1","root","","tienda_ropa");
//Comprobar si la conexión falla
if($conexion->connect_error)
{
    die("Error de conexion: ".$conexion->connect_error);
}    

$conexion->set_charset("utf8");
