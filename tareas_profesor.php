<?php
session_start();
include("conexion.php");

if ($_SESSION["rol"] != "profesor") {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION["usuario"];
$stmt = $conn->prepare("SELECT p.id FROM profesores p JOIN usuarios u ON u.id = p.id_usuario WHERE u.usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$id_profesor = $stmt->get_result()->fetch_assoc()["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_asignacion = $_POST["id_asignacion"];
    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"];
    $fecha = $_POST["fecha_entrega"];

    $stmt = $conn->prepare("INSERT INTO tareas (id_asignacion, titulo, descripcion, fecha_entrega) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $id_asignacion, $titulo, $descripcion, $fecha);
    $stmt->execute();

    echo "<div style='text-align:center; padding:12px; background:#dff0d8; color:#2d6a4f; border-radius:8px; width:50%; margin:20px auto;'>
            ✅ Tarea asignada correctamente.
          </div>";
}

$asig = $conn->query("SELECT a.id, m.nombre AS materia, c.nombre AS curso, c.paralelo 
                      FROM asignaciones a
                      JOIN materias m ON m.id = a.id_materia
                      JOIN cursos c ON c.id = a.id_curso
                      WHERE a.id_profesor = $id_profesor");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Asignar Tarea</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #002244, #660000); /* Azul oscuro → Rojo oscuro */
            margin: 0;
            padding: 0;
        }
        .container {
            background: white;
            width: 60%;
            margin: 40px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 6px 14px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            color: #002244;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        select, input[type="text"], textarea, input[type="date"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            width: 100%;
        }
        textarea {
            resize: none;
        }
        input[type="submit"] {
            background: #cc0000;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        input[type="submit"]:hover {
            background: #990000;
        }
        .volver {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 10px 20px;
            background: #004080;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }
        .volver:hover {
            background: #002244;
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

<div class="container">
    <h2>📘 Asignar Nueva Tarea</h2>
    <form method="POST">
        <label><strong>Materia - Curso:</strong></label>
        <select name="id_asignacion" required>
            <?php while($row = $asig->fetch_assoc()): ?>
            <option value="<?= $row["id"] ?>">
                <?= $row["materia"] ?> - <?= $row["curso"] ?> <?= $row["paralelo"] ?>
            </option>
            <?php endwhile; ?>
        </select>

        <label><strong>Título:</strong></label>
        <input type="text" name="titulo" required>

        <label><strong>Descripción:</strong></label>
        <textarea name="descripcion" rows="4"></textarea>

        <label><strong>Fecha de entrega:</strong></label>
        <input type="date" name="fecha_entrega" required>

        <input type="submit" value="📌 Asignar Tarea">
    </form>

    <a href="panel_profesor.php" class="volver">⬅️ Volver al Panel</a>
</div>

</body>
</html>
