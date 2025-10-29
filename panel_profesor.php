<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "profesor") {
    header("Location: login.php");
    exit();
}

// Obtener ID del profesor logueado
$usuario = $_SESSION["usuario"];
$sql = "SELECT p.id AS id_profesor FROM profesores p 
        JOIN usuarios u ON u.id = p.id_usuario 
        WHERE u.usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$profesor = $resultado->fetch_assoc();
$id_profesor = $profesor['id_profesor'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel del Profesor</title>
    <style>
        body { 
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #001533, #660000); /* Azul oscuro → Rojo oscuro */
            color: #333;
        }
        header {
            background: #002244;
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.3);
        }
        header h2 {
            margin: 0;
        }
        nav {
            text-align: center;
            margin: 20px 0;
        }
        nav a.button {
            display: inline-block;
            margin: 10px;
            padding: 10px 18px;
            background: #cc0000; /* Rojo institucional */
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s, transform 0.2s;
        }
        nav a.button:hover {
            background: #990000;
            transform: translateY(-2px);
        }
        .asignacion {
            background: white;
            margin: 20px auto;
            padding: 20px;
            width: 70%;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
            text-align: center;
        }
        .asignacion strong {
            color: #002244;
        }
        .asignacion a.button {
    background: #e0e0e0; /* Gris claro */
    color: #002244;      /* Azul oscuro para texto */
    border: 1px solid #ccc;
}

.asignacion a.button:hover {
    background: #cc0000; /* Rojo institucional al pasar */
    color: white;
    border-color: #990000;
}
        .logout {
            display: block;
            margin: 30px auto;
            width: fit-content;
            padding: 10px 20px;
            background: #444;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
        .logout:hover {
            background: #222;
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

<header>
    <h2>Bienvenido, Profesor <?php echo $usuario; ?></h2>
</header>

<nav>
    <a class="button" href="tareas_profesor.php">📚 Asignar Tareas</a>
    <a class="button" href="asistencias_profesor.php">📅 Registrar Asistencia</a>
  
</nav>

<h3 style="text-align:center; color:white;">Materias y Cursos Asignados</h3>

<?php
$sql_asig = "SELECT a.id AS id_asignacion, m.nombre AS materia, 
             c.nombre AS curso, c.paralelo, a.gestion
             FROM asignaciones a
             JOIN materias m ON a.id_materia = m.id
             JOIN cursos c ON a.id_curso = c.id
             WHERE a.id_profesor = ?";
$stmt = $conn->prepare($sql_asig);
$stmt->bind_param("i", $id_profesor);
$stmt->execute();
$asignaciones = $stmt->get_result();

while ($fila = $asignaciones->fetch_assoc()):
?>
<div class="asignacion">
    <strong><?php echo $fila["materia"]; ?></strong> - 
    <?php echo $fila["curso"] . " " . $fila["paralelo"]; ?> (<?php echo $fila["gestion"]; ?>)
    <br><br>
    <a class="button" href="ver_estudiantes.php?id_asignacion=<?php echo $fila['id_asignacion']; ?>">👥 Ver Estudiantes</a>
    <a class="button" href="registrar_notas.php?id_asignacion=<?php echo $fila['id_asignacion']; ?>">✏️ Registrar Notas</a>
    <a class="button" href="ver_notas.php?id_asignacion=<?php echo $fila['id_asignacion']; ?>">📊 Ver Notas</a>
    
    <!-- ✅ Nuevo botón -->
    <a class="button" href="control_tareas.php?id_asignacion=<?php echo $fila['id_asignacion']; ?>">📝 Control de Tareas</a>
<a class="button" href="ver_control_tareas.php?id_asignacion=<?= $fila['id_asignacion']; ?>">📑 Ver calificaciones de las tareas</a>

</div>

<?php endwhile; ?>

<a href="logout.php" class="logout">🚪 Cerrar sesión</a>

</body>
</html>
