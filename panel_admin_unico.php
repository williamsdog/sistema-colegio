
<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit();
}

$mensaje = "";

// Contadores para mostrar en el panel
$total_cursos = $conn->query("SELECT COUNT(*) AS total FROM cursos")->fetch_assoc()["total"];
$total_estudiantes = $conn->query("SELECT COUNT(*) AS total FROM estudiantes")->fetch_assoc()["total"];
$total_profesores = $conn->query("SELECT COUNT(*) AS total FROM profesores")->fetch_assoc()["total"];
$total_materias = $conn->query("SELECT COUNT(*) AS total FROM materias")->fetch_assoc()["total"];



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Asignar materia a profesor
if (isset($_POST["asignar_materia"])) {
    $id_materia = $_POST["id_materia"];
    $id_profesor = $_POST["id_profesor"];
    $id_curso = $_POST["id_curso"];
    $gestion = $_POST["gestion"];

    $sql = "INSERT INTO asignaciones (id_materia, id_profesor, id_curso, gestion)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $id_materia, $id_profesor, $id_curso, $gestion);
    if ($stmt->execute()) {
        $mensaje = "Asignación realizada correctamente.";
    } else {
        $mensaje = "Error al asignar: " . $stmt->error;
    }
}
// Crear usuario
    if (isset($_POST["crear_usuario"])) {
        $usuario = $_POST["usuario"];
        $contraseña = $_POST["contraseña"];
        $rol = $_POST["rol"];
        $nombre = $_POST["nombre_completo"];

        $sql = "INSERT INTO usuarios (usuario, contraseña, rol, nombre_completo) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $usuario, $contraseña, $rol, $nombre);
        $stmt->execute();
        $mensaje = "Usuario creado.";
    }

    // Crear profesor
    if (isset($_POST["crear_profesor"])) {
        $id_usuario = $_POST["id_usuario"];
        $especialidad = $_POST["especialidad"];
        $telefono = $_POST["telefono"];

        $sql = "INSERT INTO profesores (id_usuario, especialidad, telefono) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $id_usuario, $especialidad, $telefono);
        $stmt->execute();
        $mensaje = "Profesor creado.";
    }

    // Crear materia
    if (isset($_POST["crear_materia"])) {
        $nombre = $_POST["nombre"];
        $descripcion = $_POST["descripcion"];

        $sql = "INSERT INTO materias (nombre, descripcion) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $nombre, $descripcion);
        $stmt->execute();
        $mensaje = "Materia creada.";
    }

    // Crear curso
    if (isset($_POST["crear_curso"])) {
        $nombre = $_POST["nombre"];
        $nivel = $_POST["nivel"];
        $paralelo = $_POST["paralelo"];

        $sql = "INSERT INTO cursos (nombre, nivel, paralelo) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nombre, $nivel, $paralelo);
        $stmt->execute();
        $mensaje = "Curso creado.";
    }

    // Crear estudiante
    if (isset($_POST["crear_estudiante"])) {
        $usuario = $_POST["usuario"];
        $contraseña = $_POST["contraseña"];
        $nombre = $_POST["nombre_completo"];
        $ci = $_POST["ci"];
        $fecha_nac = $_POST["fecha_nacimiento"];
        $direccion = $_POST["direccion"];
        $telefono = $_POST["telefono"];

        $sql1 = "INSERT INTO usuarios (usuario, contraseña, rol, nombre_completo) VALUES (?, ?, 'estudiante', ?)";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->bind_param("sss", $usuario, $contraseña, $nombre);
        $stmt1->execute();
        $id_usuario = $stmt1->insert_id;

        $sql2 = "INSERT INTO estudiantes (id_usuario, ci, fecha_nacimiento, direccion, telefono) VALUES (?, ?, ?, ?, ?)";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("issss", $id_usuario, $ci, $fecha_nac, $direccion, $telefono);
        $stmt2->execute();
        $mensaje = "Estudiante registrado.";
    }
    // Asignar estudiante a curso
