<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['docente_id'])) {
    header("Location: login.php");
    exit();
}

// Consultar los datos que acabas de insertar
$stmt = $conexion->prepare("SELECT * FROM estudiantes WHERE docente_id = ?");
$stmt->execute([$_SESSION['docente_id']]);
$estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Notas - UDB</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f0f2f5; margin: 0; padding: 40px; }
        .dashboard { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #007bff; padding-bottom: 20px; margin-bottom: 30px; }
        h1 { margin: 0; color: #333; font-size: 24px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #f8f9fa; padding: 15px; border-radius: 10px; border-left: 5px solid #007bff; }
        .stat-card span { display: block; color: #666; font-size: 13px; text-transform: uppercase; }
        .stat-card strong { font-size: 18px; color: #007bff; }

        table { width: 100%; border-collapse: collapse; background: white; }
        th { background: #007bff; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #444; }
        tr:hover { background: #f1f7ff; }

        .nota-badge { font-weight: bold; padding: 5px 12px; border-radius: 20px; font-size: 14px; }
        .aprobado { background: #d4edda; color: #155724; }
        .reprobado { background: #f8d7da; color: #721c24; }

        .btn-logout { background: #ff4757; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; }
        .btn-logout:hover { background: #ff6b81; }
    </style>
</head>
<body>

<div class="dashboard">
    <div class="header">
        <h1>Panel de Control: Gestión de Notas</h1>
        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span>Docente Autenticado</span>
            <strong><?php echo htmlspecialchars($_SESSION['nombre_completo']); ?></strong>
        </div>
        <div class="stat-card">
            <span>Fecha del Sistema</span>
            <strong><?php echo date("d/m/Y"); ?></strong>
        </div>
        <div class="stat-card">
            <span>Estudiantes en Curso</span>
            <strong><?php echo count($estudiantes); ?></strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre del Estudiante</th>
                <th>Materia</th>
                <th>Calificación</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($estudiantes) > 0): ?>
                <?php foreach ($estudiantes as $est): ?>
                <tr>
                    <td><?php echo htmlspecialchars($est['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($est['materia']); ?></td>
                    <td><strong><?php echo number_format($est['nota'], 1); ?></strong></td>
                    <td>
                        <?php if ($est['nota'] >= 6.0): ?>
                            <span class="nota-badge aprobado">Aprobado</span>
                        <?php else: ?>
                            <span class="nota-badge reprobado">Reprobado</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center; padding: 40px; color: #888;">
                        No hay estudiantes registrados. Ejecuta el Script SQL para ver datos aquí.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>