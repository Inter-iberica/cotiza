<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    if (isset($data["contenido"])) {
        file_put_contents("pagina.json", json_encode($data));
        echo "Página guardada correctamente.";
    } else {
        echo "Error al guardar.";
    }
}
?>
