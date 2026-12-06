<?php
$host = "localhost";
$usuario = "root";
$pass = "andres12345#";
$bd = "sistema_gestion"; 


$conex = new mysqli($host, $usuario, $pass, $bd);

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}


?>