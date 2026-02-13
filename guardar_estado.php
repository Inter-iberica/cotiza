<?php
include 'connector.php';

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['nombre']) && isset($data['data'])) {
    $nombre = $conn->real_escape_string($data['nombre']);
    $dataJson = $conn->real_escape_string(json_encode($data['data']));

    $sql = "INSERT INTO cotizaciones (nombre, data) VALUES ('$nombre', '$dataJson')";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["message" => "Cotización guardada con éxito"]);
    } else {
        echo json_encode(["message" => "Error al guardar"]);
    }
}
$conn->close();
?>
