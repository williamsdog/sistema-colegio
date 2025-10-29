<?php
session_start();
include("conexion.php");

// Solo permitir al admin
if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit();
}

// Traer estudiantes
$sql = "SELECT e.id, u.nombre_completo, e.ci, e.fecha_nacimiento 
        FROM estudiantes e
        JOIN usuarios u ON e.id_usuario = u.id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <title>Lista de Estudiantes</title>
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

        /* 🔍 Estilos del buscador */
        .buscador {
            width: 90%;
            margin: 0 auto 10px auto;
            text-align: left;
        }
        .buscador input {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            width: 250px;
            font-size: 14px;
        }
        .btn-view {
    background: #008000;
    color: white;
}
.btn-view:hover {
    background: #006400;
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

<h2>📋 Lista de Estudiantes</h2>

<!-- 🔍 Buscador por apellido -->
<div class="buscador">
    <input type="text" id="buscador" placeholder="🔎 Buscar por apellido...">
</div>

<table id="tablaEstudiantes">
    <tr>
        <th>Nombre</th>
        <th>CI</th>
        <th>Fecha de Nacimiento</th>
        <th>Acciones</th>
    </tr>
    <?php while ($fila = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $fila['nombre_completo']; ?></td>
        <td><?php echo $fila['ci']; ?></td>
        <td><?php echo $fila['fecha_nacimiento']; ?></td>
        <td>
            <a class="btn btn-edit" href="editar_estudiante.php?id=<?php echo $fila['id']; ?>">✏️ Editar</a>
            <a class="btn btn-delete" 
               href="eliminar_estudiante.php?id=<?php echo $fila['id']; ?>" 
               onclick="return confirm('⚠️ ¿Seguro que deseas eliminar este estudiante?')">🗑️ Eliminar</a>
            <a class="btn btn-view" href="ver_perfil_estudiane.php?id=<?php echo $fila['id']; ?>">👁️ Ver Perfil</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<div style="text-align: center; margin-top: 20px;">
    <a href="panel_admin_unico.php" class="button">⬅️ Volver al Panel</a>
</div>

<script>
    // ✅ Filtro por apellido en tiempo real
    document.getElementById("buscador").addEventListener("keyup", function() {
        const filtro = this.value.toLowerCase();
        const filas = document.querySelectorAll("#tablaEstudiantes tr:not(:first-child)");

        filas.forEach(fila => {
            const nombre = fila.children[0].textContent.toLowerCase();
            fila.style.display = nombre.includes(filtro) ? "" : "none";
        });
    });
</script>

</body>
</html>
