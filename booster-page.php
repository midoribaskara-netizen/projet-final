<?php
require __DIR__. '/vendor/autoload.php';
session_start();
require 'db.php';
require 'pdo2.php';

// TEST - à supprimer après
echo $_SESSION['pseudo'] ?? 'PAS CONNECTE';

// Récupère le temps restant pour l'afficher dès le chargement
$tempsRestant = 0;
if (isset($_SESSION['pseudo'])) {
    $check = $pdo2->prepare("SELECT TIMESTAMPDIFF(SECOND, last_booster, NOW()) AS elapsed FROM clients WHERE pseudo = ?");
    $check->execute([$_SESSION['pseudo']]);
    $data = $check->fetch(PDO::FETCH_ASSOC);
    if ($data && $data['elapsed'] !== null && $data['elapsed'] < 86400) {
        $tempsRestant = 86400 - $data['elapsed'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Les Boosters de Spy X Family</title>
</head>
<body>

<div class="booster-entete">
    <a href="index.php" class="tab-btn">Retour</a>
    <h2>Choisissez votre Booster</h2>
    <div id="timer-global" class="timer"></div>
</div>

<div class="booster-choix">

    <div class="pack-card">
        <img src="img/pack_com.png" alt="pack-com">
        <h3>Pack Commune</h3>
        <button id="btn-commun" class="tab-btn">Ouvrir !</button>
    </div>

    <div class="pack-card">
        <img src="img/pack.png" alt="pack-rare">
        <h3>Pack Rare</h3>
        <button id="btn-rare" class="tab-btn">Ouvrir !</button>
    </div>

    <div class="pack-card">
        <img src="img/pack_collector.png" alt="pack-collector">
        <h3>Pack Collector</h3>
        <button id="btn-legendaire" class="tab-btn">Ouvrir !</button>
    </div>

</div>

<div id="booster-open-card" class="booster-ouvert">
    <h3 id="titre-resultat"></h3>
    <div id="booster-contenu"></div>
    <button class="tab-btn" id="btn-fermer">Fermer</button>
</div>

<script>
    const pseudo = "<?= isset($_SESSION['pseudo']) ? htmlspecialchars($_SESSION['pseudo']) : '' ?>";
    const tempsRestantServeur = <?= $tempsRestant ?? 0 ?>;
</script>
<script src="booster-script.js"></script>

</body>
</html>