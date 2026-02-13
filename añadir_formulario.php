<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir Equipo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Añadir Nuevo Equipo</h1>
        <div id="message" style="display: none;"></div>

        <form id="addForm">
            <div class="mb-3">
                <label for="equipo" class="form-label">Equipo</label>
                <input type="text" class="form-control" id="equipo" name="equipo" required>
            </div>
            <div class="mb-3">
                <label for="horas" class="form-label">Horas</label>
                <input type="number" class="form-control" id="horas" name="horas" required>
            </div>
            <div class="mb-3">
                <label for="dias" class="form-label">Días</label>
                <input type="number" class="form-control" id="dias" name="dias" required>
            </div>
            <div class="mb-3">
                <label for="tecnicos" class="form-label">Técnicos</label>
                <input type="number" class="form-control" id="tecnicos" name="tecnicos" required>
            </div>
            <div class="mb-3">
                <label for="gruaxh" class="form-label">GruaxH</label>
                <input type="text" class="form-control" id="gruaxh" name="gruaxh" required>
            </div>
            <div class="mb-3">
                <label for="numero_equipos" class="form-label">Número de Equipos</label>
                <input type="number" class="form-control" id="numero_equipos" name="numero_equipos" required>
            </div>
            <div class="mb-3">
                <label for="precio" class="form-label">Precio</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio" required>
            </div>
            <div class="mb-3">
                <label for="code" class="form-label">Code</label>
                <input type="text" class="form-control" id="code" name="code" required>
            </div>

            <button type="submit" class="btn btn-success" id="submitButton">Añadir Equipo</button>
            <a href="index.php" class="btn btn-secondary">Volver</a>
        </form>

        <div id="loadingSpinner" style="display: none;" class="text-center my-3">
            <div class="spinner-border text-primary"></div>
            <p class="mt-2">Añadiendo equipo, por favor espera...</p>
        </div>

        <div class="mt-5">
            <?php include 'NewEquipo.php'; ?>
        </div>
    </div>

    <script>
        document.getElementById('addForm').addEventListener('submit', function (e) {
            e.preventDefault();

            let formData = new FormData(this);
            let spinner = document.getElementById('loadingSpinner');
            let message = document.getElementById('message');
            let submitButton = document.getElementById('submitButton');

            spinner.style.display = 'block';
            submitButton.disabled = true;

            fetch('añadir.php', { // Ahora solo llama a la lógica backend
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log("Respuesta del servidor:", data);
                spinner.style.display = 'none';
                submitButton.disabled = false;

                if (data.includes("Error")) {
                    message.innerHTML = `<div class="alert alert-danger">${data}</div>`;
                } else {
                    message.innerHTML = `<div class="alert alert-success">Equipo añadido correctamente.</div>`;
                    document.getElementById('addForm').reset();
                    setTimeout(() => location.reload(), 1000);
                }
                message.style.display = 'block';
            })
            .catch(error => {
                console.error("Error en la solicitud:", error);
                spinner.style.display = 'none';
                submitButton.disabled = false;
                message.innerHTML = `<div class="alert alert-danger">Ocurrió un error al añadir el equipo.</div>`;
                message.style.display = 'block';
            });
        });
    </script>
</body>
</html>
