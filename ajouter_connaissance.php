
<?php

session_start();

require_once "connexion.php";

// Vérifier les droits d'administration
if (!isset($_SESSION["utilisateur_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: connexion_utilisateur.php");
    exit();
}

$message = "";

// Enregistrer une connaissance
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $domaine_id = (int) ($_POST["domaine_id"] ?? 0);

    if ($titre === "" || $description === "" || $domaine_id <= 0) {

        $message = "Tous les champs sont obligatoires.";

    } else {

        $requete = mysqli_prepare(
            $connexion,
            "INSERT INTO connaissances (titre, description, domaine_id)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $requete,
            "ssi",
            $titre,
            $description,
            $domaine_id
        );

        if (mysqli_stmt_execute($requete)) {
            $message = "La connaissance a été ajoutée avec succès !";
        } else {
            $message = "Une erreur est survenue.";
        }

        mysqli_stmt_close($requete);
    }
}

// Récupérer les domaines
$resultat = mysqli_query(
    $connexion,
    "SELECT id, nom FROM domaines ORDER BY nom"
);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une connaissance</title>
</head>
<body>

    <h1>Ajouter une connaissance</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="ajouter_connaissance.php">

        <label for="titre">Titre :</label>
        <input type="text" id="titre" name="titre" required>

        <br><br>

        <label for="description">Description :</label>
        <textarea id="description" name="description" required></textarea>

        <br><br>

        <label for="domaine_id">Domaine :</label>

        <select id="domaine_id" name="domaine_id" required>

            <option value="">Choisir un domaine</option>

            <?php while ($domaine = mysqli_fetch_assoc($resultat)): ?>

                <option value="<?= $domaine["id"] ?>">
                    <?= htmlspecialchars($domaine["nom"]) ?>
                </option>

            <?php endwhile; ?>

        </select>

        <br><br>

        <button type="submit">Ajouter la connaissance</button>

    </form>

    <br>

    <a href="admin.php">Retour à l'administration</a>

</body>
</html>
