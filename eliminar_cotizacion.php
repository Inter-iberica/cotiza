<?php
include 'connector.php'; // Asegúrate de que conecta bien a la base de datos

// Verifica que se recibió un ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Convertir a número entero para seguridad

    // Eliminar la cotización de la base de datos
    $sql = "DELETE FROM cotizaciones WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Cotización eliminada con éxito"]);
    } else {
        echo json_encode(["message" => "Error al eliminar la cotización"]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["message" => "ID no válido"]);
}
?>
