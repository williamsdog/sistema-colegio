<?php
session_start();
include("conexion.php");

// Solo permitir al admin
if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit();
}

// Obtener ID
if (!isset($_GET['id'])) {
    header("Location: lista_estudiantes.php");
    exit();
}
$id_estudiante = $_GET['id'];

// Traer datos actuales
$sql = "SELECT e.id, u.nombre_completo, e.ci, e.fecha_nacimiento 
        FROM estudiantes e
        JOIN usuarios u ON e.id_usuario = u.id
        WHERE e.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$result = $stmt->get_result();
$estudiante = $result->fetch_assoc();

// Guardar cambios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $ci = $_POST['ci'];
    $fecha_nac = $_POST['fecha_nacimiento'];

    // Actualizar usuarios
    $sql_user = "UPDATE usuarios SET nombre_completo = ? WHERE id = (SELECT id_usuario FROM estudiantes WHERE id = ?)";
    $stmt = $conn->prepare($sql_user);
    $stmt->bind_param("si", $nombre, $id_estudiante);
    $stmt->execute();

    // Actualizar estudiante
    $sql_est = "UPDATE estudiantes SET ci = ?, fecha_nacimiento = ? WHERE id = ?";
    $stmt = $conn->prepare($sql_est);
    $stmt->bind_param("ssi", $ci, $fecha_nac, $id_estudiante);
    $stmt->execute();

    header("Location: lista_estudiantes.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Estudiante</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #002244, #cc0000);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 400px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            color: #002244;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        input[type="text"], input[type="date"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: #004080;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 10px;
        }
        .btn:hover {
            background: #002244;
        }
        .btn-cancel {
            background: #cc0000;
        }
        .btn-cancel:hover {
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

<div class="form-container">
    <h2>✏️ Editar Estudiante</h2>
    <form method="post">
        <label>Nombre Completo</label>
        <input type="text" name="nombre" value="<?php echo $estudiante['nombre_completo']; ?>" required>

        <label>CI</label>
        <input type="text" name="ci" value="<?php echo $estudiante['ci']; ?>" required>

        <label>Fecha de Nacimiento</label>
        <input type="date" name="fecha_nacimiento" value="<?php echo $estudiante['fecha_nacimiento']; ?>" required>

        <button type="submit" class="btn"><center>💾 Guardar Cambios    </center></button>
        <a href="lista_estudiantes.php" class="btn btn-cancel"><center>❌ Cancelar</center></a>
    </form>
</div>

</body>
</html>
