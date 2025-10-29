<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "profesor") {
    header("Location: login.php");
    exit();
}

$id_asignacion = $_GET["id_asignacion"];

// ✅ Obtener todos los títulos de tareas (temas) de esa asignación
$sql_temas = "SELECT DISTINCT titulo FROM control_tareas WHERE id_asignacion = ? ORDER BY fecha ASC";
$stmt = $conn->prepare($sql_temas);
$stmt->bind_param("i", $id_asignacion);
$stmt->execute();
$res_temas = $stmt->get_result();

$temas = [];
while ($t = $res_temas->fetch_assoc()) {
    $temas[] = $t["titulo"];
}

//  Obtener las tareas con puntuaciones
$sql = "SELECT u.id, u.nombre_completo, ct.titulo, ct.puntuacion
        FROM control_tareas ct
        JOIN estudiantes e ON e.id = ct.id_estudiante
        JOIN usuarios u ON u.id = e.id_usuario
        WHERE ct.id_asignacion = ?
        ORDER BY u.nombre_completo, ct.fecha ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_asignacion);
$stmt->execute();
$res = $stmt->get_result();

// 📌 Organizar datos por estudiante y tema
$estudiantes = [];
while ($row = $res->fetch_assoc()) {
    $id = $row["id"];
    $nombre = $row["nombre_completo"];
    $titulo = $row["titulo"];
    $puntuacion = $row["puntuacion"];

    if (!isset($estudiantes[$id])) {
        $estudiantes[$id] = ["nombre" => $nombre, "puntos" => []];
    }
    $estudiantes[$id]["puntos"][$titulo] = $puntuacion;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Historial de Control de Tareas</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        h2 { text-align: center; color: #002244; }
        table { width: 95%; margin: auto; border-collapse: collapse; background: white;
                box-shadow: 0px 4px 12px rgba(0,0,0,0.3); }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #002244; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .volver { display: block; text-align: center; margin: 20px auto; padding: 10px 20px;
                  background: #444; color: white; border-radius: 8px; text-decoration: none; }
        .volver:hover { background: #222; }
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

<h2>📑 Control de Tareas</h2>

<table>
    <tr>
        <th>Estudiante</th>
        <?php foreach ($temas as $titulo): ?>
            <th><?= htmlspecialchars($titulo) ?></th>
        <?php endforeach; ?>
        <th>Promedio Final</th>
    </tr>

    <?php foreach ($estudiantes as $datos): ?>
    <tr>
        <td><?= $datos["nombre"]; ?></td>
        <?php
            $sum = 0; $count = 0;
            foreach ($temas as $titulo):
                $punto = $datos["puntos"][$titulo] ?? "-";
                if ($punto !== "-") { $sum += $punto; $count++; }
        ?>
            <td><?= $punto ?></td>
        <?php endforeach; ?>
        <td><strong>
            <?= $count > 0 ? round($sum / $count, 2) : "-" ?>
        </strong></td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="panel_profesor.php" class="volver">⬅️ Volver al Panel</a>
<a href="exportar_control_tareas.php?id_asignacion=<?= $id_asignacion ?>" 
   style="display:inline-block; margin:15px auto; padding:10px 20px; background:#004080; color:white; text-decoration:none; border-radius:6px;">
   📥 Descargar Excel
</a>


</body>
</html>
