<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

// Traer promociones SOLO de 6to
$sql = "
SELECT 
    e.id AS id_estudiante,
    u.nombre_completo,
    p.foto,
    p.frase,
    c.nombre AS curso,
    c.paralelo
FROM promo p
JOIN estudiantes e ON p.id_estudiante = e.id
JOIN usuarios u ON e.id_usuario = u.id
JOIN inscripciones i ON i.id_estudiante = e.id
JOIN cursos c ON i.id_curso = c.id
WHERE c.nombre LIKE '%6%' 
   OR c.nombre LIKE '%SEXT%' 
   OR c.nombre LIKE '%SEXTO%'
ORDER BY u.nombre_completo
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>🎓 Galería Promoción</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #e8f0ff, #ffffff);
    text-align: center;
}

/* Encabezado */
.header {
    background: #004080;
    color: white;
    padding: 20px;
    font-size: 24px;
    font-weight: bold;
}

/* Botones */
.botones {
    margin: 20px;
}

.button {
    display: inline-block;
    padding: 10px 20px;
    background: #004080;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    margin: 5px;
    transition: background 0.3s;
    cursor: pointer;
}

.button:hover {
    background: #cc0000;
}
.like-btn {
    background: #ff3366;
    border: none;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    cursor: pointer;
    margin-top: 8px;
}

.like-btn:hover {
    background: #cc0033;
}

/* Galería */
.galeria {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    width: 90%;
    margin: auto;
    padding-bottom: 40px;
}

/* Tarjeta */
.card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    padding: 15px;
    transition: transform 0.2s;
}

.card:hover {
    transform: scale(1.05);
}

.card img {
    width: 100%;
    height: 230px;
    object-fit: cover;
    border-radius: 10px;
}

.nombre {
    font-weight: bold;
    color: #004080;
    margin-top: 10px;
}

.frase {
    font-style: italic;
    margin-top: 8px;
    color: #333;
}

/* Pantalla presentación */
.presentacion {
    position: fixed;
    top: 0;
    left: 0;
    background: black;
    width: 100%;
    height: 100%;
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 999;
    flex-direction: column;
}

.presentacion img {
    max-width: 80%;
    max-height: 70%;
    border-radius: 20px;
    box-shadow: 0 0 20px rgba(255,255,255,0.4);
}

.presentacion .frase-slide {
    color: white;
    margin-top: 20px;
    font-size: 24px;
    text-align: center;
    max-width: 80%;
}

/* Responsive */
@media (max-width: 600px) {
    .card img {
        height: 200px;
    }

    .frase-slide {
        font-size: 18px;
    }

    .header {
        font-size: 20px;
    }
}
</style>
</head>

<body>

<div class="header">
    🎓 Galería Promoción 6to de Secundaria
</div>

<script>
function playMusic() {
    const music = document.getElementById("musica");
    music.play();
}
</script>
<div class="botones">
    <a href="javascript:history.back()"a href=".php" class="button">⬅️ Volver</a>    
    <button class="button" onclick="iniciarPresentacion()">🎬 Modo Presentación</button>
    <a href="ranking_promo.php" class="button">🏆 Ver Ranking</a>
</div>

<?php if ($result->num_rows > 0): ?>
<div class="galeria" id="galeria">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($row["foto"]) ?>" alt="Foto estudiante">
            <div class="nombre"><?= htmlspecialchars($row["nombre_completo"]) ?></div>
            <div class="frase">“<?= htmlspecialchars($row["frase"]) ?>”</div>
            <button class="like-btn" onclick="darLike(<?= $row['id_estudiante'] ?>)">
❤️ Me gusta
</button>

<div id="likes-<?= $row['id_estudiante'] ?>">
Cargando likes...
</div> 
        </div>
    <?php endwhile; ?>
</div>
<?php else: ?>
    <h3>📭 Aún no hay fotos de promoción registradas</h3>
<?php endif; ?>


<!-- Pantalla presentación -->
<audio id="musica" loop>
    <source src="uploads/musica/promo.mp3.mp3" type="audio/mpeg">
</audio>
<div class="presentacion" id="presentacion">
    <img id="imgSlide">
    <div class="frase-slide" id="fraseSlide"></div>
    <div style="color:white; margin-top:20px; font-size:14px;">
        (Haz clic en cualquier parte para salir)
    </div>
</div>

<script>
let cards = [];
let index = 0;
let intervalo = null;

function iniciarPresentacion() {
    cards = document.querySelectorAll(".card");

    if (cards.length === 0) {
        alert("No hay estudiantes para mostrar en la presentación.");
        return;
    }

    document.getElementById("presentacion").style.display = "flex";
    document.getElementById("musica").play();
    index = 0;
    mostrarSlide();

    intervalo = setInterval(() => {
        index++;
        if (index >= cards.length) index = 0;
        mostrarSlide();
    }, 4000);
}

function mostrarSlide() {
    const card = cards[index];
    const img = card.querySelector("img").src;
    const frase = card.querySelector(".frase").innerText;

    document.getElementById("imgSlide").src = img;
    document.getElementById("fraseSlide").innerText = frase;
}



// Cerrar presentación al hacer clic
document.getElementById("presentacion").addEventListener("click", () => {
    const audio = document.getElementById("musica");
        audio.pause();
        audio.currentTime = 0;
    document.getElementById("presentacion").style.display = "none";
    clearInterval(intervalo);
});
</script>
<script>
function darLike(id) {
    fetch("like_promo.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "id_estudiante=" + id
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("likes-" + id).innerHTML = "❤️ " + data + " likes";
    });
}
</script>
</body>
</html>
     