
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

    <link rel="stylesheet" href="style.css">

    <title>Administration - Observatoire Céleste</title>
</head>

<body class="page-auth">

    <div class="carte-auth">

        <h1>Administration</h1>

        <p class="auth-description">
            Bienvenue dans ton espace administrateur,
            <?= htmlspecialchars($_SESSION["pseudo"]) ?>.
            Gère les connaissances de l'Observatoire.
        </p>

        <div class="bloc-admin">

            <h2>Gestion des connaissances</h2>

            <p>
                Enrichis l'Observatoire en ajoutant de nouvelles
                connaissances ou en modifiant celles qui existent.
            </p>

            <a href="ajouter_connaissance.php"
               class="bouton-lien-admin">
                Ajouter une connaissance
            </a>

            <a href="gerer_connaissances.php"
               class="bouton-lien-admin">
                Gérer les connaissances
            </a>

        </div>

        <a href="domaines.php" class="bouton-lien-admin">Gérer les domaines</a>
        <a href="mots_cles.php" class="bouton-lien-admin">Gérer les mots-clés</a>

        <div class="auth-liens">

            <a href="index.php">Retour à l'observatoire</a>

            <p>
                <a href="deconnexion.php">Déconnexion</a>
            </p>

        </div>

    </div>

</body>
</html>
