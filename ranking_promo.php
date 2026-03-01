<?php
include("conexion.php");

$sql = "
SELECT u.nombre_completo, COUNT(l.id) total
FROM promo_likes l
JOIN estudiantes e ON l.id_estudiante = e.id
JOIN usuarios u ON e.id_usuario = u.id
GROUP BY l.id_estudiante
ORDER BY total DESC
LIMIT 10
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>🏆 Ranking Promo</title>
<style>
body {
    font-family: Arial;
    background: #f4f6fc;
    text-align: center;
}
.card {
    background: white;
    width: 300px;
    margin: 10px auto;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,.3);
}
</style>
</head>
<body>

<h2>🏆 Frases más votadas</h2>

<?php while($row = $result->fetch_assoc()): ?>
<div class="card">
    <b><?= htmlspecialchars($row["nombre_completo"]) ?></b><br>
    ❤️ <?= $row["total"] ?> likes
</div>
<?php endwhile; ?>

<a href="galeria_promo.php">⬅️ Volver</a>

</body>
</html>
