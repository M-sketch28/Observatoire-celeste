
<?php

session_start();

require_once "connexion.php";

// Protection administrateur
if (!isset($_SESSION["utilisateur_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: connexion_utilisateur.php");
    exit();
}

// Récupérer toutes les connaissances et leurs domaines
$requete = mysqli_query(
    $connexion,
    "SELECT connaissances.id,
            connaissances.titre,
            connaissances.description,
            domaines.nom AS domaine
     FROM connaissances
     INNER JOIN domaines
     ON connaissances.domaine_id = domaines.id
     ORDER BY connaissances.id DESC"
);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérer les connaissances</title>
</head>
<body>

    <h1>Gestion des connaissances</h1>

    <?php while ($connaissance = mysqli_fetch_assoc($requete)): ?>

        <h2><?= htmlspecialchars($connaissance["titre"]) ?></h2>

        <p>
            Domaine :
            <?= htmlspecialchars($connaissance["domaine"]) ?>
        </p>

        <p>
            <?= htmlspecialchars($connaissance["description"]) ?>
        </p>
        <a href="modifier_connaissance.php?id=<?= $connaissance["id"] ?>">
            Modifier
        </a>
        <hr>


        <a href="supprimer_connaissance.php?id=<?= $connaissance["id"] ?>"
            onclick="return confirm('Voulez-vous vraiment supprimer cette connaissance ?')">
            Supprimer
        </a>

        <br><br>

        <hr>

    <?php endwhile; ?>

    <a href="admin.php">Retour à l'administration</a>

</body>
</html>
