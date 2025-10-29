<?php
session_start();
include("conexion.php");

if ($_SESSION["rol"] != "profesor") {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION["usuario"];
$stmt = $conn->prepare("SELECT p.id FROM profesores p JOIN usuarios u ON p.id_usuario = u.id WHERE u.usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$id_profesor = $stmt->get_result()->fetch_assoc()["id"];

$asignaciones = $conn->query("SELECT a.id, m.nombre AS materia, c.nombre AS curso, c.paralelo
                              FROM asignaciones a
                              JOIN materias m ON a.id_materia = m.id
                              JOIN cursos c ON a.id_curso = c.id
                              WHERE a.id_profesor = $id_profesor");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["guardar_asistencia"])) {
    $id_asignacion = $_POST["id_asignacion"];
    $fecha = $_POST["fecha"];
    foreach ($_POST["estado"] as $id_est => $estado) {
        $conn->query("INSERT INTO asistencias (id_asignacion, id_estudiante, fecha, estado)
                      VALUES ($id_asignacion, $id_est, '$fecha', '$estado')");
    }
    echo "<div style='text-align:center; padding:15px; background:#dff0d8; color:#3c763d; border-radius:8px; width:50%; margin:20px auto;'>
            ✅ Asistencia registrada correctamente.
          </div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar Asistencia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            padding: 20px;
        }
        h2 {
            color: #002244;
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            width: 80%;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
        }
        label {
            font-weight: bold;
            color: #002244;
        }
        select, input[type="date"], input[type="submit"] {
            padding: 8px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        select {
            background: #fff;
        }
        input[type="submit"] {
            background: #004080;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
            background: #cc0000;
        }
        table {
            width: 100%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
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

<h2>📅 Registrar Asistencia</h2>

<form method="POST">
    <label>Selecciona Materia - Curso:</label><br>
    <select name="id_asignacion" onchange="this.form.submit()">
        <option value="">--Seleccionar--</option>
        <?php while ($row = $asignaciones->fetch_assoc()): ?>
            <option value="<?= $row["id"]; ?>" <?= ($_POST["id_asignacion"] ?? '') == $row["id"] ? 'selected' : '' ?>>
                <?= $row["materia"] ?> - <?= $row["curso"] ?> <?= $row["paralelo"] ?>
            </option>
        <?php endwhile; ?>
    </select><br>

    <label>Fecha:</label>
    <input type="date" name="fecha" value="<?= $_POST["fecha"] ?? date('Y-m-d') ?>">
</form>

<?php
if (!empty($_POST["id_asignacion"])) {
    $id_asignacion = $_POST["id_asignacion"];
    $estudiantes = $conn->query("SELECT e.id, u.nombre_completo
                                 FROM asignaciones a
                                 JOIN inscripciones i ON i.id_curso = a.id_curso
                                 JOIN estudiantes e ON e.id = i.id_estudiante
                                 JOIN usuarios u ON u.id = e.id_usuario
                                 WHERE a.id = $id_asignacion");

    echo '<form method="POST">';
    echo '<input type="hidden" name="id_asignacion" value="' . $id_asignacion . '">';
    echo '<input type="hidden" name="fecha" value="' . ($_POST["fecha"] ?? date('Y-m-d')) . '">';
    echo '<table><tr><th>Estudiante</th><th>Estado</th></tr>';
    while ($row = $estudiantes->fetch_assoc()) {
        echo '<tr><td>' . $row["nombre_completo"] . '</td>
              <td>
                <select name="estado[' . $row["id"] . ']">
                    <option value="Presente">Presente</option>
                    <option value="Ausente">Ausente</option>
                    <option value="Justificado">Justificado</option>
                </select>
              </td></tr>';
    }
    echo '</table><br><input type="submit" name="guardar_asistencia" value="Guardar Asistencia"></form>';
}
?>

<a href="panel_profesor.php" class="volver">⬅️ Volver al Panel</a>

</body>
</html>
