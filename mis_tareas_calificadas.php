<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "estudiante") {
    header("Location: login.php");
    exit();
}

// ✅ Obtener ID del estudiante
$usuario = $_SESSION["usuario"];
$stmt = $conn->prepare("SELECT e.id FROM estudiantes e JOIN usuarios u ON u.id = e.id_usuario WHERE u.usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$id_estudiante = $stmt->get_result()->fetch_assoc()["id"];

// ✅ Tareas pendientes (de la tabla `tareas`)
$sqlPendientes = "SELECT t.titulo, t.descripcion, t.fecha_entrega, m.nombre AS materia
                  FROM tareas t
                  JOIN asignaciones a ON a.id = t.id_asignacion
                  JOIN materias m ON m.id = a.id_materia
                  JOIN inscripciones i ON i.id_curso = a.id_curso
                  WHERE i.id_estudiante = ? AND t.fecha_entrega >= CURDATE()
                  ORDER BY t.fecha_entrega ASC";
$stmt = $conn->prepare($sqlPendientes);
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$pendientes = $stmt->get_result();

// ✅ Historial de control de tareas (tabla `control_tareas`)
$sqlHistorial = "SELECT ct.titulo, ct.puntuacion, ct.fecha, m.nombre AS materia
                 FROM control_tareas ct
                 JOIN asignaciones a ON a.id = ct.id_asignacion
                 JOIN materias m ON m.id = a.id_materia
                 WHERE ct.id_estudiante = ?
                 ORDER BY ct.fecha DESC";
$stmt = $conn->prepare($sqlHistorial);
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$historial = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Tareas y Calificaciones</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        h2 { text-align: center; color: #002244; margin-bottom: 20px; }
        table {
            width: 95%; margin: 20px auto; border-collapse: collapse; background: white;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2); border-radius: 10px; overflow: hidden;
        }
        th, td { border: 1px solid #ccc; padding: 12px; text-align: center; }
        th { background: #002244; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .volver {
            display: block; text-align: center; margin: 25px auto; padding: 10px 20px;
            background: #004080; color: white; border-radius: 8px; text-decoration: none;
            width: fit-content;
        }
        .volver:hover { background: #cc0000; }
    </style>
</head>
<body>

<h2>📚 Mis Tareas Pendientes</h2>
<table>
    <tr>
        <th>Materia</th>
        <th>Título</th>
        <th>Descripción</th>
        <th>Fecha de Entrega</th>
    </tr>
    <?php if ($pendientes->num_rows > 0): ?>
        <?php while ($row = $pendientes->fetch_assoc()): ?>
        <tr>
            <td><?= $row["materia"] ?></td>
            <td><?= $row["titulo"] ?></td>
            <td><?= $row["descripcion"] ?></td>
            <td><?= $row["fecha_entrega"] ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="4">✅ No tienes tareas pendientes</td></tr>
    <?php endif; ?>
</table>

<h2>📑 Historial de Calificaciones</h2>
<table>
    <tr>
        <th>Materia</th>
        <th>Título</th>
        <th>Puntuación</th>
        <th>Fecha</th>
    </tr>
    <?php if ($historial->num_rows > 0): ?>
        <?php while ($row = $historial->fetch_assoc()): ?>
        <tr>
            <td><?= $row["materia"] ?></td>
            <td><?= $row["titulo"] ?></td>
            <td><?= $row["puntuacion"] ?>/100</td>
            <td><?= $row["fecha"] ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="4">📭 Aún no tienes calificaciones registradas</td></tr>
    <?php endif; ?>
</table>

<a href="principal.php" class="volver">⬅️ Volver</a>

</body>
</html>
