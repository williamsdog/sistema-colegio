
<?php
include("conexion.php");

$id_inscripcion = $_GET["id_inscripcion"];

$sql = "DELETE FROM inscripciones WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_inscripcion);

if ($stmt->execute()) {
    echo "OK";
} else {
    echo "ERROR";
}
if (isset($_GET['id'])) {
    $id_estudiante = $_GET['id'];

    // Eliminar notas ligadas a inscripciones del estudiante
    $conn->query("DELETE FROM notas WHERE id_inscripcion IN (SELECT id FROM inscripciones WHERE id_estudiante=$id_estudiante)");

    // Eliminar asistencias
    $conn->query("DELETE FROM asistencias WHERE id_estudiante=$id_estudiante");

    // Eliminar inscripciones
    $conn->query("DELETE FROM inscripciones WHERE id_estudiante=$id_estudiante");

    // Eliminar estudiante
    $conn->query("DELETE FROM estudiantes WHERE id=$id_estudiante");
}
header("Location: lista_estudiantes.php");
exit();