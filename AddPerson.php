<?php
session_start(); // Reprise de la session (slide 125)

// Condition (slide 67) + isset (slide 130) : les champs ont bien été envoyés
if (isset($_POST['nom'], $_POST['prenom'], $_POST['points'])) {
    $nom = trim($_POST['nom']);       // $_POST (slide 93), trim (slide 130)
    $prenom = trim($_POST['prenom']);
    $points = (int) $_POST['points']; // Casting en entier (slide 62)

    if ($nom != "" && $prenom != "") { // Opérateurs logiques (slide 66)
        // Ajout à la fin du tableau en session (slides 64 et 125)
        $_SESSION['persons'][] = ['nom' => $nom, 'prenom' => $prenom, 'points' => $points];
    }
}
header('Location: index.php'); // Redirection (donnée dans l'énoncé du TP)
exit; // Arrête le script après la redirection (hors cours)
