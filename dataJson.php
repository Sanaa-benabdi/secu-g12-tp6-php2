<?php
session_start(); // Reprise de la session (slide 125)

// Condition ternaire (slide 130) : tableau vide si la session n'existe pas
$persons = isset($_SESSION['persons']) ? $_SESSION['persons'] : [];
$lignes = count($persons); // count (slide 65)
$points = 0;
foreach ($persons as $person) { // Boucle foreach (slide 69)
    $points += $person['points'];
}
// Encodage JSON des 3 variables (slide 132)
$json = json_encode(['data' => $persons, 'lignes' => $lignes, 'points' => $points]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- Affichage avec echo (slide 61), htmlspecialchars (hors cours) contre le XSS -->
<p><?php echo htmlspecialchars($json); ?></p>
<a class="btn cancel" href="index.php">Retour</a>
</body>
</html>
