<?php
$host = "localhost";
$db = "sistema_notas";
$user = "root";
$pass = getenv('DB_PASSWORD') ?: ""; 

try {
    $conexion = new PDO("mysql:host=$host;port=3306;dbname=$db;charset=utf8", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error crítico: No se pudo conectar a la base de datos.");
}
?>