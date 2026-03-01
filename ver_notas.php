<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "profesor") {
    header("Location: login.php");
    exit();
}

$id_asignacion = $_GET['id_asignacion'];

// Obtener datos de la asignación (materia y curso)
$sql = "SELECT m.nombre AS materia, c.nombre AS curso, c.paralelo 
        FROM asignaciones a
        JOIN materias m ON a.id_materia = m.id
        JOIN cursos c ON a.id_curso = c.id
        WHERE a.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_asignacion);
$stmt->execute();
$asignacion = $stmt->get_result()->fetch_assoc();

// Obtener lista de estudiantes y sus notas por trimestre
$sql_notas = "SELECT u.nombre_completo, n.trimestre, n.promedio
              FROM inscripciones i
              JOIN estudiantes e ON i.id_estudiante = e.id
              JOIN usuarios u ON e.id_usuario = u.id
              LEFT JOIN notas n ON n.id_inscripcion = i.id AND n.id_asignacion = ?
              WHERE i.id_curso = (
                  SELECT id_curso FROM asignaciones WHERE id = ?
              )
              ORDER BY u.nombre_completo, n.trimestre";
$stmt = $conn->prepare($sql_notas);
$stmt->bind_param("ii", $id_asignacion, $id_asignacion);
$stmt->execute();
$resultado = $stmt->get_result();

// Reorganizar resultados: agrupar por estudiante
$estudiantes = [];
while ($fila = $resultado->fetch_assoc()) {
    $nombre = $fila['nombre_completo'];
    if (!isset($estudiantes[$nombre])) {
        $estudiantes[$nombre] = ["1" => "-", "2" => "-", "3" => "-"];
    }
    if ($fila['trimestre']) {
        $estudiantes[$nombre][$fila['trimestre']] = $fila['promedio'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Listado de Notas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            padding: 20px;
        }
        h2 {
            color: #002244;
            text-align: center;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        }
        th, td {
            padding: 12px;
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
        a.button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background: #cc0000;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            width: fit-content;
        }
        a.button:hover {
            background: #990000;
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

<h2>📊 Notas - <?php echo $asignacion['materia'] . " | " . $asignacion['curso'] . " " . $asignacion['paralelo']; ?></h2>

<table>
    <tr>
        <th>Estudiante</th>
        <th>Trimestre 1</th>
        <th>Trimestre 2</th>
        <th>Trimestre 3</th>
        <th>Promedio Final</th>
      
    </tr>

<?php foreach ($estudiantes as $nombre => $notas): 
    $promedioFinal = "-";
    if ($notas["1"] !== "-" || $notas["2"] !== "-" || $notas["3"] !== "-") {
        $sum = 0; $count = 0;
        foreach ($notas as $n) {
            if ($n !== "-") { $sum += $n; $count++; }
        }
        $promedioFinal = $count > 0 ? round($sum / $count, 2) : "-";
    }
?>
<tr>
    <td><?php echo $nombre; ?></td>

    <td style="color: <?= ($notas['1'] !== '-' && $notas['1'] < 51) ? 'red' : 'black'; ?>;">
        <?= $notas['1']; ?>
    </td>

    <td style="color: <?= ($notas['2'] !== '-' && $notas['2'] < 51) ? 'red' : 'black'; ?>;">
        <?= $notas['2']; ?>
    </td>

    <td style="color: <?= ($notas['3'] !== '-' && $notas['3'] < 51) ? 'red' : 'black'; ?>;">
        <?= $notas['3']; ?>
    </td>

    <td style="font-weight:bold; color: <?= ($promedioFinal !== '-' && $promedioFinal < 51) ? 'red' : '#004080'; ?>;">
        <?= $promedioFinal; ?>
    </td>
    
</tr>
<?php endforeach; ?>

</table>

<a href="panel_profesor.php" class="button">⬅️ Volver al Panel</a>

</body>
</html>
