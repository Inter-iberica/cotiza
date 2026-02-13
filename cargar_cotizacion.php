<?php
include 'connector.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT data FROM cotizaciones WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo $row['data']; // Devuelve el JSON almacenado
} else {
    echo json_encode([]);
}
$conn->close();
?>
