<?php
include 'connector.php';

$sql = "SELECT id, nombre FROM cotizaciones ORDER BY fecha DESC";
$result = $conn->query($sql);

$cotizaciones = [];
while ($row = $result->fetch_assoc()) {
    $cotizaciones[] = $row;
}

echo json_encode($cotizaciones);
$conn->close();
?>
