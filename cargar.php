<?php
if (file_exists("pagina.json")) {
    echo file_get_contents("pagina.json");
} else {
    echo json_encode(["contenido" => ""]);
}
?>
