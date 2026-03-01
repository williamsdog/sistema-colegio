<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

// Validar datos
if (!isset($_POST["id_estudiante"])) {
    die("❌ Datos incompletos.");
}

$id_estudiante = intval($_POST["id_estudiante"]);
$frase = trim($_POST["frase"]);

// 📁 Carpeta de subida
$carpeta = "uploads/promo/";

// Crear carpeta si no existe
if (!file_exists($carpeta)) {
    mkdir($carpeta, 0777, true);
}

// 🖼️ Validar imagen
$archivo = $_FILES["foto"];
$ext = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));
$permitidas = ["jpg", "jpeg", "png", "webp"];

if (!in_array($ext, $permitidas)) {
    die("❌ Solo se permiten imágenes JPG, PNG o WEBP.");
}

// Nombre único de archivo
$nombreArchivo = "promo_" . $id_estudiante . "_" . time() . "." . $ext;
$rutaFinal = $carpeta . $nombreArchivo;

// Subir imagen
if (!move_uploaded_file($archivo["tmp_name"], $rutaFinal)) {
    die("❌ Error al subir la imagen.");
}

// 🔍 Ver si ya existe promo
$check = $conn->prepare("SELECT id FROM promo WHERE id_estudiante = ?");
$check->bind_param("i", $id_estudiante);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    // 🔁 Actualizar
    $sql = "UPDATE promo SET foto = ?, frase = ?, fecha = NOW() WHERE id_estudiante = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $rutaFinal, $frase, $id_estudiante);
} else {
    // ➕ Insertar nuevo
    $sql = "INSERT INTO promo (foto, frase, id_estudiante) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $rutaFinal, $frase, $id_estudiante);
}

// Ejecutar
if ($stmt->execute()) {
    echo "
    <div style='
        margin:100px auto;
        width:60%;
        padding:20px;
        background:#ddffdd;
        color:#060;
        border-left:8px solid #00aa00;
        font-weight:bold;
        text-align:center;
        border-radius:10px;
        font-size:18px;
    '>
    ✅ ¡Tu foto y frase de promoción fueron guardadas correctamente!
    <br><br>
    <a href='mi_promo.php' style='color:#004080;'>⬅️ Volver</a>
    </div>
    ";
} else {
    die("❌ Error al guardar en la base de datos.");
}
?>
