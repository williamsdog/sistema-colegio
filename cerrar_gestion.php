<?php
session_start();
include("conexion.php");

// 🔐 Solo administrador
if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "administrador") {
    die("⛔ Acceso denegado");
}

/* ===============================
   📅 OBTENER GESTIÓN AUTOMÁTICA
=================================*/
$sqlGestion = "SELECT MAX(gestion) AS gestion_actual FROM inscripciones";
$resGestion = $conn->query($sqlGestion)->fetch_assoc();

$gestion_actual = intval($resGestion[   "gestion_actual"]);
$nueva_gestion  = $gestion_actual + 1;

/* ===============================
   🧠 MAPA DE CURSOS (minúsculas)
=================================*/
$mapa_cursos = [
    "primero" => "segundo",
    "segundo" => "tercero",
    "tercero" => "cuarto",
    "cuarto"  => "quinto",
    "quinto"  => "sexto"
];

/* ===============================
   📌 OBTENER INSCRIPCIONES
=================================*/
$sql = "
SELECT i.id_estudiante, c.nombre AS curso, c.paralelo
FROM inscripciones i
JOIN cursos c ON i.id_curso = c.id
WHERE i.gestion = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $gestion_actual);
$stmt->execute();
$result = $stmt->get_result();

$procesados = 0;

while ($row = $result->fetch_assoc()) {

    $id_estudiante = $row["id_estudiante"];
    $curso_actual  = strtolower(trim($row["curso"]));
    $paralelo      = $row["paralelo"];

    // ❌ Sexto no sube
    if ($curso_actual === "sexto") {
        continue;
    }

    // 🔎 Ver si existe curso siguiente
    if (!isset($mapa_cursos[$curso_actual])) {
        continue;
    }

    $nuevo_curso = $mapa_cursos[$curso_actual];

    // 🔎 Buscar ID del nuevo curso
    $sqlCurso = "SELECT id FROM cursos WHERE nombre = ? AND paralelo = ?";
    $stmt2 = $conn->prepare($sqlCurso);
    $stmt2->bind_param("ss", $nuevo_curso, $paralelo);
    $stmt2->execute();
    $resCurso = $stmt2->get_result()->fetch_assoc();

    if (!$resCurso) {
        continue;
    }

    $id_nuevo_curso = $resCurso["id"];

    /* ===============================
       🔒 EVITAR DUPLICADOS
    ================================*/
    $check = $conn->prepare("
        SELECT id FROM inscripciones 
        WHERE id_estudiante = ? AND gestion = ?
    ");
    $check->bind_param("ii", $id_estudiante, $nueva_gestion);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        continue;
    }

    // ➕ Insertar nueva inscripción
    $insert = $conn->prepare("
        INSERT INTO inscripciones (id_estudiante, id_curso, gestion)
        VALUES (?, ?, ?)
    ");
    $insert->bind_param("iii", $id_estudiante, $id_nuevo_curso, $nueva_gestion);
    $insert->execute();

    $procesados++;
}

/* ===============================
   ✅ MENSAJE FINAL
=================================*/
echo "
<div style='
    margin:100px auto;
    width:60%;
    padding:25px;
    background:#ddffdd;
    border-left:8px solid #00aa00;
    font-size:18px;
    text-align:center;
    border-radius:10px;
'>
✅ Gestión <b>$gestion_actual</b> cerrada correctamente<br><br>
👩‍🎓 Estudiantes promovidos a <b>$nueva_gestion</b>: <b>$procesados</b>
</div>
";
?>

<a href="panel_admin_unico.php" class="logout">
    <center>⬅️ Volver al panel</center>
</a>
