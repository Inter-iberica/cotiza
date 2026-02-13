<?php
include 'connector.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $sql = "SELECT Equipo, numero_equipos, precio, dias, tecnicos, Horas, Grua2 , code FROM equipos WHERE id = $id"; // Asegúrate de que 'gruax' esté en tu base de datos.  data-tecnicos='{$row['tecnicos']}' data-Grua2='{$row['Grua2']}'
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $subtotal = $row['numero_equipos'] * $row['precio'];
        echo "<tr data-id='$id'>
    <td>{$row['code']}</td>
    <td><input type='number' class='numeroEquipos form-control' value='{$row['numero_equipos']}' 
               data-Horas='{$row['Horas']}'></td>
    <td><input type='number' class='precio form-control' value='{$row['precio']}'></td>
    <td class='subtotal'>" . number_format($subtotal, 2) . "</td>
    <td>
        <button class='saveChanges btn btn-primary'>Guardar</button>
        <button class='deleteEquipo btn btn-danger'><i class='fa fa-trash'></i></button>
    </td>
</tr>";
    }
}

$conn->close();
?>
