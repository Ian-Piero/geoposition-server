<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lat = $_POST['lat'] ?? '';
    $lon = $_POST['lon'] ?? '';

    if ($lat && $lon) {
        $data = ["lat" => $lat, "lon" => $lon];
        file_put_contents("location.json", json_encode($data));
        echo "Ubicación guardada correctamente";
    } else {
        echo "Datos inválidos";
    }
} else {
    echo "Método no permitido";
}
?>
