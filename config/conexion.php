<?php
$host = "localhost";
$db_name = "el_scriptorium";
$username = "root";
$password = "";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exception) {
    die("Error de conexión en El Scriptorium: " . $exception->getMessage());
}
?>