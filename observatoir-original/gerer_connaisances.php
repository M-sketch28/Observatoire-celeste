
<?php

session_start();
require_once "connexion.php";

// Protection de l'espace administrateur
if (
    !isset($_SESSION["utilisateur_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gérer les connaissances - Observatoire Céleste</title>
</head>

<body class="page-auth">

    <div class="carte-gestion">

        <h1>Gestion des connaissances</h1>

        <p class="auth-description">
            Retrouve ici les connaissances présentes dans ton Observatoire.
        </p>

        <?php if ($requete && mysqli_num_rows($requete) > 0): ?>

            <div class="liste-connaissances">

                <?php while ($connaissance = mysqli_fetch_assoc($requete)): ?>

                    <div class="connaissance-admin">

                        <h2>
                            <?= htmlspecialchars($connaissance["titre"]) ?>
                        </h2>

                        <p class="domaine-admin">
                            Domaine :
                            <?= htmlspecialchars($connaissance["domaine"]) ?>
                        </p>

                        <p class="description-admin">
                            <?= nl2br(htmlspecialchars($connaissance["description"])) ?>
                        </p>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <p class="message-auth">
                Aucune connaissance n'est enregistrée pour le moment.
            </p>

        <?php endif; ?>

        <div class="auth-liens">
            <a href="admin.php">Retour à l'administration</a>
        </div>

    </div>

</body>
</html>
