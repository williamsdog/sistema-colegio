<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION["rol"] == "profesor") {
    header("Location: panel_profesor.php");
} elseif ($_SESSION["rol"] == "administrador") {
    header("Location: panel_admin_unico.php");
}

$usuario = $_SESSION["usuario"];

// Obtener ID del estudiante
$sql = "SELECT e.id AS id_estudiante, u.nombre_completo 
        FROM estudiantes e 
        JOIN usuarios u ON e.id_usuario = u.id 
        WHERE u.usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();
$estudiante = $result->fetch_assoc();
$id_estudiante = $estudiante["id_estudiante"];
$nombre = $estudiante["nombre_completo"];

// Obtener inscripción del estudiante
$sql = "SELECT i.id AS id_inscripcion, c.nombre AS curso, c.paralelo, i.gestion
        FROM inscripciones i
        JOIN cursos c ON i.id_curso = c.id
        WHERE i.id_estudiante = ?
        ORDER BY i.gestion DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$insc = $stmt->get_result()->fetch_assoc();
$id_inscripcion = $insc["id_inscripcion"];
$curso = $insc["curso"] . " " . $insc["paralelo"];
$gestion = $insc["gestion"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel del Estudiante</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <div style="margin: 20px;">
       
    <a class="button" href="tarea_estudiante.php">📚 Ver Tareas</a>
    <br><br>
    <a class="button" href="mis_tareas_calificadas.php">📑 Mis Tareas y Calificaciones</a>

</div>

    <style>
        body { 
            font-family: Arial; 
            text-align: center; 
            background: linear-gradient(135deg, #e8f0ff, #ffffff); 
            margin: 0;
            padding: 0;
        }
        table { 
            margin: auto; 
            border-collapse: collapse; 
            width: 80%; 
            background: white; 
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        }
        th, td { 
            padding: 10px; 
            border: 1px solid #ccc; 
        }
        th { 
            background: #004080; 
            color: white; 
        }
        .foto-estudiante {
            position: absolute;
            top: 20px;
            right: 40px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
        .subir-foto {
            position: absolute;
            top: 130px;
            right: 45px;
            font-size: 13px;
            background: #004080;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 5px 10px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .subir-foto:hover {
            background: #cc0000;
        }

        /* Responsive */
        @media (max-width: 768px) {
            table { width: 100%; font-size: 12px; }
            th, td { padding: 6px; }
            .foto-estudiante { width: 70px; height: 70px; top: 10px; right: 10px; }
            .subir-foto { top: 90px; right: 15px; font-size: 12px; padding: 4px 8px; }
        }
    </style>
</head>
<body>

<img src="img/default.png" id="fotoEstudiante" alt="Foto del Estudiante" class="foto-estudiante">
<input type="file" id="inputFoto" accept="image/*" style="display:none;">
<button class="subir-foto" onclick="document.getElementById('inputFoto').click()">📷 Cambiar Foto</button>

<script>
    const img = document.getElementById('fotoEstudiante');
    const fileInput = document.getElementById('inputFoto');
    const usuario = "<?php echo $_SESSION['usuario']; ?>";
    const key = "foto_" + usuario;

    const guardada = localStorage.getItem(key);
    if (guardada) img.src = guardada;

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(event) {
            const base64 = event.target.result;
            img.src = base64;
            localStorage.setItem(key, base64);
        };
        reader.readAsDataURL(file);
    });
</script>

<h2>Bienvenido, <?php echo $nombre; ?></h2>

<?php if (strpos($curso, "6") !== false): ?>
    <a class="button" href="mi_promo.php">🎓 Mi Foto de Promoción</a>
<?php endif; ?>

<p><strong>Curso inscrito:</strong> <?php echo $curso . " - Gestión " . $gestion; ?></p>

<?php 
$cursoDetectado = strtolower($curso);

if (
    strpos($cursoDetectado, "6") !== false ||
    strpos($cursoDetectado, "sexto") !== false
): ?>
    <a class="button" href="mi_promo.php">🎓 Subir Mi Foto Promo</a>
<?php endif; ?>

<?php 
$cursoDetectado = strtolower($curso);

if (
    strpos($cursoDetectado, "6") !== false ||
    strpos($cursoDetectado, "sexto") !== false
): ?>
<a class="button" href="galeria_promo.php">🎓 Ver Galería Promoción</a>
<?php endif; ?>


<h3>Notas</h3>

<?php
// Consulta de notas
$sql = "SELECT m.nombre AS materia, n.trimestre, n.promedio, 
               c.nombre AS curso, c.paralelo, i.gestion
        FROM notas n
        JOIN asignaciones a ON n.id_asignacion = a.id
        JOIN materias m ON a.id_materia = m.id
        JOIN inscripciones i ON i.id = n.id_inscripcion
        JOIN cursos c ON i.id_curso = c.id
        WHERE i.id_estudiante = ?
        ORDER BY i.gestion DESC, m.nombre, n.trimestre ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_estudiante);
