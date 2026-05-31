<?php
session_start();
require 'db.php';    // base cartes
require 'pdo2.php';  // base formulaire (sans s)

header('Content-Type: application/json');

if (!isset($_SESSION['pseudo'])) {
    echo json_encode(["error" => "Connecte-toi pour ouvrir un booster."]);
    exit;
}

$check = $pdo2->prepare("SELECT TIMESTAMPDIFF(SECOND, last_booster, NOW()) AS elapsed FROM clients WHERE pseudo = ?");
$check->execute([$_SESSION['pseudo']]);
$data = $check->fetch(PDO::FETCH_ASSOC);

if ($data && $data['elapsed'] !== null && $data['elapsed'] < 86400) {
    $restant = 86400 - $data['elapsed'];
    echo json_encode(["error" => "Reviens dans " . floor($restant/3600) . "h " . floor($restant%3600/60) . "min !"]);
    exit;
}

$type = $_GET['type'] ?? 'commun';

function tirerRarete($type) {
    $hasard = rand(1, 100);

    if ($type == 'commun') { 
        if ($hasard<=90) return 'commune'; 
        if ($hasard<=97) return 'rare'; 
        if ($hasard<=99) return 'super rare'; 
        return 'collector'; 
    }

    if ($type == 'rare') { 
        if ($hasard<=70) return 'rare'; 
        if ($hasard<=90) return 'commune'; 
        if ($hasard<=98) return 'super rare'; 
        return 'collector'; 
    }

    if ($type == 'legendaire') { 
        if ($hasard<=45) return 'super rare'; 
        if ($hasard<=70) return 'rare'; 
        if ($hasard<=95) return 'commune'; 
        return 'collector'; 
    }

    return 'commune';

}

$cartes = [];

for ($i = 0; $i < 4; $i++) {

    $rarete = tirerRarete($type);

    $stmt = $pdo->prepare("SELECT * FROM cartes WHERE rarete = ? ORDER BY RAND() LIMIT 1");
    $stmt->execute([$rarete]);
    $carte = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$carte) {
        $carte = $pdo->query("SELECT * FROM cartes ORDER BY RAND() LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    }

    $cartes[] = $carte;
}

$pdo2->prepare("UPDATE clients SET last_booster = NOW() WHERE pseudo = ?")
    ->execute([$_SESSION['pseudo']]);

$stmtClient = $pdo2->prepare("SELECT id FROM clients WHERE pseudo = ?");
$stmtClient->execute([$_SESSION['pseudo']]);
$clientData= $stmtClient->fetch(PDO::FETCH_ASSOC);

foreach($cartes as $carte) {
    $pdo2->prepare("INSERT INTO cartes_posseder (client_id, carte_id) VALUES (? , ?) ")
        ->execute([$clientData['id'], $carte['id']]);
}

echo json_encode(["success" => true, "cartes" => $cartes]);
