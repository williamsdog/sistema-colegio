<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "profesor") {
    header("Location: login.php");
    exit();
}

$id_asignacion = $_GET["id_asignacion"];

// ✅ Filtrar por título o fecha
$filtro_titulo = $_GET["titulo"] ?? "";
$filtro_fecha = $_GET["fecha"] ?? "";

$sql = "SELECT u.nombre_completo, ct.titulo, ct.puntuacion, ct.fecha
        FROM control_tareas ct
        JOIN estudiantes e ON e.id = ct.id_estudiante
        JOIN usuarios u ON u.id = e.id_usuario
        WHERE ct.id_asignacion = ?";

$params = [$id_asignacion];
$types = "i";

if (!empty($filtro_titulo)) {
    $sql .= " AND ct.titulo LIKE ?";
    $params[] = "%$filtro_titulo%";
    $types .= "s";
}

if (!empty($filtro_fecha)) {
    $sql .= " AND ct.fecha = ?";
    $params[] = $filtro_fecha;
    $types .= "s";
}

$sql .= " ORDER BY ct.fecha DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$tareas = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Control de Tareas</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        h2 { text-align: center; color: #002244; }
        form { text-align: center; margin-bottom: 20px; }
        input[type="text"], input[type="date"] {
            padding: 8px; margin: 5px; border-radius: 6px; border: 1px solid #ccc;
        }
        input[type="submit"] {
            padding: 8px 16px; background: #004080; color: white; border: none; border-radius: 6px; cursor: pointer;
        }
        input[type="submit"]:hover { background: #cc0000; }
        table { width: 95%; margin: auto; border-collapse: collapse; background: white;
                box-shadow: 0px 4px 12px rgba(0,0,0,0.3); }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #002244; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .volver { display: block; text-align: center; margin: 20px auto; padding: 10px 20px;
                  background: #444; color: white; border-radius: 8px; text-decoration: none; }
        .volver:hover { background: #222; }
    </style>
</head>
<body>

<h2>📑 Historial de Control de Tareas</h2>

<form method="GET">
    <input type="hidden" name="id_asignacion" value="<?= $id_asignacion ?>">
    <input type="text" name="titulo" placeholder="Buscar por título" value="<?= htmlspecialchars($filtro_titulo) ?>">
    <input type="date" name="fecha" value="<?= htmlspecialchars($filtro_fecha) ?>">
    <input type="submit" value="🔍 Filtrar">
</form>

<table>
    <tr>
        <th>Estudiante</th>
        <th>Título</th>
        <th>Puntuación</th>
        <th>Fecha</th>
    </tr>
    <?php if ($tareas->num_rows > 0): ?>
        <?php while ($row = $tareas->fetch_assoc()): ?>
        <tr>
            <td><?= $row["nombre_completo"]; ?></td>
            <td><?= $row["titulo"]; ?></td>
            <td><?= $row["puntuacion"]; ?></td>
            <td><?= $row["fecha"]; ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="4">❌ No se encontraron registros</td></tr>
    <?php endif; ?>
</table>

<a href="panel_profesor.php" class="volver">⬅️ Volver al Panel</a>

</body>
</html>
