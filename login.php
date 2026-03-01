    <?php
    ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);


session_start();
session_regenerate_id(true);


$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("conexion.php");
    $usuario = $_POST["usuario"];
    $contraseña = $_POST["contraseña"];

    $sql = "SELECT * FROM usuarios WHERE usuario=? AND contraseña=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $usuario, $contraseña);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        $row = $resultado->fetch_assoc();
        $_SESSION["usuario"] = $row["usuario"];
        $_SESSION["rol"] = $row["rol"];
        header("Location: principal.php");
    } else {
        $mensaje = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/cole1.jpg" type="image/jpg">
    <title>login </title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top, rgba(0,0,60,0.9), rgba(80,0,0,0.9)), 
                        url('img/colegio1.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-box {
            background: rgba(255,255,255,0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.6);
            width: 360px;
            text-align: center;
            border-top: 6px solid #002244; /* Azul oscuro */
        }
        .login-box h2 {
            margin-bottom: 20px;
            color: #002244;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }
        .login-box input {
            width: 100%;
            padding: 14px;
            margin: 12px 0;
            border: none;
            border-radius: 8px;
            background: #f5f5f5;
            font-size: 16px;
            box-shadow: inset 0px 2px 4px rgba(0,0,0,0.2);
        }
        .login-box input:focus {
            outline: none;
            background: #fff;
            border: 1px solid #cc0000; /* Rojo institucional */
            box-shadow: 0px 0px 6px #cc0000;
        }
        .login-box button {
            background: linear-gradient(135deg, #002244, #cc0000);
            color: white;
            padding: 14px;
            width: 100%;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 12px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.4);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .login-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0px 6px 12px rgba(0,0,0,0.6);
        }
        .error {
            color: #cc0000;
            margin-top: 15px;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        .back-btn {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #002244;
            font-weight: bold;
        }
        .back-btn:hover {
            text-decoration: underline;
            color: #cc0000;
        }
        .logo {
            width: 90px;
            margin-bottom: 15px;
            filter: drop-shadow(0px 3px 5px rgba(0,0,0,0.4));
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

<div class="login-box">
    <img src="img/cole1.jpg" alt="Logo Colegio" class="logo"> 
    <h2>🔑 Ingreso al Sistema</h2>
    <form method="post">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="contraseña" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
    </form>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <a href="index.php" class="back-btn">⬅️ Volver al Inicio</a>
</div>

</body>
</html>