if (isset($_POST["asignar_estudiante"])) {
    $id_estudiante = $_POST["id_estudiante"];
    $id_curso = $_POST["id_curso"];
    $gestion = $_POST["gestion"];
    $fecha = date("Y-m-d");

    $sql = "INSERT INTO inscripciones (id_estudiante, id_curso, gestion, fecha_inscripcion)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $id_estudiante, $id_curso, $gestion, $fecha);
    if ($stmt->execute()) {
        $mensaje = "Estudiante asignado correctamente al curso.";
    } else {
        $mensaje = "Error: " . $stmt->error;
    }
}
 header("Location: panel_admin_unico.php?msg=ok");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Administrador</title>
    

    <style>
         
        body { font-family: Arial; background: #f3f3f3; text-align: center; background-image: url(img/asdasd.jpg);}

        .menu { margin: 20px; }
        .menu button {
            padding: 10px 20px;
            margin: 5px;
            background-color: #004080;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .formulario {
            display: none;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            width: 400px;
            border-radius: 10px;
            box-shadow: 0 0 10px #999;
            text-align: left;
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

        input, select, textarea {
            width: 100%; padding: 8px; margin: 5px 0;
        }
    </style>
</head>
<body>

<h2>Bienvenido, Administrador <?php echo $_SESSION["usuario"]; ?></h2>
<div style="margin: 20px;">
    <a class="button" href="asistencias_admin.php">📅 Ver Asistencias</a>
    
</div>

<div style="display: flex; justify-content: center; gap: 30px; margin: 30px 0;">
    <a href="lista_cursos.php" style="text-decoration: none;">
        <div style="background: #004080; color: white; padding: 20px; border-radius: 12px; width: 150px; text-align: center;">
            <h3><?php echo $total_cursos; ?></h3>
            <p>Cursos</p>
        </div>
    </a>
    <a href="lista_estudiantes.php" style="text-decoration: none;">
        <div style="background: #006699; color: white; padding: 20px; border-radius: 12px; width: 150px; text-align: center;">
            <h3><?php echo $total_estudiantes; ?></h3>
            <p>Estudiantes</p>
        </div>
    </a>
    <a href="lista_profesores.php" style="text-decoration: none;">
        <div style="background: #0080A0; color: white; padding: 20px; border-radius: 12px; width: 150px; text-align: center;">
            <h3><?php echo $total_profesores; ?></h3>
            <p>Profesores</p>
        </div>
    </a>
    <a href="lista_materias.php" style="text-decoration: none;">
        <div style="background: #3399CC; color: white; padding: 20px; border-radius: 12px; width: 150px; text-align: center;">
            <h3><?php echo $total_materias; ?></h3>
            <p>Materias</p>
        </div>
    </a>
    
</div>


<p style="color: green;"><?php echo $mensaje; ?></p>

<div class="menu">
    <button onclick="mostrar('usuario')">Registrar Usuario</button>
    <button onclick="mostrar('profesor')">Registrar Profesor</button>
    <button onclick="mostrar('materia')">Registrar Materia</button>
    <button onclick="mostrar('curso')">Registrar Curso</button>
    <button onclick="mostrar('estudiante')">Registrar Estudiante</button>
    <button onclick="mostrar('asignacion')">Asignar Materia a Profesor</button>
    <button onclick="mostrar('inscripcion')">Asignar Estudiante a Curso</button>


</div>


</div>
 
<!-- Formularios -->
<div id="usuario" class="formulario">
    <h3>Registrar Usuario</h3>
    <form method="POST">
        Usuario: <input type="text" name="usuario" required>
        Contraseña: <input type="text" name="contraseña" required>
        Rol:
        <select name="rol">
            <option value="administrador">Administrador</option>
            <option value="profesor">Profesor</option>
            <option value="estudiante">Estudiante</option>
        </select>
        Nombre completo: <input type="text" name="nombre_completo">
        <input type="submit" name="crear_usuario" value="Registrar Usuario">
    </form>
</div>

<div id="profesor" class="formulario">
    <h3>Registrar Profesor</h3>
    <form method="POST">
        ID de Usuario: <input type="number" name="id_usuario" required>
        Especialidad: <input type="text" name="especialidad">
        Teléfono: <input type="text" name="telefono">
        <input type="submit" name="crear_profesor" value="Registrar Profesor">
    </form>
</div>

<div id="materia" class="formulario">
    <h3>Registrar Materia</h3>
    <form method="POST">
        Nombre: <input type="text" name="nombre">
        Descripción: <textarea name="descripcion"></textarea>
        <input type="submit" name="crear_materia" value="Registrar Materia">
    </form>
</div>

<div id="curso" class="formulario">
    <h3>Registrar Curso</h3>
    <form method="POST">
        Nombre: <input type="text" name="nombre">
        Nivel: <input type="text" name="nivel">
        Paralelo: <input type="text" name="paralelo">
        <input type="submit" name="crear_curso" value="Registrar Curso">
    </form>
</div>

<div id="estudiante" class="formulario">
    <h3>Registrar Estudiante</h3>
    <form method="POST">
        Usuario: <input type="text" name="usuario" required>
        Contraseña: <input type="text" name="contraseña" required>
        Nombre completo: <input type="text" name="nombre_completo" required>
        CI: <input type="text" name="ci">
        Fecha de Nacimiento: <input type="date" name="fecha_nacimiento">
        Dirección: <input type="text" name="direccion">
        Teléfono: <input type="text" name="telefono">
        <input type="submit" name="crear_estudiante" value="Registrar Estudiante">
    </form>
</div>

<div id="asignacion" class="formulario">
    <h3>Asignar Materia a Profesor</h3>
    <form method="POST">
        Profesor:
        <select name="id_profesor">
            <?php
            $res = $conn->query("SELECT p.id, u.nombre_completo FROM profesores p JOIN usuarios u ON p.id_usuario = u.id");
            while ($row = $res->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['nombre_completo']}</option>";
            }
            ?>
        </select>

        Materia:
        <select name="id_materia">
            <?php
            $res = $conn->query("SELECT * FROM materias");
            while ($row = $res->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['nombre']}</option>";
            }
            ?>
        </select>

        Curso:
        <select name="id_curso">
            <?php
            $res = $conn->query("SELECT * FROM cursos");
            while ($row = $res->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['nombre']} {$row['paralelo']}</option>";
            }
            ?>
        </select>

        Gestión: <input type="text" name="gestion" value="2025" required>
        <input type="submit" name="asignar_materia" value="Asignar">
    </form>
