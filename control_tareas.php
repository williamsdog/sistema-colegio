<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "profesor") {
    header("Location: login.php");
    exit();
}

$id_asignacion = $_GET["id_asignacion"];

// ✅ Guardar datos
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["guardar_tarea"])) {
    $titulo = $_POST["titulo"];
    $fecha = date("Y-m-d");

    foreach ($_POST["puntuacion"] as $id_est => $puntuacion) {
        if ($puntuacion !== "") {
            $stmt = $conn->prepare("INSERT INTO control_tareas (id_asignacion, id_estudiante, titulo, puntuacion, fecha) 
                                    VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisis", $id_asignacion, $id_est, $titulo, $puntuacion, $fecha);
            $stmt->execute();
        }
    }

    echo "<div style='text-align:center; padding:10px; background:#dff0d8; color:#3c763d;'>
            ✅ Tarea registrada correctamente.
          </div>";
}

// ✅ Obtener estudiantes del curso
$sql = "SELECT e.id, u.nombre_completo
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

    <title>Control de Tareas</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        h2 { text-align: center; color: #002244; }
        form { width: 90%; margin: auto; background: #fff; padding: 20px; border-radius: 10px;
               box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #002244; color: white; }
        input[type="number"] { width: 70px; padding: 5px; border-radius: 5px; border: 1px solid #ccc; text-align: center; }
        input[type="text"] { width: 50%; padding: 8px; margin-bottom: 10px; border-radius: 5px; border: 1px solid #aaa; }
        input[type="submit"] { margin-top: 20px; padding: 10px 20px; background: #004080; color: white; border: none; border-radius: 8px; cursor: pointer; }
        input[type="submit"]:hover { background: #cc0000; }
        .volver { display: block; text-align: center; margin: 20px auto; padding: 10px 20px; background: #444; color: white; border-radius: 8px; text-decoration: none; }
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

<h2>📝 Control de Tareas</h2>

<form method="POST">
    <label><strong>Título del Tema:</strong></label><br>
    <input type="text" name="titulo" placeholder="Ejemplo: Lectura Capítulo 1" required><br>

    <table>
        <tr>
            <th>Estudiante</th>
            <th>Puntuación (0 - 100)</th>
        </tr>
        <?php while ($row = $estudiantes->fetch_assoc()): ?>
        <tr>
            <td><?= $row["nombre_completo"]; ?></td>
            <td><input type="number" name="puntuacion[<?= $row['id']; ?>]" min="0" max="100"></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <input type="submit" name="guardar_tarea" value="💾 Guardar Tareas">
</form>

<a href="panel_profesor.php" class="volver">⬅️ Volver al Panel</a>

</body>
</html>
