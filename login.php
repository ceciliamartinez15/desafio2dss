<?php
session_start();
// Si ya hay una sesión activa, mandarlo directo a la bienvenida
if (isset($_SESSION['usuario'])) {
    header("Location: bienvenida.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Notas</title>
    <style>
        /* Estilos rápidos para que no se vea blanco */
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 { text-align: center; color: #333; margin-bottom: 1.5rem; }
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box; /* Importante para que no se salga el input */
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover { background-color: #0056b3; }
        .error-msg {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 1rem;
            font-size: 14px;
        }
        .footer-links {
            text-align: center;
            margin-top: 1rem;
            font-size: 14px;
        }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Sistema de Notas</h2>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="error-msg">
            Credenciales incorrectas. Intente de nuevo.
        </div>
    <?php endif; ?>

    <form action="validar_login.php" method="POST">
        <label for="usuario">Usuario o correo</label>
        <input type="text" id="usuario" name="usuario" placeholder="Ej: admin o correo@mail.com" required>
        
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
        
        <button type="submit">Iniciar sesión</button>
    </form>

    <div class="footer-links">
        ¿Eres docente nuevo? <a href="registro.php">Regístrate aquí</a>
    </div>
</div>

</body>
</html>