</div>

<div id="inscripcion" class="formulario">
    <h3>Asignar Estudiante a Curso</h3>
    <form method="POST">
        Estudiante:
        <select name="id_estudiante">
            <?php
            $res = $conn->query("SELECT e.id, u.nombre_completo FROM estudiantes e JOIN usuarios u ON e.id_usuario = u.id");
            while ($row = $res->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['nombre_completo']}</option>";
            }
            ?>
        </select>

        Curso:
        <select name="id_curso">
            <?php
            $res = $conn->query("SELECT * FROM cursos");
            while ($row = $res->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['nombre']} {$row['paralelo']}</option>";
            }
            ?>
        </select>

        Gestión: <input type="text" name="gestion" value="2025">
        <input type="submit" name="asignar_estudiante" value="Asignar a Curso">
    </form>
</div>


<a href="logout.php">Cerrar sesión</a>

<script>
function mostrar(id) {
    let formularios = document.querySelectorAll(".formulario");
    formularios.forEach(f => f.style.display = "none");
    document.getElementById(id).style.display = "block";
}
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php foreach ($graficos_por_curso as $index => $curso): ?>
const ctx<?php echo $index; ?> = document.getElementById('miniGrafico<?php echo $index; ?>').getContext('2d');
new Chart(ctx<?php echo $index; ?>, {
    type: 'bar',
    data: {
        labels: ['Promedio'],
        datasets: [{
            label: '<?php echo $curso["nombre"]; ?>',
            data: [<?php echo $curso["promedio"]; ?>],
            backgroundColor: '#0074D9',
            borderRadius: 5
        }]
    },
    options: {
        plugins: {
            legend: { display: false },
            tooltip: { enabled: true }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: { stepSize: 20 }
            }
        }
    }
});
<?php endforeach; ?>
</script>

<?php
// ==================== 📊 RANKING DE ESTUDIANTES ====================

// Consulta para obtener los promedios de los estudiantes
$sqlRanking = "SELECT u.nombre_completo, c.nombre AS curso, c.paralelo, 
                      ROUND(AVG(n.promedio),2) AS promedio_general
               FROM notas n
               JOIN inscripciones i ON i.id = n.id_inscripcion
               JOIN estudiantes e ON e.id = i.id_estudiante
               JOIN usuarios u ON u.id = e.id_usuario
               JOIN cursos c ON i.id_curso = c.id
               GROUP BY u.nombre_completo, c.nombre, c.paralelo
               ORDER BY promedio_general DESC
               LIMIT 10";
$ranking = $conn->query($sqlRanking);
?>

<div class="ranking-section">
    <h2>🏆 Ranking de los Mejores Estudiantes</h2>
    <table class="ranking-tabla">
        <tr>
            <th>Posición</th>
            <th>Nombre del Estudiante</th>
            <th>Curso</th>
            <th>Promedio General</th>
        </tr>
        <?php 
        $pos = 1;
        while ($row = $ranking->fetch_assoc()):
        ?>
        <tr>
            <td><strong>#<?= $pos++; ?></strong></td>
            <td><?= htmlspecialchars($row['nombre_completo']); ?></td>
            <td><?= $row['curso'] . " " . $row['paralelo']; ?></td>
            <td><strong style="color:#004080;"><?= $row['promedio_general']; ?></strong></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<style>
/* ==================== ESTILO DEL RANKING ==================== */
.ranking-section {
    width: 80%;
    margin: 40px auto;
    background: #ffffff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    text-align: center;
}
.ranking-section h2 {
    color: #002244;
    margin-bottom: 20px;
}
.ranking-tabla {
    width: 100%;
    border-collapse: collapse;
}
.ranking-tabla th {
    background: #004080;
    color: white;
    padding: 10px;
    font-size: 16px;
}
.ranking-tabla td {
    padding: 10px;
    border-bottom: 1px solid #ccc;
}
.ranking-tabla tr:nth-child(even) {
    background: #f4f4f9;
}
.ranking-tabla tr:hover {
    background: #ffe6e6;
}
</style>
<a href="cerrar_gestion.php"
   onclick="return confirm('¿Seguro que deseas cerrar la gestión?');"
   style="
    display:inline-block;
    padding:12px 20px;
    background:#b30000;
    color:white;
    border-radius:8px;
    text-decoration:none;
   ">
🔒 Cerrar Gestión
</a>
</body>

</html>
