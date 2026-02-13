<?php
include 'connector.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $sql = "SELECT TIPO, CANTIDAD, PRECIO FROM contenedores WHERE ID = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $subtotal = $row['CANTIDAD'] * $row['PRECIO'];
        echo "<tr data-id='$id'>
                <td>{$row['TIPO']}</td>
                <td><input type='number' class='CANTIDAD form-control' value='{$row['CANTIDAD']}'></td>
                <td><input type='number' class='PRECIO form-control' value='{$row['PRECIO']}'></td>
               
                <td>
                    <button class='saveChanges2 btn btn-primary'>Guardar</button>
                    <button class='deleteEquipo btn btn-danger'><i class='fa fa-trash'></i></button>
                </td>
              </tr>";
    }
}

$conn->close();
?>
