<?php
include 'conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $password_segura = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_completo, usuario, password) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $usuario, $password_segura]);
        $mensaje = "<p style='color: green;'>¡Registro exitoso! Ya puedes <a href='login.php'>iniciar sesión</a>.</p>";
    } catch (PDOException $e) {
        $mensaje = "<p style='color: red;'>Error: El usuario ya existe o hubo un problema con la base de datos.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Docente - Sistema de Notas</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .register-card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }
        h2 { text-align: center; color: #333; margin-bottom: 0.5rem; }
        p.subtitle { text-align: center; color: #666; margin-bottom: 1.5rem; font-size: 14px; }
        
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; font-size: 14px; }
        
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 1.2rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background-color: #28a745; /* Verde para diferenciar del login */
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
            font-weight: bold;
        }
        
        button:hover { background-color: #218838; }
        
        .message { text-align: center; margin-bottom: 1rem; }
        
        .footer-links {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 14px;
        }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="register-card">
    <h2>Registro de Docente</h2>
    <p class="subtitle">Crea tu cuenta para gestionar notas</p>

    <div class="message">
        <?php echo $mensaje; ?>
    </div>

    <form method="POST">
        <label for="nombre">Nombre Completo</label>
        <input type="text" id="nombre" name="nombre" placeholder="Ej: Cecilia Martinez" required>

        <label for="usuario">Usuario o Correo</label>
        <input type="text" id="usuario" name="usuario" placeholder="Ej: cmartinez o correo@udb.edu.sv" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="Crea una contraseña segura" required>

        <button type="submit">Crear Cuenta</button>
    </form>

    <div class="footer-links">
        ¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>
    </div>
</div>

</body>
</html>