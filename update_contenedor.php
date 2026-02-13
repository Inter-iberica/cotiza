<?php
include 'connector.php';

if (isset($_POST['id']) && isset($_POST['CANTIDAD']) && isset($_POST['PRECIO'])) {
    $id = $_POST['id'];
    $CANTIDAD = $_POST['CANTIDAD'];
    $PRECIO = $_POST['PRECIO'];
    var_dump($_POST);


    $sql = "UPDATE contenedores SET CANTIDAD = $CANTIDAD, PRECIO = $PRECIO WHERE ID = $id";
    if ($conn->query($sql) === TRUE) {
        echo "Registro actualizado con éxito";
    } else {
        echo "Error al actualizar el registro: " . $conn->error;
    }
}

$conn->close();
?>
