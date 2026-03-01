
<?php
include("conexion.php");

$id = intval($_POST["id_estudiante"]);
$ip = $_SERVER["REMOTE_ADDR"];

// Ver si ya dio like
$check = $conn->prepare("SELECT id FROM promo_likes WHERE id_estudiante=? AND ip=?");
$check->bind_param("is", $id, $ip);
$check->execute();
$check->store_result();

if ($check->num_rows == 0) {
    $insert = $conn->prepare("INSERT INTO promo_likes (id_estudiante, ip) VALUES (?,?)");
    $insert->bind_param("is", $id, $ip);
    $insert->execute();
}

$count = $conn->query("SELECT COUNT(*) total FROM promo_likes WHERE id_estudiante=$id");
$row = $count->fetch_assoc();

echo $row["total"];
?>
