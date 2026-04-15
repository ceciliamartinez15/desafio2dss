<?php
session_start();
require "conexion.php";

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE usuario = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$usuario]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    // IMPORTANTE: Estos nombres deben coincidir con los de bienvenida.php
    $_SESSION['docente_id'] = $user['id']; 
    $_SESSION['usuario'] = $user['usuario'];
    $_SESSION['nombre_completo'] = $user['nombre_completo'];
    
    header("Location: bienvenida.php");
    exit();
} else {
    header("Location: login.php?error=1");
    exit();
}
?>