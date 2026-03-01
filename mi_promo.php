<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION["usuario"];

// 🔍 Obtener datos del estudiante y curso real
$sql = "SELECT e.id, c.nombre AS curso, c.paralelo
        FROM estudiantes e
        JOIN usuarios u ON e.id_usuario = u.id
        JOIN inscripciones i ON i.id_estudiante = e.id
        JOIN cursos c ON i.id_curso = c.id
        WHERE u.usuario = ?
        ORDER BY i.gestion DESC
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$datos = $stmt->get_result()->fetch_assoc();

// 🛑 Validar si no se encontró estudiante
if (!$datos) {
    die("❌ No se pudieron obtener los datos del estudiante.");
}

$id_estudiante = $datos["id"];

// 🔥 Texto completo del curso (ej: "Sexto A", "6 B", "6to C")
$cursoTexto = strtolower($datos["curso"] . " " . $datos["paralelo"]);

// ✅ SOLO 6TO puede entrar (detección flexible)
if (
    strpos($cursoTexto, "6") === false &&
    strpos($cursoTexto, "sexto") === false
) {
    echo "<div style='
        margin:100px auto;
        width:60%;
        padding:20px;
        background:#ffdddd;
        color:#900;
        border-left:8px solid #cc0000;
        font-weight:bold;
        text-align:center;
        border-radius:10px;
        font-size:18px;
    '>
    ⛔ Esta sección es solo para estudiantes de 6to de secundaria
    </div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi Promo</title>
<style>
body {
    font-family: Arial;
    background: #f4f6fc;
    text-align: center;
}
.card {
    background: white;
    width: 350px;
    margin: 40px auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,.3);
}
input, textarea, button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
}
button {
    background: #004080;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #cc0000;
}
</style>
</head>

<body>

<div class="card">
    <h2>🎓 Mi Promo</h2>

    <form action="guardar_promo.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_estudiante" value="<?= $id_estudiante ?>">

        <label>📷 Foto Promoción</label>
        <input type="file" name="foto" accept="image/*" required>

        <label>💬 Mi Frase</label>
        <textarea name="frase" maxlength="100" placeholder="Escribe tu frase..." required></textarea>

        <button type="submit">Guardar Promo</button>
        <div style="text-align: center; margin-top: 20px;">
    <a href="principal.php">Volver al Panel</a>
    </form>
</div>

</body>
</html>
