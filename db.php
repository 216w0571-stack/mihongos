<?php
$host = "localhost";
$usuario = "root";
$password = ""; // Si no pusiste contraseña en XAMPP
$bd = "micodat";

$conn = new mysqli($host, $usuario, $password, $bd);

if($conn->connect_error){
    die("Error de conexión: " . $conn->connect_error);
}
?>
