<?php
include 'connector.php';

if (isset($_POST['id']) && isset($_POST['numero_equipos']) && isset($_POST['precio'])) {
    $id = $_POST['id'];
    $numeroEquipos = $_POST['numero_equipos'];
    $precio = $_POST['precio'];

    $sql = "UPDATE equipos SET numero_equipos = $numeroEquipos, precio = $precio WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "Registro actualizado con éxito";
    } else {
        echo "Error al actualizar el registro: " . $conn->error;
    }
}

$conn->close();
?>
