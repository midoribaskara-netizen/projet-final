<?php
//appel l'api openweather pour les données réels
$apiKey = "aa08f06fab3f4c4ead05d17a4505a6db";

$city = $_GET['city'] ?? 'Nice';

$url= "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric&lang=fr";

$response = file_get_contents($url);

if ($response== FALSE) {
    http_response_code(500); 
    echo json_encode(['error' => 'Erreur lors de la recuperation des données']);
    exit;
}

header('Content-type: application/json');
echo $response;
?>