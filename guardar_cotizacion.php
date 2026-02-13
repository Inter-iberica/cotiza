<?php
include 'connector.php'; 

$datos = json_encode($_POST['estado']);
$nombre = $_POST['nombre']; 

$sql = "INSERT INTO cotizaciones (nombre, datos) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $nombre, $datos);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
