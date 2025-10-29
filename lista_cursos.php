<?php
include("conexion.php");

// Eliminar curso
if (isset($_GET["eliminar"])) {
    $id = $_GET["eliminar"];
    $conn->query("DELETE FROM cursos WHERE id = $id");
    header("Location: lista_cursos.php");
    exit();
}

// Guardar cambios
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["guardar"])) {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $nivel = $_POST["nivel"];
    $paralelo = $_POST["paralelo"];

    $sql = "UPDATE cursos SET nombre=?, nivel=?, paralelo=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nombre, $nivel, $paralelo, $id);
    $stmt->execute();
    header("Location: lista_cursos.php");
    exit();
}

// Obtener lista
$cursos = $conn->query("SELECT * FROM cursos");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Lista de Cursos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #002244;
            text-align: center;
        }
        table {
            width: 90%;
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
        a.btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            margin: 2px;
            display: inline-block;
        }
        .btn-edit {
            background: #004080;
            color: white;
        }
        .btn-edit:hover {
            background: #003366;
        }
        .btn-delete {
            background: #cc0000;
            color: white;
        }
        .btn-delete:hover {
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
<body >

<h2 style="text-align: center;">Lista de Cursos</h2>

<table>
    <tr>
        <th>ID</th><th>Nombre</th><th>Nivel</th><th>Paralelo</th><th>Acciones</th>
    </tr>
    <?php while($row = $cursos->fetch_assoc()): ?>
    <tr>
        <form method="POST">
            <td><?php echo $row["id"]; ?></td>
            <td><input type="text" name="nombre" value="<?php echo $row["nombre"]; ?>"></td>
            <td><input type="text" name="nivel" value="<?php echo $row["nivel"]; ?>"></td>
            <td><input type="text" name="paralelo" value="<?php echo $row["paralelo"]; ?>"></td>
            <td>
                <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                <input type="submit" name="guardar" value="Guardar" class="btn guardar">
                <a href="lista_cursos.php?eliminar=<?php echo $row["id"]; ?>" class="btn eliminar" onclick="return confirm('¿Eliminar curso?');">Eliminar</a>
            </td>
        </form>
    </tr>
    <?php endwhile; ?>
</table>

<div style="text-align: center; margin-top: 20px;">
    <a href="panel_admin_unico.php">Volver al Panel</a>
</div>

</body>
</html>
