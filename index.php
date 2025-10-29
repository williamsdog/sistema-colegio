<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Colegio Jose Santos Vargas II - Sistema Escolar</title>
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
        .carousel {
            position: relative;
            max-width: 100%;
            height: 350px;
            overflow: hidden;
            margin: 20px auto;
        }
        .carousel img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            display: none;
        }
        .carousel img.active {
            display: block;
        }
        section {
            padding: 30px;
            text-align: center;
        }
        .login-btn {
            background: #cc0000;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-top: 20px;
        }
        .login-btn:hover {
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

        footer {
            background: #003366;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<header>
    <h1>🏫 Colegio Jose Santos Vargas II</h1>
    <p>Formando estudiantes con excelencia académica</p>
</header>

<nav>
    <a href="#mision">Misión</a>
    <a href="#vision">Visión</a>
    <a href="galeria.php">Galería</a>
    <a href="#contacto">Contacto</a>
</nav>

<!-- Carrusel -->
<div class="carousel" id="galeria">
    <img src="img/cole1.jpg" class="active">
    <img src="img/cole2.jpg">
    <img src="img/cole3.jpg">
</div>

<section id="mision">
    <h2>✨ Nuestra Misión</h2>
    <p>Brindar una educación integral, promoviendo valores, conocimientos y habilidades en nuestros estudiantes.</p>
</section>

<section id="vision">
    <h2>🌟 Nuestra Visión</h2>
    <p>Ser una institución educativa reconocida por su calidad, innovación y compromiso con la sociedad.</p>
</section>

<section id="login">
    <h2>🔑 Acceso al Sistema Escolar</h2>
    <p>Administradores, profesores y estudiantes pueden ingresar al sistema desde aquí:</p>
    <a href="login.php" class="login-btn">Ingresar al Sistema</a>
</section>

<section id="contacto">
    <h2>📞 Contáctanos</h2>
    <p>Email: contacto@colegioJoseSantosVargasII.edu.bo</p>
    <p>Teléfono: (+591)  60680062</p>
    <p>Dirección: Macrodistrito Cotahuma, Distrito Max Paredes., La Paz - Bolivia</p>
</section>

<footer>
    <p>&copy; 2025 Colegio Jose Santos Vargas II - Todos los derechos reservados</p>
</footer>

<script>
    // Script para cambiar imágenes del carrusel
    let index = 0;
    const images = document.querySelectorAll(".carousel img");
    setInterval(() => {
        images[index].classList.remove("active");
        index = (index + 1) % images.length;
        images[index].classList.add("active");
    }, 3000);
</script>

</body>
</html>
