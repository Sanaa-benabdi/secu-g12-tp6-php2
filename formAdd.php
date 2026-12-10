<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- Formulaire (slide 6), envoi avec la méthode POST (slides 92-93) -->
<form action="addPerson.php" method="post">
    <p><label>Nom: <input type="text" name="nom" required></label></p>
    <p><label>Prénom: <input type="text" name="prenom" required></label></p>
    <p><label>Points: <input type="number" name="points" required></label></p>
    <button class="btn add" type="submit">Ajouter</button>
    <a class="btn cancel" href="index.php">Annuler</a>
</form>
</body>
</html>
