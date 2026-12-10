<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- Formulaire (slide 6), envoi avec la méthode POST (slides 92-93) -->
<form action="deletePerson.php" method="post">
    <p><label>ID: <input type="number" name="id" min="1" required></label></p>
    <button class="btn delete" type="submit">Supprimer</button>
    <a class="btn cancel" href="index.php">Annuler</a>
</form>
</body>
</html>
