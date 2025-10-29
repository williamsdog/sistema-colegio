<?php
include("conexion.php");

$id_asignacion = $_GET["id_asignacion"];

// ✅ Registrar observación (cuando se envía el formulario)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_estudiante"])) {
    $id_estudiante = $_POST["id_estudiante"];
    $observacion = trim($_POST["observacion"]);

    if (!empty($observacion)) {
        $stmt = $conn->prepare("INSERT INTO observaciones (id_estudiante, id_asignacion, observacion) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $id_estudiante, $id_asignacion, $observacion);
        $stmt->execute();
    }
}

// ✅ Listar estudiantes del curso
$sql = "SELECT i.id AS id_inscripcion, e.id AS id_estudiante, u.nombre_completo
        FROM asignaciones a
        JOIN inscripciones i ON i.id_curso = a.id_curso
        JOIN estudiantes e ON e.id = i.id_estudiante
        JOIN usuarios u ON u.id = e.id_usuario
        WHERE a.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_asignacion);
$stmt->execute();
$estudiantes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Estudiantes del Curso</title>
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
            width: 85%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
            border-radius: 10px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #002244;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        textarea {
            width: 95%;
            resize: none;
            border-radius: 6px;
            padding: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        input[type="submit"] {
            background: #004080;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #cc0000;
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
            width: fit-content;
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

<h2>📋 Lista de Estudiantes y Observaciones</h2>

<table>
    <tr>
        <th>#</th>
        <th>Nombre Completo</th>
        <th>Observaciones</th>
    </tr>
    <?php 
    $contador = 1;
    while ($row = $estudiantes->fetch_assoc()): ?>
    <tr>
        <td><?= $contador++; ?></td>
        <td><?= htmlspecialchars($row["nombre_completo"]); ?></td>
        <td>
            <form method="POST" style="margin:0;">
                <input type="hidden" name="id_estudiante" value="<?= $row["id_estudiante"]; ?>">
                <textarea name="observacion" rows="2" placeholder="Escribe una observación..."></textarea><br>
                <input type="submit" value="Guardar">
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<a href="panel_profesor.php" class="volver">⬅️ Volver al Panel</a>

</body>
</html>
