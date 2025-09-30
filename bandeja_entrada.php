<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION["usuario"];
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$id_usuario = $stmt->get_result()->fetch_assoc()["id"];

$mensajes = $conn->query("
    SELECT m.id, u.nombre_completo AS emisor, m.asunto, m.mensaje, m.fecha_envio, m.leido
    FROM mensajes m
    JOIN usuarios u ON u.id = m.emisor_id
    WHERE m.receptor_id = $id_usuario
    ORDER BY m.fecha_envio DESC
");

// Marcar como leídos
$conn->query("UPDATE mensajes SET leido = 1 WHERE receptor_id = $id_usuario");
?>

<h2>Bandeja de Entrada</h2>
<table border="1" cellpadding="6">
    <tr><th>De</th><th>Asunto</th><th>Mensaje</th><th>Fecha</th><th>Leído</th></tr>
    <?php while ($m = $mensajes->fetch_assoc()): ?>
    <tr>
        <td><?= $m["emisor"]; ?></td>
        <td><?= $m["asunto"]; ?></td>
        <td><?= $m["mensaje"]; ?></td>
        <td><?= $m["fecha_envio"]; ?></td>
        <td><?= $m["leido"] ? "Sí" : "No"; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<a href="panel_<?php echo $_SESSION["rol"]; ?>.php">Volver</a>
