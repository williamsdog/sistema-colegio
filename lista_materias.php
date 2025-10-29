<?php
include("conexion.php");

if (isset($_GET["eliminar"])) {
    $conn->query("DELETE FROM materias WHERE id = {$_GET["eliminar"]}");
    header("Location: lista_materias.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["guardar"])) {
    $sql = "UPDATE materias SET nombre=?, descripcion=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $_POST["nombre"], $_POST["descripcion"], $_POST["id"]);
    $stmt->execute();
    header("Location: lista_materias.php");
    exit();
}

$res = $conn->query("SELECT * FROM materias");
?>

<!DOCTYPE html>
<html>
<head><title>Materias</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


</head>
<body>
<h2 style="text-align: center;">Lista de Materias</h2>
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
<table border="1" cellpadding="8">
    <tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr>
    <?php while ($row = $res->fetch_assoc()): ?>
    <tr>
        <form method="POST">
            <td><?php echo $row["id"]; ?></td>
            <td><input type="text" name="nombre" value="<?php echo $row["nombre"]; ?>"></td>
            <td><input type="text" name="descripcion" value="<?php echo $row["descripcion"]; ?>"></td>
            <td>
                <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                <input type="submit" name="guardar" value="Guardar">
                <a href="?eliminar=<?php echo $row["id"]; ?>" onclick="return confirm('¿Eliminar materia?')">Eliminar</a>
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
