<?php
include 'connector.php'; // Asegúrate de que este archivo contiene tu conexión a la BD.

$sql = "SELECT * FROM equipos";
$result = $conn->query($sql);

if (!$result) {
    die("Error al ejecutar la consulta: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome (opcional para iconos) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Tabla de Equipos</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <?php
                        // Mostrar los nombres de las columnas.
                        $columnas = $result->fetch_fields();
                        foreach ($columnas as $columna) {
                            echo "<th>" . htmlspecialchars($columna->name ?? '') . "</th>"; // Evitar null en htmlspecialchars
                        }
                        echo "<th>Acciones</th>"; // Agregar columna para las acciones
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Mostrar los datos de cada fila.
                    while ($fila = $result->fetch_assoc()) {
                        echo "<tr>";
                        foreach ($fila as $valor) {
                            echo "<td>" . htmlspecialchars($valor ?? '') . "</td>"; // Evitar null en htmlspecialchars
                        }
                        // Agregar el botón de editar
                        echo "<td><a href='editar.php?id=" . $fila['Id'] . "' class='btn btn-warning'><i class='fas fa-edit'></i> Editar</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Cerrar la conexión a la base de datos.
$conn->close();
?>
