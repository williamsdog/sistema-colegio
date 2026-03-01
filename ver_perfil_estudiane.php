<?php
session_start();
include("conexion.php");

// ✅ Verificar que sea administrador
if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit();
}

// ✅ Obtener ID del estudiante desde la URL
if (!isset($_GET["id"])) {
    die("❌ No se especificó el estudiante.");
}
$id_estudiante = $_GET["id"];

// ✅ Obtener datos personales del estudiante
$sql_est = "SELECT u.nombre_completo, e.ci, e.fecha_nacimiento, c.nombre AS curso, c.paralelo
            FROM estudiantes e
            JOIN usuarios u ON u.id = e.id_usuario
            LEFT JOIN inscripciones i ON i.id_estudiante = e.id
            LEFT JOIN cursos c ON i.id_curso = c.id
            WHERE e.id = ?";
$stmt = $conn->prepare($sql_est);
if (!$stmt) {
    die("❌ Error en consulta de datos del estudiante: " . $conn->error);
}
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$estudiante = $stmt->get_result()->fetch_assoc();

if (!$estudiante) {
    die("⚠️ No se encontró el estudiante.");
}

// ✅ Obtener notas
$sql_notas = "SELECT m.nombre AS materia, n.trimestre, n.promedio
              FROM notas n
              JOIN asignaciones a ON n.id_asignacion = a.id
              JOIN materias m ON a.id_materia = m.id
              WHERE n.id_inscripcion IN (
                  SELECT id FROM inscripciones WHERE id_estudiante = ?
              )
              ORDER BY m.nombre, n.trimestre";
$stmt = $conn->prepare($sql_notas);
if (!$stmt) {
    die("❌ Error en consulta de notas: " . $conn->error);
}
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$notas = $stmt->get_result();

// ✅ Obtener meses con asistencias
$sql_meses = "
SELECT 
    DATE_FORMAT(fecha, '%Y-%m') AS mes,
    DATE_FORMAT(fecha, '%M %Y') AS mes_texto
FROM asistencias
WHERE id_estudiante = ?
GROUP BY mes
ORDER BY mes DESC
";
$stmt = $conn->prepare($sql_meses);
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$meses = $stmt->get_result();

// Mes seleccionado
$mesSeleccionado = $_GET["mes"] ?? null;

// Si se selecciona un mes, traer asistencias de ese mes
if ($mesSeleccionado) {
    $sql_asist = "
    SELECT fecha, estado 
    FROM asistencias 
    WHERE id_estudiante = ?
      AND DATE_FORMAT(fecha, '%Y-%m') = ?
    ORDER BY fecha
    ";
    $stmt = $conn->prepare($sql_asist);
    $stmt->bind_param("is", $id_estudiante, $mesSeleccionado);
    $stmt->execute();
    $asistencias = $stmt->get_result();
}


// ✅ Obtener observaciones con materia
$sql_obs = "SELECT o.fecha, o.observacion, m.nombre AS materia
            FROM observaciones o
            JOIN asignaciones a ON o.id_asignacion = a.id
            JOIN materias m ON a.id_materia = m.id
            WHERE o.id_estudiante = ?
            ORDER BY o.fecha DESC";
$stmt = $conn->prepare($sql_obs);
if (!$stmt) {
    die("❌ Error en la consulta de observaciones: " . $conn->error);
}
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$observaciones = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perfil del Estudiante</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e6ebf5, #fafafa);
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #002244;
            text-align: center;
            margin-bottom: 10px;
        }
        .card {
            background: white;
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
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
            border-radius: 8px;
            text-decoration: none;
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

<h2>👩‍🎓 Perfil del Estudiante</h2>

<div class="card">
    <h3>📋 Datos Personales</h3>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($estudiante["nombre_completo"]) ?></p>
    <p><strong>CI:</strong> <?= htmlspecialchars($estudiante["ci"]) ?></p>
    <p><strong>Fecha de Nacimiento:</strong> <?= htmlspecialchars($estudiante["fecha_nacimiento"]) ?></p>
    <p><strong>Curso:</strong> <?= htmlspecialchars($estudiante["curso"] . " " . $estudiante["paralelo"]) ?></p>
</div>

<div class="card">
    <h3>🧾 Notas</h3>
    <table>
        <tr>
            <th>Materia</th>
            <th>Trimestre</th>
            <th>Promedio</th>
        </tr>
        <?php if ($notas->num_rows > 0): ?>
            <?php while ($n = $notas->fetch_assoc()): ?>
            <tr>
                <td><?= $n["materia"] ?></td>
                <td><?= $n["trimestre"] ?></td>
                <td><?= $n["promedio"] ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">📭 Sin notas registradas</td></tr>
        <?php endif; ?>
    </table>
</div>

<div class="card">
    <h3>📅 Asistencias</h3>
    <!-- Botones de meses -->
    <div style="margin-bottom:15px;">
        <?php if ($meses->num_rows > 0): ?>
            <?php while ($m = $meses->fetch_assoc()): ?>
                <a href="?id=<?= $id_estudiante ?>&mes=<?= $m['mes'] ?>"
                   style="
                   padding:8px 15px;
                   background:#004080;
                   color:white;
                   border-radius:8px;
                   text-decoration:none;
                   margin:5px;
                   display:inline-block;">
                   <?= ucfirst($m['mes_texto']) ?>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p>📭 Sin registros de asistencia</p>
        <?php endif; ?>
    </div>

    <!-- Tabla del mes seleccionado -->
    <?php if (isset($asistencias)): ?>
        <table>
            <tr>
                <th>Fecha</th>
                <th>Estado</th>
            </tr>
            <?php if ($asistencias->num_rows > 0): ?>
                <?php while ($a = $asistencias->fetch_assoc()): ?>
                    <?php
                        $color = ($a["estado"] == "Falta") ? "red" : "green";
                    ?>
                    <tr>
                        <td><?= date("d/m/Y", strtotime($a["fecha"])) ?></td>
                        <td style="color:<?= $color ?>; font-weight:bold;">
                            <?= $a["estado"] ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="2">📭 Sin asistencias este mes</td></tr>
            <?php endif; ?>
        </table>
    <?php endif; ?>
</div>


<div class="card">
    <h3>🗒️ Observaciones</h3>
    <table>
        <tr>
            <th>Fecha</th>
            <th>Materia</th>
            <th>Observación</th>
        </tr>
        <?php if ($observaciones->num_rows > 0): ?>
            <?php while ($o = $observaciones->fetch_assoc()): ?>
            <tr>
                <td><?= $o["fecha"] ?></td>
                <td><?= $o["materia"] ?></td>
                <td style="text-align:left;"><?= htmlspecialchars($o["observacion"]) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">📭 Sin observaciones registradas</td></tr>
        <?php endif; ?>
    </table>
</div>

<a href="lista_estudiantes.php" class="volver">⬅️ Volver a la lista</a>

</body>
</html>
