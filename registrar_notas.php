<?php
include("conexion.php");

$id_asignacion = $_GET["id_asignacion"];

$sql = "SELECT i.id AS id_inscripcion, u.nombre_completo
        FROM asignaciones a
        JOIN inscripciones i ON i.id_curso = a.id_curso
        JOIN estudiantes e ON e.id = i.id_estudiante
        JOIN usuarios u ON u.id = e.id_usuario
        WHERE a.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_asignacion);
$stmt->execute();
$estudiantes = $stmt->get_result();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $trimestre = $_POST["trimestre"];
    foreach ($_POST["nota"] as $id_inscripcion => $nota) {
        $promedio = $nota; // en este caso una nota final por trimestre

        $sql_insert = "INSERT INTO notas (id_inscripcion, id_asignacion, trimestre, promedio)
                       VALUES (?, ?, ?, ?)
                       ON DUPLICATE KEY UPDATE 
                       promedio = VALUES(promedio)";
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("iiid", $id_inscripcion, $id_asignacion, $trimestre, $promedio);
        $stmt->execute();
    }

    echo "<div style='text-align:center; padding:20px; background:#dff0d8; color:#3c763d; border-radius:10px; width:50%; margin:20px auto;'>
            ✅ Notas del trimestre registradas correctamente.
          </div>
          <div style='text-align:center;'><a href='panel_profesor.php' style='padding:10px 20px; background:#004080; color:white; border-radius:8px; text-decoration:none;'>⬅️ Volver al panel</a></div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar Notas</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 0; padding: 20px; }
        h2 { text-align: center; color: #002244; }
        form { width: 85%; margin: 20px auto; background: white; padding: 25px; border-radius: 12px;
               box-shadow: 0px 4px 12px rgba(0,0,0,0.3); }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
        th { background: #002244; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        input[type="number"] { width: 80px; padding: 6px; border: 1px solid #ccc; border-radius: 6px; text-align: center; }
        input[type="submit"] { display: block; width: 200px; margin: 20px auto; padding: 12px; background: #004080;
                              color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
        input[type="submit"]:hover { background: #cc0000; }
        .volver { display: block; text-align: center; margin: 15px auto; padding: 10px 20px;
                  background: #004080; color: white; border-radius: 8px; text-decoration: none; width: fit-content; }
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

<h2>✏️ Registrar Notas por Trimestre</h2>

<form method="POST">
    <label><strong>Selecciona Trimestre:</strong></label>
    <select name="trimestre" required>
        <option value="1">Trimestre 1</option>
        <option value="2">Trimestre 2</option>
        <option value="3">Trimestre 3</option>
    </select>

    <table>
        <tr>
            <th>Estudiante</th>
            <th>Nota</th>
        </tr>
        <?php while ($row = $estudiantes->fetch_assoc()): ?>
        <tr>
            <td><?= $row["nombre_completo"]; ?></td>
            <td><input type="number" name="nota[<?= $row['id_inscripcion']; ?>]" step="0.01" required></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <input type="submit" value="💾 Guardar Notas">
</form>

<a href="panel_profesor.php" class="volver">⬅️ Volver al Panel</a>

</body>
</html>
