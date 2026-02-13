<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
<a href="logout.php">Cerrar sesión</a>

<?php
include '../Cotiv2/connector.php'; // Asegúrate de que este archivo contiene tu conexión a la BD.

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Obtener los datos del equipo a editar
    $sql = "SELECT * FROM equipos WHERE Id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $equipo = $result->fetch_assoc();

    if (!$equipo) {
        die("No se encontró el equipo.");
    }
} else {
    die("No se proporcionó un ID válido.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los datos del formulario
    $equipo_name = $_POST['equipo'];
    $horas = $_POST['horas'];
    $dias = $_POST['dias'];
    $tecnicos = $_POST['tecnicos'];
    $gruaxh = $_POST['gruaxh'];
    $numero_equipos = $_POST['numero_equipos'];
    $precio = $_POST['precio'];
    $code = $_POST['code'];
    $grua2 = $_POST['grua2'];

    // Actualizar los datos en la base de datos
    $update_sql = "UPDATE equipos SET 
                    Equipo = ?, Horas = ?, Dias = ?, Tecnicos = ?, 
                    GruaxH = ?, numero_equipos = ?, precio = ?, 
                    code = ?, Grua2 = ? WHERE Id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("siisssdssi", $equipo_name, $horas, $dias, $tecnicos, $gruaxh, 
                      $numero_equipos, $precio, $code, $grua2, $id);

    if ($stmt->execute()) {
        // Si la actualización es exitosa, redirigir a 'anadir.php'
        header("Location: añadir.php");
        exit(); // Asegúrate de llamar a exit() para detener la ejecución del script después de la redirección
    } else {
        echo "<div class='alert alert-danger'>Error al actualizar el equipo.</div>";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Equipo</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Editar Equipo</h1>

        <form method="POST">
            <div class="row mb-3">
                <label for="equipo" class="col-sm-2 col-form-label">Equipo</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="equipo" name="equipo" value="<?php echo htmlspecialchars($equipo['Equipo']); ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="horas" class="col-sm-2 col-form-label">Horas</label>
                <div class="col-sm-10">
                    <input type="number" class="form-control" id="horas" name="horas" value="<?php echo htmlspecialchars($equipo['Horas']); ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="dias" class="col-sm-2 col-form-label">Días</label>
                <div class="col-sm-10">
                    <input type="number" class="form-control" id="dias" name="dias" value="<?php echo htmlspecialchars($equipo['Dias']); ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="tecnicos" class="col-sm-2 col-form-label">Técnicos</label>
                <div class="col-sm-10">
                    <input type="number" class="form-control" id="tecnicos" name="tecnicos" value="<?php echo htmlspecialchars($equipo['Tecnicos']); ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="gruaxh" class="col-sm-2 col-form-label">GruaxH</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="gruaxh" name="gruaxh" value="<?php echo htmlspecialchars($equipo['GruaxH']); ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="numero_equipos" class="col-sm-2 col-form-label">Número de Equipos</label>
                <div class="col-sm-10">
                    <input type="number" class="form-control" id="numero_equipos" name="numero_equipos" value="<?php echo htmlspecialchars($equipo['numero_equipos']); ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="precio" class="col-sm-2 col-form-label">Precio</label>
                <div class="col-sm-10">
                    <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="<?php echo htmlspecialchars($equipo['precio']); ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="code" class="col-sm-2 col-form-label">Code</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="code" name="code" value="<?php echo htmlspecialchars($equipo['code']); ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="grua2" class="col-sm-2 col-form-label">Grua2</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="grua2" name="grua2" value="<?php echo htmlspecialchars($equipo['Grua2']); ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="NewEquipo.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Cerrar la conexión a la base de datos.
$conn->close();
?>
