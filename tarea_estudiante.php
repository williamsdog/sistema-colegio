<?php
session_start();
include("conexion.php");

if ($_SESSION["rol"] != "estudiante") {
    header("Location: login.php");
    exit(); 
}

$usuario = $_SESSION["usuario"];
$stmt = $conn->prepare("SELECT e.id FROM estudiantes e JOIN usuarios u ON u.id = e.id_usuario WHERE u.usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$id_estudiante = $stmt->get_result()->fetch_assoc()["id"];

$stmt = $conn->prepare("SELECT i.id_curso FROM inscripciones i WHERE i.id_estudiante = ? ORDER BY gestion DESC LIMIT 1");
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$id_curso = $stmt->get_result()->fetch_assoc()["id_curso"];

// 🔹 Consultar todas las tareas (incluyendo vencidas)
$tareas = $conn->query("
    SELECT t.titulo, t.descripcion, t.fecha_entrega, m.nombre AS materia
    FROM tareas t
    JOIN asignaciones a ON a.id = t.id_asignacion
    JOIN materias m ON m.id = a.id_materia
    JOIN inscripciones i ON i.id_curso = a.id_curso
    WHERE i.id_estudiante = $id_estudiante
    ORDER BY t.fecha_entrega ASC
");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mis Tareas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #002244;
            margin-bottom: 20px;
        }
        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
            font-size: 15px;
        }
        th {
            background: #002244;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .vencida {
            color: #cc0000;
            font-weight: bold;
        }
        .vigente {
            color: #002244;
        }
        .volver {
            display: block;
            text-align: center;
            margin: 25px auto;
            padding: 10px 20px;
            background: #004080;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            width: fit-content;
            transition: background 0.3s ease;
        }
        .volver:hover {
            background: #cc0000;
        }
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

<h2>📚 Mis Tareas</h2>

<table>
    <tr>
        <th>Materia</th>
        <th>Título</th>
        <th>Descripción</th>
        <th>Fecha de Entrega</th>
        <th>Estado</th>
    </tr>
    <?php 
    $hoy = date("Y-m-d");
    while ($row = $tareas->fetch_assoc()): 
        $estado = ($row["fecha_entrega"] < $hoy) ? "Vencida" : "Vigente";
        $clase = ($estado == "Vencida") ? "vencida" : "vigente";
    ?>
    <tr>
        <td><?= $row["materia"] ?></td>
        <td><?= $row["titulo"] ?></td>
        <td><?= $row["descripcion"] ?></td>
        <td><?= $row["fecha_entrega"] ?></td>
        <td class="<?= $clase ?>"><?= $estado ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<a href="principal.php" class="volver">⬅️ Volver</a>

</body>
</html>
