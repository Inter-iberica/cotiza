<?php
session_start();
include 'connector.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $equipo = $_POST['equipo'] ?? '';
    $horas = $_POST['horas'] ?? '';
    $dias = $_POST['dias'] ?? '';
    $tecnicos = $_POST['tecnicos'] ?? '';
    $gruaxh = $_POST['gruaxh'] ?? '';
    $numero_equipos = $_POST['numero_equipos'] ?? '';
    $precio = $_POST['precio'] ?? '';
    $code = $_POST['code'] ?? '';

    if (empty($equipo) || empty($horas) || empty($dias) || empty($tecnicos) || empty($gruaxh) || empty($numero_equipos) || empty($precio) || empty($code)) {
        echo "Error: Todos los campos son obligatorios.";
        exit;
    }

    $sql = "INSERT INTO equipos (equipo, horas, dias, tecnicos, gruaxh, numero_equipos, precio, code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        echo "Error en la preparación de la consulta: " . $conn->error;
        exit;
    }

    $stmt->bind_param("siisiids", $equipo, $horas, $dias, $tecnicos, $gruaxh, $numero_equipos, $precio, $code);

    if ($stmt->execute()) {
        echo "Éxito";
    } else {
        echo "Error al añadir el equipo: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
