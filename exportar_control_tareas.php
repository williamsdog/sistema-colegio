<?php
include("conexion.php");

$id_asignacion = $_GET["id_asignacion"];

// 1️⃣ Obtener todos los títulos de los temas de esa asignación
$sqlTemas = "SELECT DISTINCT titulo 
             FROM control_tareas 
             WHERE id_asignacion = ? 
             ORDER BY fecha ASC";
$stmt = $conn->prepare($sqlTemas);
$stmt->bind_param("i", $id_asignacion);
$stmt->execute();
$resTemas = $stmt->get_result();

$temas = [];
while ($row = $resTemas->fetch_assoc()) {
    $temas[] = $row["titulo"];
}

// 2️⃣ Obtener estudiantes con sus notas por tema
$sql = "SELECT u.nombre_completo, ct.titulo, ct.puntuacion
        FROM control_tareas ct
        JOIN estudiantes e ON e.id = ct.id_estudiante
        JOIN usuarios u ON u.id = e.id_usuario
        WHERE ct.id_asignacion = ?
        ORDER BY u.nombre_completo ASC, ct.fecha ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_asignacion);
$stmt->execute();
$resultado = $stmt->get_result();

// 3️⃣ Organizar datos en matriz [estudiante][tema] = nota
$datos = [];
while ($row = $resultado->fetch_assoc()) {
    $estudiante = $row["nombre_completo"];
    $tema = $row["titulo"];
    $puntuacion = $row["puntuacion"];

    $datos[$estudiante][$tema] = $puntuacion;
}

// 4️⃣ Cabeceras para Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=control_tareas.xls");
header("Pragma: no-cache");
header("Expires: 0");

// 5️⃣ Construcción de la tabla
echo "<table border='1'>";
echo "<tr style='background:#004080; color:white;'>";
echo "<th>Estudiante</th>";
foreach ($temas as $tema) {
    echo "<th>" . htmlspecialchars($tema) . "</th>";
}
echo "<th>Promedio Final</th>";
echo "</tr>";

// 6️⃣ Llenar filas de estudiantes
foreach ($datos as $estudiante => $notas) {
    echo "<tr>";
    echo "<td>$estudiante</td>";
    $sum = 0; $count = 0;
    foreach ($temas as $tema) {
        $nota = $notas[$tema] ?? "-";
        echo "<td>$nota</td>";
        if ($nota !== "-") { $sum += $nota; $count++; }
    }
    $promedio = $count > 0 ? round($sum / $count, 2) : "-";
    echo "<td><strong>$promedio</strong></td>";
    echo "</tr>";
}
echo "</table>";
exit();
?>

