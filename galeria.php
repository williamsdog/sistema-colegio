<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Galería de Fotos - Colegio Jose Santos Vargas II</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            color: #333;
        }
        header {
            background: #003366;
            color: white;
            padding: 20px;
            text-align: center;
        }
        nav {
            background: #002244;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        section {
            padding: 30px;
            text-align: center;
        }
        h2 {
            color: #003366;
        }
        .galeria {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            padding: 20px;
        }
        .galeria img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.3);
            cursor: pointer;
            transition: transform 0.3s;
        }
        .galeria img:hover {
            transform: scale(1.05);
        }
        footer {
            background: #003366;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
        }
        /* 📸 Lightbox */
        .lightbox {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            justify-content: center;
            align-items: center;
        }
        .lightbox img {
            max-width: 90%;
            max-height: 80%;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(255,255,255,0.5);
        }
        .lightbox span {
            position: absolute;
            top: 20px;
            right: 40px;
            font-size: 40px;
            font-weight: bold;
            color: white;
            cursor: pointer;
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
    <h1>📸 Galería de Fotos</h1>
    <p>Colegio Jose Santos Vargas II - Momentos Especiales</p>
</header>

<nav>
    <a href="index.php">🏠 Inicio</a>
    <a href="#festivos">Días Festivos</a>
    <a href="#desfiles">Desfiles</a>
    <a href="#civicas">Horas Cívicas</a>
    <a href="#colegio">El Colegio</a>
</nav>

<section id="festivos">
    <h2>📅 Días Festivos</h2>
    <div class="galeria">
        <?php
        $imagenes = glob("galeria/dias_festivos/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
        foreach ($imagenes as $img) {
            echo "<img src='$img' alt='Festivo'>";
        }
        ?>
    </div>
</section>

<section id="desfiles">
    <h2>🎉 Desfiles</h2>
    <div class="galeria">
        <?php
        $imagenes = glob("galeria/desfiles/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
        foreach ($imagenes as $img) {
            echo "<img src='$img' alt='Desfile'>";
        }
        ?>
    </div>
</section>

<section id="civicas">
    <h2>🇧🇴 Horas Cívicas</h2>
    <div class="galeria">
        <?php
        $imagenes = glob("galeria/horas_civicas/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
        foreach ($imagenes as $img) {
            echo "<img src='$img' alt='Hora Cívica'>";
        }
        ?>
    </div>
</section>

<section id="colegio">
    <h2>🏫 El Colegio y sus Aulas</h2>
    <div class="galeria">
        <?php
        $imagenes = glob("galeria/colegio/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
        foreach ($imagenes as $img) {
            echo "<img src='$img' alt='Colegio'>";
        }
        ?>
    </div>
</section>

<footer>
    <p>&copy; 2025 Colegio San José - Todos los derechos reservados</p>
</footer>

<!-- Lightbox -->
<div class="lightbox" id="lightbox">
    <span onclick="cerrarLightbox()">&times;</span>
    <img id="lightbox-img" src="">
</div>

<script>
    const images = document.querySelectorAll(".galeria img");
    const lightbox = document.getElementById("lightbox");
    const lightboxImg = document.getElementById("lightbox-img");

    images.forEach(img => {
        img.addEventListener("click", () => {
            lightbox.style.display = "flex";
            lightboxImg.src = img.src;
        });
    });

    function cerrarLightbox() {
        lightbox.style.display = "none";
    }
</script>

</body>
</html>
