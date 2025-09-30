<?php
include("conexion.php");

$id_asignacion = $_GET["id_asignacion"];

$sql = "SELECT i.id AS id_inscripcion, u.nombre_completo
        FROM asignaciones a
        JOIN inscripciones i ON i.id_curso = a.id_curso
        JOIN estudiantes e ON e.id = i.id_estudiante
        JOIN usuarios u ON u.id = e.id_usuario
        WHERE a.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_asignacion);
$stmt->execute();
$estudiantes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estudiantes del Curso</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #002244;
            margin-bottom: 20px;
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
            font-size: 16px;
        }
        th {
            background: #002244;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            margin: 2px;
            cursor: pointer;
        }
        .btn-eliminar {
            background: #cc0000;
            color: white;
            border: none;
        }
        .btn-eliminar:hover {
            background: #990000;
        }
        .btn-cardex {
            background: #004080;
            color: white;
            border: none;
        }
        .btn-cardex:hover {
            background: #0066cc;
        }
        .volver {
            display: block;
            text-align: center;
            margin: 25px auto;
            padding: 10px 20px;
            background: #004080;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            width: fit-content;
            transition: background 0.3s ease;
        }
        .volver:hover {
            background: #cc0000;
        }
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 50%;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.4);
            text-align: center;
        }
        .modal-content h3 {
            margin-bottom: 15px;
            color: #002244;
        }
        textarea {
            width: 90%;
            height: 100px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        .cerrar {
            background: #cc0000;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .cerrar:hover {
            background: #990000;
        }
        .guardar {
            background: #004080;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .guardar:hover {
            background: #0066cc;
        }
    </style>
</head>
<body>

<h2>📋 Estudiantes Inscritos</h2>

<table id="tablaEstudiantes">
    <tr>
        <th>#</th>
        <th>Nombre Completo</th>
        <th>Acciones</th>
    </tr>
    <?php 
    $contador = 1;
    while ($row = $estudiantes->fetch_assoc()): ?>
    <tr id="fila<?= $row['id_inscripcion']; ?>">
        <td><?= $contador++; ?></td>
        <td><?= $row["nombre_completo"]; ?></td>
        <td>
            <button class="btn btn-cardex" onclick="abrirCardex('<?= $row['nombre_completo']; ?>')">📋 Ver Cardex</button>
            <button class="btn btn-eliminar" onclick="confirmarEliminar(<?= $row['id_inscripcion']; ?>)">🗑 Eliminar</button>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<a href="panel_profesor.php" class="volver">⬅️ Volver al Panel</a>

<!-- Modal Cardex -->
<div class="modal" id="modalCardex">
    <div class="modal-content">
        <h3 id="tituloCardex">Cardex del Estudiante</h3>
        <textarea placeholder="Escribe observaciones del estudiante..."></textarea><br>
        <button class="guardar">💾 Guardar</button>
        <button class="cerrar" onclick="cerrarCardex()">❌ Cerrar</button>
    </div>
</div>

<script>
function abrirCardex(nombre) {
    document.getElementById("tituloCardex").innerText = "Cardex de " + nombre;
    document.getElementById("modalCardex").style.display = "flex";
}
function cerrarCardex() {
    document.getElementById("modalCardex").style.display = "none";
}
function confirmarEliminar(id) {
    if (confirm("¿Seguro que quieres eliminar este estudiante de la lista?")) {
        fetch("eliminar_estudiante.php?id_inscripcion=" + id)
        .then(res => res.text())
        .then(data => {
            if (data.includes("OK")) {
                document.getElementById("fila" + id).remove();
                alert("✅ Estudiante eliminado correctamente");
            } else {
                alert("❌ Error al eliminar");
            }
        });
    }
}
</script>

</body>
</html>
