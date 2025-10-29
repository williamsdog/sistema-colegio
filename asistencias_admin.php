<?php
include("conexion.php");

// Obtener lista de cursos
$cursos = $conn->query("SELECT id, nombre, paralelo FROM cursos");

$id_curso = $_GET['id_curso'] ?? null;
$fecha = $_POST['fecha'] ?? null;
$asistencias = [];
$resumen = ["Presente" => 0, "Ausente" => 0, "Falta" => 0];

if ($id_curso && $fecha) {
    $stmt = $conn->prepare("
        SELECT u.nombre_completo, a.estado
        FROM asistencias a
        JOIN estudiantes e ON a.id_estudiante = e.id
        JOIN usuarios u ON u.id = e.id_usuario
        JOIN asignaciones asi ON a.id_asignacion = asi.id
        WHERE asi.id_curso = ? AND a.fecha = ?
    ");
    $stmt->bind_param("is", $id_curso, $fecha);
    $stmt->execute();
    $asistencias = $stmt->get_result();

    // Calcular resumen
    while ($row = $asistencias->fetch_assoc()) {
        if (isset($resumen[$row["estado"]])) {
            $resumen[$row["estado"]]++;
        }
        $data[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>📅 Historial de Asistencias</title>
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
        }
        .cursos {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            margin: 20px auto;
        }
        .cursos a {
            display: inline-block;
            padding: 15px 25px;
            background: #004080;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s, transform 0.2s;
        }
        .cursos a:hover {
            background: #cc0000;
            transform: scale(1.05);
        }
        .formulario {
            margin: 20px auto;
            text-align: center;
        }
        input[type="date"], input[type="submit"] {
            padding: 10px;
            margin: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background: #004080;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #cc0000;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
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
        .resumen {
            width: 50%;
            margin: 20px auto;
            text-align: center;
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        }
        .resumen h3 {
            margin-bottom: 10px;
            color: #002244;
        }
        .resumen p {
            margin: 5px 0;
            font-size: 16px;
        }
        .volver {
            display: block;
            text-align: center;
            margin: 20px;
            text-decoration: none;
            padding: 10px 20px;
            background: #004080;
            color: white;
            border-radius: 8px;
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

<h2>📅 Historial de Asistencias</h2>

<!-- Botones de cursos -->
<div class="cursos">
    <?php while ($c = $cursos->fetch_assoc()): ?>
        <a href="?id_curso=<?= $c["id"]; ?>">
            <?= $c["nombre"] . " " . $c["paralelo"]; ?>
        </a>
    <?php endwhile; ?>
</div>

<!-- Formulario de fecha solo si se selecciona un curso -->
<?php if ($id_curso): ?>
<div class="formulario">
    <form method="POST">
        <label>Seleccionar fecha:</label>
        <input type="date" name="fecha" required>
        <input type="submit" value="Consultar">
    </form>
</div>
<?php endif; ?>

<!-- Resultados de asistencias -->
<?php if ($id_curso && $fecha): ?>
    <h3 style="text-align:center;">Asistencias del <?= $fecha; ?></h3>
    <?php if (!empty($data)): ?>
    <table>
        <tr><th>Estudiante</th><th>Estado</th></tr>
        <?php foreach ($data as $row): ?>
            <tr>
                <td><?= $row["nombre_completo"]; ?></td>
                <td><?= $row["estado"]; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Resumen -->
    <div class="resumen">
        <h3>📊 Resumen del día</h3>
        <p>✅ Presentes: <strong><?= $resumen["Presente"]; ?></strong></p>
        <p>❌ Ausentes: <strong><?= $resumen["Ausente"]; ?></strong></p>
        <p>⚠️ Faltas: <strong><?= $resumen["Falta"]; ?></strong></p>
    </div>
    <?php else: ?>
        <p style="text-align:center; color:red;">⚠️ No se encontraron registros de asistencia en esta fecha.</p>
    <?php endif; ?>
<?php endif; ?>

<a href="panel_admin_unico.php" class="volver">⬅️ Volver</a>

</body>
</html>
