<?php
session_start(); // Reprise de la session (slide 125)

if (isset($_POST['id'], $_SESSION['persons'])) { // isset (slide 130)
    $id = (int) $_POST['id'];                    // $_POST (slide 93), casting (slide 62)

    // Condition (slide 67) : l'ID doit correspondre à une ligne existante
    if ($id >= 1 && $id <= count($_SESSION['persons'])) { // count (slide 65)
        // array_splice (slide 65) supprime et réindexe le tableau.
        // $id - 1 car les index commencent à 0.
        array_splice($_SESSION['persons'], $id - 1, 1);
    }
}
header('Location: index.php'); // Redirection (donnée dans l'énoncé du TP)
exit;
