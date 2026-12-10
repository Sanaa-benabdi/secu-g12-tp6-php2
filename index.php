<?php // Syntaxe PHP (slide 58)
session_start(); // Session, avant tout HTML (slide 125)

// Tableau associatif (slide 64). Initialisé une seule fois,
// sinon les ajouts/suppressions seraient écrasés à chaque visite.
if (!isset($_SESSION['persons'])) { // Condition (slide 67), isset (slide 130)
    $persons = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
    $_SESSION['persons'] = $persons; // Stockage en session (slide 125)
}
$persons = $_SESSION['persons'];
$lignes = count($persons); // Fonction count (slide 65)
$points = 0;               // Variable (slide 60)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<table>
    <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Select</th></tr>
    <!-- PHP mélangé avec HTML (slide 27) -->
    <?php foreach ($persons as $i => $person) { // Boucle foreach (slide 69)
        $points += $person['points']; // Opérateurs arithmétiques (slide 66)
    ?>
    <tr class="row">
        <td class="col_number"><?php echo $i + 1; // N° calculé dynamiquement, echo (slide 61) ?></td>
        <!-- htmlspecialchars (hors cours) : protège contre les failles XSS -->
        <td class="col_text"><?php echo htmlspecialchars($person['nom']); ?></td>
        <td class="col_text"><?php echo htmlspecialchars($person['prenom']); ?></td>
        <td class="col_number"><?php echo $person['points']; ?></td>
        <td class="col_chkbox"><input type="checkbox"></td>
    </tr>
    <?php } ?>
    <tr class="summary">
        <td colspan="2" id="p1"><?php echo "$lignes ligne(s)"; // Guillemets doubles (slide 61) ?></td>
        <td colspan="3" id="p3">Total point(s)= <?php echo $points; ?></td>
    </tr>
</table>
<div class="actions">
    <a class="btn console" href="dataJson.php">Console Tableau</a>
    <a class="btn delete" href="formDelete.php">Supprimer</a>
    <a class="btn add" href="formAdd.php">Ajouter</a>
</div>
</body>
</html>
