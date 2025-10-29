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

// ✅ Obtener títulos de tareas (temas) únicos con fechas
$sqlTemas = "SELECT DISTINCT ct.titulo
             FROM control_tareas ct
             WHERE ct.id_estudiante = ?
             ORDER BY ct.fecha ASC";
$stmt = $conn->prepare($sqlTemas);
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$resTemas = $stmt->get_result();

$temas = [];
while ($row = $resTemas->fetch_assoc()) {
    $temas[] = $row["titulo"];
}

// ✅ Historial de control de tareas organizado
$sqlHistorial = "SELECT ct.titulo, ct.puntuacion, ct.fecha, m.nombre AS materia
                 FROM control_tareas ct
                 JOIN asignaciones a ON a.id = ct.id_asignacion
                 JOIN materias m ON m.id = a.id_materia
                 WHERE ct.id_estudiante = ?
                 ORDER BY ct.fecha ASC";
$stmt = $conn->prepare($sqlHistorial);
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$resHistorial = $stmt->get_result();

$puntuaciones = [];
while ($row = $resHistorial->fetch_assoc()) {
    $materia = $row["materia"];
    $titulo = $row["titulo"];
    $punto = $row["puntuacion"];
    $fecha = $row["fecha"];

    if (!isset($puntuaciones[$materia])) {
        $puntuaciones[$materia] = [];
    }
    $puntuaciones[$materia][$titulo] = ["punto" => $punto, "fecha" => $fecha];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mis Tareas y Calificaciones</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        h2 { text-align: center; color: #002244; margin-bottom: 20px; }
        table {
            width: 95%; margin: 20px auto; border-collapse: collapse; background: white;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2); border-radius: 10px; overflow: hidden;
        }
        th, td { border: 1px solid #ccc; padding: 12px; text-align: center; vertical-align: top; }
        th { background: #002244; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        small { display: block; color: #666; font-size: 12px; margin-top: 4px; }
        .volver {
            display: block; text-align: center; margin: 25px auto; padding: 10px 20px;
            background: #004080; color: white; border-radius: 8px; text-decoration: none;
            width: fit-content;
        }
        .volver:hover { background: #cc0000; }
        /* 📱 Estilos responsive */
@media (max-width: 768px) {
    body {
        padding: 10px;
        font-size: 14px;
    }

    table {
        width: 100%;
        font-size: 12px;
    }

    th, td {
        padding: 6px;
        word-wrap: break-word;
    }

    h2, h3 {
        font-size: 18px;
    }

    .button, .volver, input[type="submit"] {
        width: 90%;
        display: block;
        margin: 10px auto;
        font-size: 14px;
    }

    select, input, textarea {
        width: 90%;
        font-size: 14px;
    }
}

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
        <?php foreach ($temas as $titulo): ?>
            <th><?= htmlspecialchars($titulo) ?></th>
        <?php endforeach; ?>
        <th>Promedio Final</th>
    </tr>

    <?php foreach ($puntuaciones as $materia => $datos): ?>
    <tr>
        <td><?= $materia ?></td>
        <?php 
            $sum = 0; $count = 0;
            foreach ($temas as $titulo):
                if (isset($datos[$titulo])) {
                    $punto = $datos[$titulo]["punto"];
                    $fecha = $datos[$titulo]["fecha"];
                    $sum += $punto; $count++;
                } else {
                    $punto = "-";
                    $fecha = "";
                }
        ?>
            <td>
                <?= $punto ?>
                <?php if ($fecha): ?><small><?= $fecha ?></small><?php endif; ?>
            </td>
        <?php endforeach; ?>
        <td><strong><?= $count > 0 ? round($sum / $count, 2) : "-" ?></strong></td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="principal.php" class="volver">⬅️ Volver</a>

</body>
</html>
