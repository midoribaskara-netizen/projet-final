<?php

session_start();
require 'pdo2.php';

if(!isset($_SESSION['id'])) {
    die("Connecte-toi.");
}

$user_id = $_SESSION['id'];

$stmt = $pdo2->prepare("

    SELECT cartes.*

    FROM cartes

    JOIN fav
    ON cartes.id = fav.carte_id

    WHERE fav.user_id = ?

");

$stmt->execute([$user_id]);

$favoris = $stmt->fetchAll();

?>

<h1>Mes favoris ❤️</h1>

<?php foreach($favoris as $carte): ?>

<div class="carte">

    <img src="<?= $carte['image'] ?>" width="200">

    <p><?= $carte['titre'] ?></p>

</div>

<?php endforeach; ?>