
<?php

session_start();

require_once "connexion.php";

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: connexion_utilisateur.php");
    exit();
}

// Vérifier que l'utilisateur est administrateur
if ($_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Observatoire Céleste</title>
</head>
<body>

    <h1>Administration de l'Observatoire</h1>

    <p>Bienvenue dans ton espace administrateur !</p>

        <h2>Gestion des connaissances</h2>

        <a href="ajout_connaissance.php">
            Ajouter une connaissance
        </a>

        <br><br>

    <a href="index.php">Retour à l'observatoire</a>

    <br><br>

    <a href="deconnexion.php">Déconnexion</a>

</body>
</html>