$stmt->execute();
$resultado = $stmt->get_result();

$materias = [];
while ($fila = $resultado->fetch_assoc()) {
    $materia = $fila['materia'];
    if (!isset($materias[$materia])) {
        $materias[$materia] = [
            "1" => "-",
            "2" => "-",
            "3" => "-",
            "curso" => $fila["curso"]." ".$fila["paralelo"],
            "gestion" => $fila["gestion"]
        ];
    }
    if ($fila['trimestre']) {
        $materias[$materia][$fila['trimestre']] = $fila['promedio'];
    }
}

/* 🔥 Detectar si hay reprobación */
$reprobado = false;

foreach ($materias as $m => $datos) {

    foreach (["1", "2", "3"] as $t) {
        if ($datos[$t] !== "-" && $datos[$t] < 51) {
            $reprobado = true;
        }
    }

    $sum = 0; 
    $count = 0;
    foreach (["1","2","3"] as $t) {
        if ($datos[$t] !== "-") { $sum += $datos[$t]; $count++; }
    }

    if ($count > 0) {
        $final = round($sum / $count, 2);
        if ($final < 51) {
            $reprobado = true;
        }
    }
}
?>

<?php if ($reprobado): ?>

<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0" style="margin:auto; text-align:center;">
    <tr>
        <th>Curso</th>
        <th>Materia</th>
        <th>Trimestre 1</th>
        <th>Trimestre 2</th>
        <th>Trimestre 3</th>
        <th>Promedio Final</th>
        <th>Gestión</th>
    </tr>
    <?php foreach ($materias as $materia => $datos): 
        $promedioFinal = "-";
        $sum = 0; $count = 0;
        foreach (["1","2","3"] as $t) {
            if ($datos[$t] !== "-") { $sum += $datos[$t]; $count++; }
        }
        if ($count > 0) { $promedioFinal = round($sum / $count, 2); }
    ?>
    <tr>
        <td><?= $datos["curso"]; ?></td>
        <td><?= $materia; ?></td>
        <td style="color: <?= ($datos['1'] !== '-' && $datos['1'] < 51) ? 'red' : 'black'; ?>;"><?= $datos["1"]; ?></td>
        <td style="color: <?= ($datos['2'] !== '-' && $datos['2'] < 51) ? 'red' : 'black'; ?>;"><?= $datos["2"]; ?></td>
        <td style="color: <?= ($datos['3'] !== '-' && $datos['3'] < 51) ? 'red' : 'black'; ?>;"><?= $datos["3"]; ?></td>
        <td style="font-weight:bold; color: <?= ($promedioFinal !== '-' && $promedioFinal < 51) ? 'red' : '#004080'; ?>;"><?= $promedioFinal; ?></td>
        <td><?= $datos["gestion"]; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="logout.php">Cerrar sesión</a>

</body>
</html>
