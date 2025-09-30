<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

// Obtener ID del usuario actual
$usuario = $_SESSION["usuario"];
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$id_emisor = $stmt->get_result()->fetch_assoc()["id"];

$usuarios = $conn->query("SELECT id, nombre_completo FROM usuarios WHERE usuario != '$usuario'");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $receptor = $_POST["receptor"];
    $asunto = $_POST["asunto"];
    $mensaje = $_POST["mensaje"];

    $stmt = $conn->prepare("INSERT INTO mensajes (emisor_id, receptor_id, asunto, mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $id_emisor, $receptor, $asunto, $mensaje);
    $stmt->execute();

    echo "<p>Mensaje enviado correctamente.</p>";
}
?>

<h2>Enviar Mensaje</h2>
<form method="POST">
    Para:
    <select name="receptor">
        <?php while ($row = $usuarios->fetch_assoc()): ?>
        <option value="<?= $row["id"]; ?>"><?= $row["nombre_completo"]; ?></option>
        <?php endwhile; ?>
    </select><br>
    Asunto: <input type="text" name="asunto" required><br>
    Mensaje:<br>
    <textarea name="mensaje" rows="4" cols="50" required></textarea><br>
    <input type="submit" value="Enviar">
</form>
<a href="panel_<?php echo $_SESSION["rol"]; ?>.php">Volver</a>
