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
}

$asig = $conn->query("SELECT a.id, m.nombre AS materia, c.nombre AS curso, c.paralelo 
                      FROM asignaciones a
                      JOIN materias m ON m.id = a.id_materia
                      JOIN cursos c ON c.id = a.id_curso
                      WHERE a.id_profesor = $id_profesor");
?>

<h2>Asignar Tarea</h2>
<form method="POST">
    Materia - Curso:
    <select name="id_asignacion">
        <?php while($row = $asig->fetch_assoc()): ?>
        <option value="<?= $row["id"] ?>">
            <?= $row["materia"] ?> - <?= $row["curso"] ?> <?= $row["paralelo"] ?>
        </option>
        <?php endwhile; ?>
    </select><br><br>

    Título: <input type="text" name="titulo" required><br>
    Descripción:<br>
    <textarea name="descripcion" rows="4" cols="50"></textarea><br>
    Fecha entrega: <input type="date" name="fecha_entrega"><br><br>
    <input type="submit" value="Asignar Tarea">
</form>

<a href="panel_profesor.php">Volver</a>
